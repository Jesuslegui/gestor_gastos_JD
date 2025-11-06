@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Detalles de la Categoría</div>

                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">ID:</label>
                        <p>{{ $categoria->id }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombre:</label>
                        <p>{{ $categoria->nombre }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Creado:</label>
                        <p>{{ $categoria->created_at }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Última actualización:</label>
                        <p>{{ $categoria->updated_at }}</p>
                    </div>

                    <div class="mb-3">
                        <a href="{{ route('categorias.edit', $categoria->id) }}" class="btn btn-warning">Editar</a>
                        <a href="{{ route('categorias.index') }}" class="btn btn-secondary">Volver</a>
                        <form action="{{ route('categorias.destroy', $categoria->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro de eliminar esta categoría?')">Eliminar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection