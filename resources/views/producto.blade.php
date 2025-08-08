@extends('layouts.layoutDash')
@section('title', 'Productos')
@section('titulo', 'Productos')
@section('content')
    <div class="contenedor">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Stock Actual</th>
                    <th>Stock Minimo</th>
                    <th>Unid. Medida</th>
                    <th>Precio_compra</th>
                    <th>Fecha de Compra</th>
                    <th>Estado</th>
                    <th>Accion</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Pollo</td>
                    <td>10</td>
                    <td>5</td>
                    <td>Kg</td>
                    <td>100 $</td>
                    <td>{{date('d/m/Y')}}</td>
                    <td>Activo</td>

                </tr>
                <tr>
                    <td>2</td>
                    <td>Harina Pan</td>
                    <td>10</td>
                    <td>5</td>
                    <td>Pqta</td>
                    <td>100 $</td>
                    <td>{{date('d/m/Y')}}</td>
                    <td>Inactivo</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection