@extends('layouts.app')

@section('content')

<div class="page-wrapper">

    <div class="page-body">
        <div class="container-xl">
            <div class="row row-cards">
                <div class="col-4"> 
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Proyectos</h3>
                                </div>
                                <div class="card-body">
                                    <p>Listado de proyectos: crea nuevos proyectos o edita los que aún no se han tramitado.</p>
                                    <a href="{{route('projects.index')}}" class="btn btn-sm btn-light bg-azure-lt">Ver Proyectos</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-4">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Proveedores</h3>
                                </div>
                                <div class="card-body">
                                    <p>Listado de proveedores: asigna los proveedores a las tipologías de negocio según el sector al que pretenezcan.</p>
                                    <a href="{{route('suppliers.index')}}" class="btn btn-sm btn-light bg-azure-lt">Ver Proveedores</a>
                                </div>
                            </div>
                        </div>
    
                    <div class="col-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Tipologías</h3>
                            </div>
                            <div class="card-body">
                                <p>Listado de tipologías: ordena los proveedores por prioridad para cada tipología de negocio.</p>
                                <a href="{{route('typologies.index')}}" class="btn btn-sm btn-light bg-azure-lt">Ver tipologías</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    @endsection
