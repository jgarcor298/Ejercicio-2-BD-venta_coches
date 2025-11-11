<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Coches</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h1 class="text-center mb-4">Lista de Coches</h1>

    @if($coches->isEmpty())
        <div class="alert alert-warning text-center">
            No hay coches registrados.
        </div>
    @else
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Año</th>
                    <th>Precio (€)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($coches as $coche)
                    <tr>
                        <td>{{ $coche->id }}</td>
                        <td>{{ $coche->marca }}</td>
                        <td>{{ $coche->modelo }}</td>
                        <td>{{ $coche->year }}</td>
                        <td>{{ number_format($coche->precio, 2, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

</body>
</html>
