<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use Illuminate\Http\Request;

class IncidentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Incident::with(['project', 'user'])->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'user_id' => 'required|exists:users,id',
            'titulo' => 'required|string',
            'descripcion' => 'required|string',
            'prioridad' => 'required|string',
            'estado' => 'required|string',
        ]);

        $incident = Incident::create($validated);

        return response()->json($incident, 201);
    }

    public function show(Incident $incident)
    {
        return $incident->load(['project', 'user']);
    }

    public function update(Request $request, Incident $incident)
    {
        $incident->update($request->all());

        return response()->json([
            'message' => 'Incidencia actualizada'
        ]);
    }

    public function destroy(Incident $incident)
    {
        $incident->delete();

        return response()->json([
            'message' => 'Incidencia eliminada'
        ]);
    }
}
