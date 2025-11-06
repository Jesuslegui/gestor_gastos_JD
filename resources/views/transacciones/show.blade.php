@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Detalle de Transacción</div>
                <div class="card-body">
                    <p><strong>Cuenta:</strong> {{ $transaccion->cuenta->nombre ?? '-' }}</p>
                    <p><strong>Categoría:</strong> {{ $transaccion->categoria->nombre ?? '-' }}</p>
                    <p><strong>Tipo:</strong> {{ ucfirst($transaccion->tipo) }}</p>
                    <p><strong>Monto:</strong> {{ number_format($transaccion->monto,2,',','.') }}</p>
                    <p><strong>Fecha:</strong> {{ $transaccion->fecha }}</p>
                    <p><strong>Descripción:</strong> {{ $transaccion->descripcion }}</p>
                    <a href="{{ route('transacciones.index') }}" class="btn btn-secondary">Volver</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
