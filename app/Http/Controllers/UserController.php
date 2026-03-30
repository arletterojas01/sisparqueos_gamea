<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $usuarios = User::with('rol')->paginate(10);
        $roles = Rol::all();
        return view('usuarios.index', compact('usuarios', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'ci' => 'nullable|string|max:20|unique:usuarios,ci',
            'email' => 'required|email|unique:usuarios,email',
            'password' => 'required|string|min:6|confirmed',
            'id_rol' => 'required|exists:roles,id_rol',
        ]);

        User::create([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'ci' => $request->ci,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'id_rol' => $request->id_rol,
            'estado' => true,
        ]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado exitosamente');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return response()->json($user);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'ci' => 'nullable|string|max:20|unique:usuarios,ci,' . $user->id_usuario . ',id_usuario',
            'email' => 'required|email|unique:usuarios,email,' . $user->id_usuario . ',id_usuario',
            'id_rol' => 'required|exists:roles,id_rol',
        ]);

        $data = $request->only(['nombre', 'apellido', 'ci', 'email', 'id_rol']);

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:6|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id_usuario == 1) {
            return redirect()->route('usuarios.index')->with('error', 'No se puede eliminar el admin principal');
        }
        $user->delete();
        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado');
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        if ($user->id_usuario == 1) {
            return redirect()->route('usuarios.index')->with('error', 'No se puede desactivar el admin principal');
        }
        $user->update(['estado' => !$user->estado]);
        $estado = $user->estado ? 'activado' : 'desactivado';
        return redirect()->route('usuarios.index')->with('success', "Usuario {$estado}");
    }
}