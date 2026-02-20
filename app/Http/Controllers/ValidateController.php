<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ValidateController extends Controller
{
    public function valida_store(Request $request)
    {
        $request->validate(
            [
                'nombre' => 'required|string|max:255',
                'apellido' => 'required|string|max:255',
                'fecha_nacimiento' => 'required|date',
                'email' => 'required|email|unique:registro_usuario,email',
            ],
            [
                'nombre.required' => 'El campo nombre es obligatorio.',
                'apellido.required' => 'El campo apellido es obligatorio.',
                'fecha_nacimiento.required' => 'El campo fecha de nacimiento es obligatorio.',
                'fecha_nacimiento.date' => 'El campo fecha de nacimiento debe ser una fecha válida.',
                'email.required' => 'El campo email es obligatorio.',
                'email.email' => 'El campo email debe ser una dirección de correo electrónico válida.',
                'email.unique' => 'El email ya está registrado.',
            ]
        );
    }
    public function valida_update(Request $request, $id)
    {
        $request->validate(
            [
                'nombre' => 'required|string|max:255',
                'apellido' => 'required|string|max:255',
                'fecha_nacimiento' => 'required|date',
                'email' => 'required|email|unique:users,email,' . $id,
            ],
            [
                'nombre.required' => 'El campo nombre es obligatorio.',
                'apellido.required' => 'El campo apellido es obligatorio.',
                'fecha_nacimiento.required' => 'El campo fecha de nacimiento es obligatorio.',
                'fecha_nacimiento.date' => 'El campo fecha de nacimiento debe ser una fecha válida.',
                'email.required' => 'El campo email es obligatorio.',
                'email.email' => 'El campo email debe ser una dirección de correo electrónico válida.',
                'email.unique' => 'El email ya está registrado.',
            ]
        );
    }
}
