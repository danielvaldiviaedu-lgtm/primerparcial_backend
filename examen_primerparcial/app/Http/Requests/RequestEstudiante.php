<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RequestEstudiante extends FormRequest
{
    public function authorize(): bool
    {
        return true; // permitir la solicitud
    }

    public function rules(): array
    {
        return [
            'nombre'   => ['required','string','max:255'],
            'apellido' => ['required','string','max:255'],
            'ci'       => ['required','string','size:10','unique:estudiantes,ci'],
            'edad'     => ['required','integer','min:1','max:120'],
            'fecha'    => ['required','date'],
            'sexo'     => ['nullable','in:M,F,O'],
            'estado'   => ['required','boolean'],
            'promedio' => ['required','numeric','min:0','max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'ci.size'     => 'El CI debe tener exactamente 10 dígitos.',
            'ci.unique'   => 'El CI ya está registrado.',
            'sexo.in'     => 'Sexo debe ser M, F u O.',
            'promedio.max'=> 'El promedio debe estar entre 0 y 100.',
        ];
    }
}
