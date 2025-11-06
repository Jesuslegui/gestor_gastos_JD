@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Nueva Transacción</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('transacciones.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="cuenta_id" class="form-label">Cuenta</label>
                            <select name="cuenta_id" id="cuenta_id" class="form-select" required>
                                <option value="">-- Selecciona cuenta --</option>
                                @foreach($cuentas as $cuenta)
                                    <option value="{{ $cuenta->id }}" @if(old('cuenta_id', request('cuenta_id')) == $cuenta->id) selected @endif>{{ $cuenta->nombre }} — {{ number_format($cuenta->saldo,2,',','.') }} {{ $cuenta->moneda }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="categoria_id" class="form-label">Categoría (opcional)</label>
                            <select name="categoria_id" id="categoria_id" class="form-select">
                                <option value="">-- Sin categoría --</option>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tipo</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="tipo" id="tipo_ingreso" value="ingreso" checked>
                                    <label class="form-check-label" for="tipo_ingreso">Ingreso</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="tipo" id="tipo_gasto" value="gasto">
                                    <label class="form-check-label" for="tipo_gasto">Gasto</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="monto" class="form-label">Monto</label>
                            <input type="number" step="0.01" name="monto" id="monto" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="fecha" class="form-label">Fecha</label>
                            <input type="date" name="fecha" id="fecha" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea name="descripcion" id="descripcion" class="form-control"></textarea>
                        </div>

                        <div class="mb-3">
                            <button class="btn btn-primary">Crear Transacción</button>
                            <a href="{{ route('cuentas.index') }}" class="btn btn-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
