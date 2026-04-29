@extends('layouts.miPlantilla')

@section('titulo','Editar Venta')

@section('contenido')

<h2 class="mb-4 text-center">Editar Venta</h2>

<div class="card shadow p-4">
    <form method="POST" action="{{ route('venta.update', $venta->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Producto</label>
            <input type="text" name="producto" value="{{ $venta->producto }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Cantidad</label>
            <input type="number" name="cantidad" value="{{ $venta->cantidad }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Precio</label>
            <input type="number" step="0.01" name="precio" value="{{ $venta->precio }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Total</label>
            <input type="number" step="0.01" name="total" value="{{ $venta->total }}" class="form-control" readonly>
        </div>

        <button class="btn btn-primary">Actualizar</button>
        <a href="{{ route('venta.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>

<!-- SCRIPT -->
<script>
    const cantidad = document.querySelector('[name="cantidad"]');
    const precio = document.querySelector('[name="precio"]');
    const total = document.querySelector('[name="total"]');

    function calcular() {
        total.value = (cantidad.value * precio.value).toFixed(2);
    }

    cantidad.addEventListener('input', calcular);
    precio.addEventListener('input', calcular);
</script>

@endsection