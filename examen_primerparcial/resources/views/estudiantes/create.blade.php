<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nuevo Estudiante</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <a href="{{ route('estudiantes.index') }}" class="btn btn-link mb-3">&larr; Volver</a>

  <div class="card shadow-sm">
    <div class="card-header">
      <h1 class="h5 m-0">Crear nuevo estudiante</h1>
    </div>
    <div class="card-body">
      @if($errors->any())
        <div class="alert alert-danger">
          <strong>Revisa los campos:</strong>
          <ul class="mb-0">
            @foreach($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('estudiantes.store') }}">
        @csrf

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Apellido</label>
            <input type="text" name="apellido" class="form-control" value="{{ old('apellido') }}" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">CI (10 dígitos)</label>
            <input type="text" name="ci" class="form-control" value="{{ old('ci') }}" maxlength="10" required>
          </div>

          <div class="col-md-3">
            <label class="form-label">Edad</label>
            <input type="number" name="edad" class="form-control" value="{{ old('edad') }}" min="1" max="120" required>
          </div>

          <div class="col-md-3">
            <label class="form-label">Fecha</label>
            <input type="date" name="fecha" class="form-control" value="{{ old('fecha') }}" required>
          </div>

          <div class="col-md-3">
            <label class="form-label">Sexo</label>
            <select name="sexo" class="form-select">
              <option value="">-- Selecciona --</option>
              <option value="M" @selected(old('sexo')==='M')>M</option>
              <option value="F" @selected(old('sexo')==='F')>F</option>
              <option value="O" @selected(old('sexo')==='O')>O</option>
            </select>
          </div>

          <div class="col-md-3">
            <label class="form-label">Estado</label>
            <select name="estado" class="form-select" required>
              <option value="1" @selected(old('estado')==='1')>Activo</option>
              <option value="0" @selected(old('estado')==='0')>Inactivo</option>
            </select>
          </div>

          <div class="col-md-3">
            <label class="form-label">Promedio (0–100)</label>
            <input type="number" step="0.01" name="promedio" class="form-control" value="{{ old('promedio') }}" required>
          </div>
        </div>

        <div class="mt-4">
          <button type="submit" class="btn btn-primary">Guardar</button>
          <a href="{{ route('estudiantes.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
