<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with('roles')
            ->latest()
            ->get();

        return response()->json($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'telefono' => $request->telefono,
            'cargo' => $request->cargo
        ]);

        $user->assignRole($request->role);

        return response()->json([
            'message' => 'Usuario creado correctamente',
            'user' => $user
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return response()->json(
            $user->load('roles')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateUserRequest $request,
        User $user
    ) {
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'cargo' => $request->cargo,
            'estado' => $request->estado
        ]);

        if ($request->role) {

            $user->syncRoles([
                $request->role
            ]);
        }

        return response()->json([
            'message' => 'Usuario actualizado'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */ public function updateStatus(Request $request, User $user)
    {
        $user->update([
            'estado' => $request->estado
        ]);

        $accion = $request->estado === 'activo'
            ? 'activado'
            : 'desactivado';

        return response()->json([
            'message' => "Usuario {$accion}"
        ]);
    }
}
