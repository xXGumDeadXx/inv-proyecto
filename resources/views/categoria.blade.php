@extends('layouts.layoutDash')
@section('title', 'Categoria')
@section('titulo', 'Categoria')
@section('content')
    <div class="contenedor">
        <div>
            <button class="btn btn-primary">Agregar Categoria</button>
        </div>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripcion</th>
                    <th>Estatus</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categorias as $categoria)
                <tr>
                    <td>{{$categoria->id}}</td>
                    <td>{{$categoria->nombre}}</td>
                    <td>{{$categoria->descripcion}}</td>
                    <td>{{$categoria->Estatus ? 'Activo' : 'Inactivo'}}</td>
                </tr>

                @empty
                    <tr>
                        <td colspan="4" class="text-center">No hay categorias</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection