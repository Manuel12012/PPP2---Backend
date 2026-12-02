<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{

    public function index()
    {
        $user = Auth::user();

        // si es admin ve todo
        if ($user->hasRole('admin')) {
            return Report::with(['user', 'project'])->get();
        }

        // si es developer ve solo los suyos
        return Report::with(['project'])
            ->where('user_id', $user->id)
            ->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'actividad' => 'required|string',
            'horas' => 'required|integer',
            'estado' => 'required|string',
            'comentarios' => 'nullable|string',
            'fecha' => 'required|date',
        ]);

        $report = Report::create([
            "user_id" => auth()->id(),
            ...$validated
        ]);

        return response()->json($report, 201);
    }

    public function show(Report $report)
    {
        return $report->load(['user', 'project']);
    }

    public function update(Request $request, Report $report)
    {
        $report->update($request->all());

        return response()->json([
            'message' => 'Reporte actualizado'
        ]);
    }

    public function destroy(Report $report)
    {
        $report->delete();

        return response()->json([
            'message' => 'Reporte eliminado'
        ]);
    }
}
