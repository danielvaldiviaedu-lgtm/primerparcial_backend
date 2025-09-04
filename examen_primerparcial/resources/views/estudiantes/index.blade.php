<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Listado de Estudiantes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 m-0">Estudiantes</h1>
    <a class="btn btn-primary" href="{{ route('estudiantes.create') }}">Nuevo estudiante</a>
  </div>

  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @endif

  <div class="card shadow-sm">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-striped table-hover mb-0">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Apellido</th>
              <th>CI</th>
              <th>Edad</th>
              <th>Fecha</th>
              <th>Sexo</th>
              <th>Estado</th>
              <th>Promedio</th>
            </tr>
          </thead>
          <tbody>
          @forelse($estudiantes as $e)
            <tr>
              <td>{{ $e->id }}</td>
              <td>{{ $e->nombre }}</td>
              <td>{{ $e->apellido }}</td>
              <td>{{ $e->ci }}</td>
              <td>{{ $e->edad }}</td>
              <td>{{ \Carbon\Carbon::parse($e->fecha)->format('Y-m-d') }}</td>
              <td>{{ $e->sexo }}</td>
              <td>
                <span class="badge {{ $e->estado ? 'bg-success' : 'bg-secondary' }}">
                  {{ $e->estado ? 'Activo' : 'Inactivo' }}
                </span>
              </td>
              <td>{{ number_format($e->promedio, 2) }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="9" class="text-center py-4">No hay estudiantes registrados.</td>
            </tr>
          @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="mt-3">
    {{ $estudiantes->links() }}
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
