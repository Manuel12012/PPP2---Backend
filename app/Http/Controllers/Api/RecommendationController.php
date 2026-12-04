<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Recommendation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RecommendationController extends Controller
{
    /**
     * Generar recomendación mediante IA.
     */

    public function index(Request $request)
    {
        $user = $request->user();

        $query = Recommendation::latest();

        // Admin ve todas; el resto solo las que generó
        $isAdmin = collect($user->roles ?? [])->contains('admin');

        if (!$isAdmin) {
            $query->where('created_by', $user->id);
        }

        return response()->json($query->get());
    }
    public function generate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'report_id' => 'required|integer|exists:reports,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Datos inválidos.',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            // Usuario autenticado
            $user = $request->user();

            // Buscar el reporte
            $report = Report::with(['project', 'user'])
                ->findOrFail($request->report_id);

            // Verificar que el usuario tenga acceso al proyecto
            $hasAccess = $user->projects()
                ->where('projects.id', $report->project_id)
                ->exists();

            if (!$hasAccess) {
                return response()->json([
                    'message' => 'No tienes acceso a este reporte.',
                ], 403);
            }

            // Analizar el reporte mediante OpenAI
            $analysis = $this->analyzeReport($report);

            // Guardar recomendación
            $recommendation = Recommendation::create([
                'report_id' => $report->id,
                'created_by' => $user->id,
                'problem' => $analysis['problem'],
                'possible_causes' => $analysis['possible_causes'],
                'recommendation' => $analysis['recommendation'],
                'actions' => $analysis['actions'],
                'priority' => $analysis['priority'],
                'validation' => $analysis['validation'],
                'status' => 'pending',
            ]);

            return response()->json([
                'message' => 'Recomendación generada correctamente.',
                'data' => $recommendation,
            ], 201);
        } catch (\Throwable $e) {

            Log::error('Error generando recomendación', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'message' => 'No se pudo generar la recomendación.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Analizar reporte mediante OpenAI.
     */

    private function analyzeReport(Report $report): array
    {
        $apiKey = config('services.gemini.key');
        $model = config('services.gemini.model');

        if (!$apiKey || !$model) {
            throw new \RuntimeException(
                'La configuración de Gemini está incompleta.'
            );
        }

        $prompt = "
    Actúa como un ingeniero de software especializado
    en análisis de incidencias y mejora de proyectos.

    Analiza el siguiente reporte:

    Proyecto: {$report->project->nombre}
    Actividad: {$report->actividad}
    Horas: {$report->horas}
    Estado: {$report->estado}
    Comentarios: {$report->comentarios}
    Fecha: {$report->fecha}

    Identifica:

    1. El problema principal.
    2. Las posibles causas técnicas.
    3. Una recomendación concreta.
    4. Acciones específicas para el desarrollador.
    5. La prioridad: low, medium o high.
    6. Cómo validar la solución.

    REGLAS:
    - No inventes información.
    - No presentes hipótesis como hechos confirmados.
    - Evita recomendaciones genéricas.
    - Si falta información, indícalo.
    - Utiliza lenguaje técnico y profesional.

    Devuelve un JSON con esta estructura:

    {
        \"problem\": \"\",
        \"possible_causes\": [],
        \"recommendation\": \"\",
        \"actions\": [],
        \"priority\": \"medium\",
        \"validation\": \"\"
    }
    ";

        $response = Http::withHeaders([
            'x-goog-api-key' => $apiKey,
            'Content-Type' => 'application/json',
        ])
            ->timeout(90)
            ->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.3,
                        'responseMimeType' => 'application/json',
                    ],
                ]
            );

        if (!$response->successful()) {

            Log::error('Gemini API error', [
                'status' => $response->status(),
                'response' => $response->body(),
            ]);

            throw new \RuntimeException(
                'Gemini HTTP ' . $response->status() .
                    ': ' . $response->body()
            );
        }

        $content = $response->json(
            'candidates.0.content.parts.0.text'
        );

        if (!$content) {
            throw new \RuntimeException(
                'Gemini devolvió una respuesta vacía.'
            );
        }

        $analysis = json_decode($content, true);

        if (!is_array($analysis)) {
            throw new \RuntimeException(
                'La respuesta de Gemini no contiene JSON válido.'
            );
        }

        $required = [
            'problem',
            'possible_causes',
            'recommendation',
            'actions',
            'priority',
            'validation',
        ];

        foreach ($required as $field) {
            if (!array_key_exists($field, $analysis)) {
                throw new \RuntimeException(
                    "Falta el campo {$field} en la respuesta de Gemini."
                );
            }
        }

        if (
            !is_string($analysis['problem']) ||
            !is_array($analysis['possible_causes']) ||
            !is_string($analysis['recommendation']) ||
            !is_array($analysis['actions']) ||
            !in_array(
                $analysis['priority'],
                ['low', 'medium', 'high'],
                true
            ) ||
            !is_string($analysis['validation'])
        ) {
            throw new \RuntimeException(
                'Gemini devolvió campos con formatos incorrectos.'
            );
        }

        return $analysis;
    }
}
