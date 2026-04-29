@extends('layouts.miPlantilla')

@section('titulo','Ventas')

@section('contenido')

<h1 class="mb-4 text-center">Lista de Ventas</h1>

<div class="text-end mb-3">
    <a href="{{ route('venta.create') }}" class="btn btn-success">+ Nueva Venta</a>
</div>

<div class="card shadow p-3">
    <table class="table table-hover text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio</th>
                <th>Total</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($listaVentas as $venta)
            <tr>
                <td>{{ $venta->id }}</td>
                <td>{{ $venta->producto }}</td>
                <td>{{ $venta->cantidad }}</td>
                <td>${{ $venta->precio }}</td>
                <td class="fw-bold text-success">${{ $venta->total }}</td>
                <td>
                    <a href="{{ route('venta.edit', $venta->id) }}" class="btn btn-warning btn-sm">Editar</a>

                    <form action="{{ route('venta.destroy', $venta->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm"
                            onclick="return confirm('¿Seguro que deseas eliminar esta venta?')">
                            Eliminar
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection