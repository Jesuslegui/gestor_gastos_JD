@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Detalle de la Cuenta</div>

                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombre</label>
                        <p>{{ $cuenta->nombre }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Descripción</label>
                        <p>{{ $cuenta->descripcion }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Saldo</label>
                        <p>{{ number_format($cuenta->saldo,2,',','.') }} {{ $cuenta->moneda }}</p>
                    </div>

                    <div class="mb-3">
                        <a href="{{ route('cuentas.edit', $cuenta->id) }}" class="btn btn-warning">Editar</a>
                        <a href="{{ route('transacciones.create') }}?cuenta_id={{ $cuenta->id }}" class="btn btn-primary">Nueva Transacción</a>
                        <a href="{{ route('cuentas.index') }}" class="btn btn-secondary">Volver</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
