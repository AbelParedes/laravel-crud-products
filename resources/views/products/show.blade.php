{{-- resources/views/products/show.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles del Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Detalles del Producto</h1>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $product->name }}</h5>
                <p class="card-text"><strong>ID:</strong> {{ $product->id }}</p>
                <p class="card-text"><strong>Descripción:</strong> {{ $product->description ?? 'N/A' }}</p>
                <p class="card-text"><strong>Precio:</strong> ${{ number_format($product->price, 2) }}</p>
                <p class="card-text"><strong>Creado:</strong> {{ $product->created_at->format('d/m/Y H:i') }}</p>
                <p class="card-text"><strong>Actualizado:</strong> {{ $product->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">Volver a la Lista</a>
    </div>
</body>
</html>
