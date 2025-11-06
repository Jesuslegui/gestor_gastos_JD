@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Nueva Cuenta</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('cuentas.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}" required>
                            @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea name="descripcion" id="descripcion" class="form-control">{{ old('descripcion') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="saldo" class="form-label">Saldo inicial</label>
                            <input type="number" step="0.01" name="saldo" id="saldo" class="form-control @error('saldo') is-invalid @enderror" value="{{ old('saldo', 0) }}" required>
                            @error('saldo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="moneda" class="form-label">Moneda</label>
                            <input type="text" name="moneda" id="moneda" class="form-control @error('moneda') is-invalid @enderror" value="{{ old('moneda', 'USD') }}" required>
                            @error('moneda')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <button class="btn btn-primary">Crear</button>
                            <a href="{{ route('cuentas.index') }}" class="btn btn-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
