<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RegistroUsuario;
use App\Http\Controllers\ValidateController;

class RegistroUsuarioController extends Controller
{
    public function store(Request $request)
    {
        $valida = new ValidateController();
        $valida->valida_store($request);
        $registro_usuario = new RegistroUsuario();
        $registro_usuario->nombre = $request->input('nombre');
        $registro_usuario->apellido = $request->input('apellido');
        $registro_usuario->email = $request->input('email');
        $registro_usuario->fecha_nacimiento = $request->input('fecha_nacimiento');
        $registro_usuario->activo = true;
        $registro_usuario->save();

        return redirect()->route('view-inicio')->with('success', 'Usuario registrado exitosamente.');
    }

    public function update(Request $request, $id)
    {
        $valida = new ValidateController();
        $valida->valida_update($request, $id);
        $registro_usuario = RegistroUsuario::findOrFail($id);
        $registro_usuario->nombre = $request->input('nombre');
        $registro_usuario->apellido = $request->input('apellido');
        $registro_usuario->email = $request->input('email');
        $registro_usuario->fecha_nacimiento = $request->input('fecha_nacimiento');
        $registro_usuario->save();

        return redirect()->route('view-inicio')->with('success', 'Usuario actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $registro_usuario = RegistroUsuario::findOrFail($id);
        $registro_usuario->activo = false;
        $registro_usuario->save();

        return redirect()->route('view-inicio')->with('success', 'Usuario eliminado exitosamente.');
    }
}
