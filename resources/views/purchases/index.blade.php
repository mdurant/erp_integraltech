<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Compras - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Gestión de Compras</h1>

        <!-- Incluir el componente Livewire para el formulario de compras -->
        <livewire:purchase-form />

        <!-- Opcional: Tabla para listar compras existentes -->
        <div class="mt-5">
            <h2>Lista de Compras</h2>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Proveedor</th>
                        <th>Fecha</th>
                        <th>Folio</th>
                        <th>Total</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchases as $purchase)
                        <tr>
                            <td>{{ $purchase->id }}</td>
                            <td>{{ $purchase->provider->name }}</td>
                            <td>{{ $purchase->purchase_date }}</td>
                            <td>{{ $purchase->folio }}</td>
                            <td>{{ number_format($purchase->purchaseDetails->sum('document_total'), 2) }} $</td>
                            <td>
                                <a href="#" class="btn btn-sm btn-info">Ver</a>
                                <a href="#" class="btn btn-sm btn-warning">Editar</a>
                                <form action="{{ route('purchases.destroy', $purchase->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @livewireScripts
</body>
</html>