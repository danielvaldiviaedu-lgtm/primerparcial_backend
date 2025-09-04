<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestEstudiante;
use App\Models\Estudiante;

class EstudianteController extends Controller
{
    // GET /estudiantes
    public function index()
    {
        $estudiantes = Estudiante::latest()->paginate(10);
        return view('estudiantes.index', compact('estudiantes'));
    }

    // GET /estudiantes/create
    public function create()
    {
        return view('estudiantes.create');
    }

    // POST /estudiantes
    public function store(RequestEstudiante $request)
    {
        Estudiante::create($request->validated());

        return redirect()
            ->route('estudiantes.index')
            ->with('ok', 'Estudiante creado correctamente.');
    }
}
