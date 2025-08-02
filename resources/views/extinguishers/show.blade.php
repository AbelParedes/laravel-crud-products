{{-- resources/views/extinguishers/show.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles del Extintor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Detalles del Extintor: {{ $extinguisher->serial_number }}</h1>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $extinguisher->type }} - {{ $extinguisher->capacity }}</h5>
                <p class="card-text"><strong>ID:</strong> {{ $extinguisher->id }}</p>
                <p class="card-text"><strong>Número de Serie:</strong> {{ $extinguisher->serial_number }}</p>
                <p class="card-text"><strong>Ubicación:</strong> {{ $extinguisher->location ?? 'N/A' }}</p>
                <p class="card-text"><strong>Fecha de Fabricación:</strong> {{ $extinguisher->manufacture_date ? $extinguisher->manufacture_date->format('d/m/Y') : 'N/A' }}</p>
                <p class="card-text"><strong>Última Inspección:</strong> {{ $extinguisher->last_inspection_date ? $extinguisher->last_inspection_date->format('d/m/Y') : 'N/A' }}</p>
                <p class="card-text"><strong>Próxima Inspección:</strong> {{ $extinguisher->next_inspection_date ? $extinguisher->next_inspection_date->format('d/m/Y') : 'N/A' }}</p>
                <p class="card-text"><strong>Estado:</strong> <span class="badge {{
                    $extinguisher->status == 'Operativo' ? 'bg-success' :
                    ($extinguisher->status == 'Necesita Recarga' ? 'bg-warning text-dark' :
                    ($extinguisher->status == 'Fuera de Servicio' ? 'bg-danger' : 'bg-info'))
                }}">{{ $extinguisher->status }}</span></p>
                <p class="card-text"><strong>Observaciones:</strong> {{ $extinguisher->notes ?? 'N/A' }}</p>
                <p class="card-text"><strong>Creado:</strong> {{ $extinguisher->created_at->format('d/m/Y H:i') }}</p>
                <p class="card-text"><strong>Última Actualización:</strong> {{ $extinguisher->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
        <a href="{{ route('extinguishers.index') }}" class="btn btn-primary mt-3">Volver al Inventario</a>
    </div>
</body>
</html>
