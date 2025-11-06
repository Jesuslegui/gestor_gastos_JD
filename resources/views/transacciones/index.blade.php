@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Transacciones</h5>
                    <a href="{{ route('transacciones.create') }}" class="btn btn-primary btn-sm">Nueva Transacción</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Cuenta</th>
                                    <th>Categoría</th>
                                    <th>Tipo</th>
                                    <th>Monto</th>
                                    <th>Fecha</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transacciones as $t)
                                    <tr>
                                        <td>{{ $t->id }}</td>
                                        <td>{{ $t->cuenta->nombre ?? '-' }}</td>
                                        <td>{{ $t->categoria->nombre ?? '-' }}</td>
                                        <td>{{ ucfirst($t->tipo) }}</td>
                                        <td>{{ number_format($t->monto,2,',','.') }}</td>
                                        <td>{{ $t->fecha }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('transacciones.show', $t->id) }}" class="btn btn-sm btn-outline-info">Ver</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="text-center">No hay transacciones.</td></tr>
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
