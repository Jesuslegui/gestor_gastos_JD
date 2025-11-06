@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Editar Cuenta</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('cuentas.update', $cuenta->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre', $cuenta->nombre) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea name="descripcion" id="descripcion" class="form-control">{{ old('descripcion', $cuenta->descripcion) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="saldo" class="form-label">Saldo</label>
                            <input type="number" step="0.01" name="saldo" id="saldo" class="form-control" value="{{ old('saldo', $cuenta->saldo) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="moneda" class="form-label">Moneda</label>
                            <input type="text" name="moneda" id="moneda" class="form-control" value="{{ old('moneda', $cuenta->moneda) }}" required>
                        </div>

                        <div class="mb-3">
                            <button class="btn btn-primary">Actualizar</button>
                            <a href="{{ route('cuentas.index') }}" class="btn btn-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
