<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaccion;
use App\Models\Cuenta;
use App\Models\Categoria;
use Illuminate\Support\Facades\Auth;

class TransaccionController extends Controller
{
    
    public function index()
    {
        $transacciones = Transaccion::with(['cuenta','categoria'])->latest()->get();
        return view('transacciones.index', compact('transacciones'));
    }

    
    public function create()
    {
        $cuentas = Cuenta::all();
        $categorias = Categoria::all();
        return view('transacciones.create', compact('cuentas','categorias'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'cuenta_id' => 'required|exists:cuentas,id',
            'categoria_id' => 'nullable|exists:categorias,id',
            'tipo' => 'required|in:ingreso,gasto',
            'monto' => 'required|numeric|min:0.01',
            'fecha' => 'required|date',
            'descripcion' => 'nullable|string',
        ]);

        $cuenta = Cuenta::findOrFail($request->cuenta_id);

        
        $transaccion = Transaccion::create([
            'cuenta_id' => $request->cuenta_id,
            'categoria_id' => $request->categoria_id,
            'tipo' => $request->tipo,
            'monto' => $request->monto,
            'fecha' => $request->fecha,
            'descripcion' => $request->descripcion,
            'creado_por' => Auth::id(),
        ]);

        
        if ($request->tipo === 'ingreso') {
            $cuenta->saldo = $cuenta->saldo + $request->monto;
        } else {
            $cuenta->saldo = $cuenta->saldo - $request->monto;
        }
        $cuenta->save();

        return redirect()->route('cuentas.show', $cuenta->id)->with('success', 'Transacción creada y saldo actualizado.');
    }


    public function show(string $id)
    {
        $transaccion = Transaccion::findOrFail($id);
        return view('transacciones.show', compact('transaccion'));
    }

    public function edit(string $id)
    {
        $transaccion = Transaccion::findOrFail($id);
        $cuentas = Cuenta::all();
        $categorias = Categoria::all();
        return view('transacciones.edit', compact('transaccion','cuentas','categorias'));
    }

    
    public function update(Request $request, string $id)
    {
        $request->validate([
            'descripcion' => 'nullable|string',
        ]);

        $transaccion = Transaccion::findOrFail($id);
        $transaccion->update([
            'descripcion' => $request->descripcion,
        ]);

        return redirect()->route('transacciones.show', $transaccion->id)->with('success','Transacción actualizada.');
    }

    
    public function destroy(string $id)
    {
        $transaccion = Transaccion::findOrFail($id);
        $cuenta = $transaccion->cuenta;

        
        if ($transaccion->tipo === 'ingreso') {
            $cuenta->saldo = $cuenta->saldo - $transaccion->monto;
        } else {
            $cuenta->saldo = $cuenta->saldo + $transaccion->monto;
        }
        $cuenta->save();

        $transaccion->delete();

        return redirect()->route('cuentas.show', $cuenta->id)->with('success','Transacción eliminada y saldo revertido.');
    }
}
