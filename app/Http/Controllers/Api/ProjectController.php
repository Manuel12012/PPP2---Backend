<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Report;
use Illuminate\Http\Request;

class ProjectController extends Controller
{


    public function index(Request $request)
    {
        $query = Project::query();

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                    ->orWhere('descripcion', 'like', "%{$search}%")
                    ->orWhere('estado', 'like', "%{$search}%");
            });
        }

        if ($request->filled('fecha_inicio')) {
            $query->whereDate('fecha_inicio', '>=', $request->fecha_inicio);
        }

        return response()->json(
            $query->get()
        );
    }

    public function stats()
    {
        return response()->json([
            'active' => Project::where('estado', 'activo')->count(),
            'in_progress' => Project::where('estado', 'en_progreso')->count(),
            'completed' => Project::where('estado', 'finalizado')->count(),
            'total' => Project::count(),
        ]);
    }

    public function getProjectsWithUsers()
    {
        return Project::with('users')->get();
    }
    public function store(Request $request)
    {
        $project = Project::create($request->all());

        return response()->json($project);
    }

    public function show(Project $project)
    {
        return $project;
    }

    public function update(Request $request, Project $project)
    {
        $project->update($request->all());

        return response()->json([
            'message' => 'Proyecto actualizado'
        ]);
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return response()->json([
            'message' => 'Proyecto eliminado'
        ]);
    }

    public function assignUsers(Request $request, Project $project)
    {
        $request->validate([
            'users' => 'required|array'
        ]);

        $project->users()->sync($request->users);

        return response()->json([
            'message' => 'Usuarios asignados correctamente'
        ]);
    }

    public function reports($id)
    {
        return Report::with(["user"])
            ->where("project_id", $id)
            ->get();
    }
}
