<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cuenta;

class CuentaController extends Controller
{
    
    public function index()
    {
        $cuentas = Cuenta::all();
        return view('cuentas.index', compact('cuentas'));
    }

    
    public function create()
    {
        return view('cuentas.create');
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'saldo' => 'required|numeric',
            'moneda' => 'required|string|max:10',
        ]);
        $cuenta = Cuenta::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'saldo' => $request->saldo,
            'moneda' => $request->moneda,
        ]);

        return redirect()->route('cuentas.index')->with('success', 'Cuenta creada correctamente.');
    }


    public function show(string $id)
    {
        $cuenta = Cuenta::findOrFail($id);
        return view('cuentas.show', compact('cuenta'));
    }


    public function edit(string $id)
    {
        $cuenta = Cuenta::findOrFail($id);
        return view('cuentas.edit', compact('cuenta')); 
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'saldo' => 'required|numeric',
            'moneda' => 'required|string|max:10',
        ]);

        $cuenta = Cuenta::findOrFail($id);
        $cuenta->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'saldo' => $request->saldo,
            'moneda' => $request->moneda,
        ]);

        return redirect()->route('cuentas.index')->with('success', 'Cuenta actualizada correctamente.');
    }

    public function destroy(string $id)
    {
        $cuenta = Cuenta::findOrFail($id);
        $cuenta->delete();

        return redirect()->route('cuentas.index')->with('success', 'Cuenta eliminada correctamente.');
    }
}
