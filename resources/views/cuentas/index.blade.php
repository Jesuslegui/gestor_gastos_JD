@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Cuentas</h5>
                        <small class="text-muted">Saldo disponible por cuenta</small>
                    </div>
                    <div class="d-flex gap-2 align-items-center">
                        <a href="{{ route('cuentas.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Nueva Cuenta</a>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Nombre</th>
                                    <th>Descripción</th>
                                    <th>Saldo</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cuentas as $cuenta)
                                    <tr>
                                        <td>{{ $cuenta->id }}</td>
                                        <td>{{ $cuenta->nombre }}</td>
                                        <td>{{ $cuenta->descripcion }}</td>
                                        <td>{{ number_format($cuenta->saldo, 2, ',', '.') }} {{ $cuenta->moneda }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('cuentas.show', $cuenta->id) }}" class="btn btn-sm btn-outline-info me-1" title="Ver"><i class="bi bi-eye"></i></a>
                                            <a href="{{ route('transacciones.create') }}?cuenta_id={{ $cuenta->id }}" class="btn btn-sm btn-outline-success me-1" title="Nueva Transacción"><i class="bi bi-currency-dollar"></i></a>
                                            <a href="{{ route('cuentas.edit', $cuenta->id) }}" class="btn btn-sm btn-outline-warning me-1" title="Editar"><i class="bi bi-pencil"></i></a>
                                            <form action="{{ route('cuentas.destroy', $cuenta->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar cuenta?')"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No hay cuentas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
