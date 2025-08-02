{{-- resources/views/extinguishers/edit.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Extintor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Editar Extintor</h1>
        <form action="{{ route('extinguishers.update', $extinguisher->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="serial_number" class="form-label">Número de Serie:</label>
                    <input type="text" class="form-control @error('serial_number') is-invalid @enderror" id="serial_number" name="serial_number" value="{{ old('serial_number', $extinguisher->serial_number) }}" required>
                    @error('serial_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="type" class="form-label">Tipo de Extintor:</label>
                    <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                        <option value="">Seleccione un tipo</option>
                        <option value="PQS" {{ old('type', $extinguisher->type) == 'PQS' ? 'selected' : '' }}>Polvo Químico Seco (PQS)</option>
                        <option value="CO2" {{ old('type', $extinguisher->type) == 'CO2' ? 'selected' : '' }}>Dióxido de Carbono (CO2)</option>
                        <option value="Agua" {{ old('type', $extinguisher->type) == 'Agua' ? 'selected' : '' }}>Agua</option>
                        <option value="Espuma" {{ old('type', $extinguisher->type) == 'Espuma' ? 'selected' : '' }}>Espuma</option>
                        <option value="Agente Limpio" {{ old('type', $extinguisher->type) == 'Agente Limpio' ? 'selected' : '' }}>Agente Limpio</option>
                        <option value="Químico Húmedo" {{ old('type', $extinguisher->type) == 'Químico Húmedo' ? 'selected' : '' }}>Químico Húmedo</option>
                    </select>
                    @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="capacity" class="form-label">Capacidad:</label>
                    <input type="text" class="form-control @error('capacity') is-invalid @enderror" id="capacity" name="capacity" value="{{ old('capacity', $extinguisher->capacity) }}" placeholder="Ej: 6 Kg, 9 Kg, 5 L" required>
                    @error('capacity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="location" class="form-label">Ubicación Actual:</label>
                    <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location', $extinguisher->location) }}" placeholder="Ej: Oficina 101, Almacén Principal">
                    @error('location')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="last_inspection_date" class="form-label">Fecha Última Inspección:</label>
                    <input type="date" class="form-control @error('last_inspection_date') is-invalid @enderror" id="last_inspection_date" name="last_inspection_date" value="{{ old('last_inspection_date', $extinguisher->last_inspection_date ? $extinguisher->last_inspection_date->format('Y-m-d') : '') }}">
                    @error('last_inspection_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="next_inspection_date" class="form-label">Fecha Próxima Inspección:</label>
                    <input type="date" class="form-control @error('next_inspection_date') is-invalid @enderror" id="next_inspection_date" name="next_inspection_date" value="{{ old('next_inspection_date', $extinguisher->next_inspection_date ? $extinguisher->next_inspection_date->format('Y-m-d') : '') }}">
                    @error('next_inspection_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="manufacture_date" class="form-label">Fecha de Fabricación:</label>
                    <input type="date" class="form-control @error('manufacture_date') is-invalid @enderror" id="manufacture_date" name="manufacture_date" value="{{ old('manufacture_date', $extinguisher->manufacture_date ? $extinguisher->manufacture_date->format('Y-m-d') : '') }}">
                    @error('manufacture_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Estado:</label>
                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                    <option value="Operativo" {{ old('status', $extinguisher->status) == 'Operativo' ? 'selected' : '' }}>Operativo</option>
                    <option value="Necesita Recarga" {{ old('status', $extinguisher->status) == 'Necesita Recarga' ? 'selected' : '' }}>Necesita Recarga</option>
                    <option value="Fuera de Servicio" {{ old('status', $extinguisher->status) == 'Fuera de Servicio' ? 'selected' : '' }}>Fuera de Servicio</option>
                    <option value="En Mantenimiento" {{ old('status', $extinguisher->status) == 'En Mantenimiento' ? 'selected' : '' }}>En Mantenimiento</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="notes" class="form-label">Observaciones:</label>
                <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes', $extinguisher->notes) }}</textarea>
                @error('notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Actualizar Extintor</button>
            <a href="{{ route('extinguishers.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</body>
</html>
