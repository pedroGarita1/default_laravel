<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegistroUsuario;

class Vistas extends Controller
{
    public function index()
    {
        $titulo = 'inicio';
        $registro_usuario = RegistroUsuario::where('activo', true)->get();
        return view('inicio', compact('titulo', 'registro_usuario'));
    }
    public function editarUsuario($id)
    {
        $titulo = 'editar-usuario';
        $registro_usuario = RegistroUsuario::findOrFail($id);
        return view('home/editar_usuario', compact('titulo', 'registro_usuario'));
    }
}
