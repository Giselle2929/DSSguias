<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use Illuminate\Http\Request;

class VentasController extends Controller
{
    // LISTAR
    public function index()
    {
        $listaVentas = Venta::all();
        return view('venta.index', compact('listaVentas'));
    }

    // MOSTRAR FORMULARIO CREAR
    public function create()
    {
        return view('venta.create');
    }

    // GUARDAR
    public function store(Request $request)
    {
        $nuevaVenta = new Venta();
        $nuevaVenta->producto = $request->producto;
        $nuevaVenta->cantidad = $request->cantidad;
        $nuevaVenta->precio = $request->precio;
        $nuevaVenta->total = $request->total;
        $nuevaVenta->save();

        return redirect()->route('venta.index');
    }

    // MOSTRAR FORMULARIO EDITAR
    public function edit($id)
    {
        $venta = Venta::findOrFail($id);
        return view('venta.edit', compact('venta'));
    }

    // ACTUALIZAR
    public function update(Request $request, $id)
    {
        $venta = Venta::findOrFail($id);

        $venta->producto = $request->producto;
        $venta->cantidad = $request->cantidad;
        $venta->precio = $request->precio;
        $venta->total = $request->total;
        $venta->save();

        return redirect()->route('venta.index');
    }

    // ELIMINAR
    public function destroy($id)
    {
        $venta = Venta::findOrFail($id);
        $venta->delete();

        return redirect()->route('venta.index');
    }
}