{{-- resources/views/extinguishers/index.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Extintores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Inventario de Extintores</h1>
        <a href="{{ route('extinguishers.create') }}" class="btn btn-primary mb-3">Registrar Nuevo Extintor</a>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>N° Serie</th>
                        <th>Tipo</th>
                        <th>Capacidad</th>
                        <th>Ubicación</th>
                        <th>Última Insp.</th>
                        <th>Próxima Insp.</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($extinguishers as $extinguisher)
                        <tr>
                            <td>{{ $extinguisher->id }}</td>
                            <td>{{ $extinguisher->serial_number }}</td>
                            <td>{{ $extinguisher->type }}</td>
                            <td>{{ $extinguisher->capacity }}</td>
                            <td>{{ $extinguisher->location ?? 'N/A' }}</td>
                            <td>{{ $extinguisher->last_inspection_date ? $extinguisher->last_inspection_date->format('d/m/Y') : 'N/A' }}</td>
                            <td>{{ $extinguisher->next_inspection_date ? $extinguisher->next_inspection_date->format('d/m/Y') : 'N/A' }}</td>
                            <td>{{ $extinguisher->status }}</td>
                            <td>
                                <a href="{{ route('extinguishers.show', $extinguisher->id) }}" class="btn btn-info btn-sm">Ver</a>
                                <a href="{{ route('extinguishers.edit', $extinguisher->id) }}" class="btn btn-warning btn-sm">Editar</a>
                                <form action="{{ route('extinguishers.destroy', $extinguisher->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este extintor?')">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">No hay extintores registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
