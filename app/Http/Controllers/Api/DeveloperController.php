<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request as HttpRequest;

class DeveloperController extends Controller
{

    public function developers(HttpRequest $request)
    {
        $query = User::role('developer')
            ->with([
                'projects:id,nombre,estado,fecha_inicio,fecha_fin'
            ]);

        if ($request->filled('cargo')) {
            $query->where('cargo', $request->cargo);
        }

        return $query->get();
    }

    public function show($id)
    {
        $developer = User::role('developer')
            ->with('projects:id,nombre,estado,fecha_inicio,fecha_fin')
            ->findOrFail($id);

        return response()->json($developer);
    }

    public function stats(HttpRequest $request)
    {
        $query = User::role('developer');

        if ($request->filled('cargo')) {
            $query->where('cargo', $request->cargo);
        }

        return response()->json([
            'total' => $query->count(),
        ]);
    }
}
