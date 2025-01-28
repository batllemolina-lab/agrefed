@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-10">
            <div class="card mt-3">
                <div class="card-header mb-3  bg-lime-lt ">
                    <h3 class="col-6 card-title ">Crear Proyecto</h3>
                </div>
                @if ($errors->any())
                    {{-- <div class="alert alert-danger alert-dismissible">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div> --}}
                    <div class="alert alert-warning alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
                                <!-- SVG icon code with class="alert-icon" -->
                            </div>
                            <div>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <h4 class="alert-title">{{ $error }}</h4>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif
                <div class="card-body">

                    {{ Form::open(['route' => 'projects.store', 'files' => true]) }}
                    @include('projects.partials.form')
                    {{ Form::close() }}
                    {{-- {{ Form::open(['route' => 'projects.store', 'files' => true]) }} 
                @include('projects.partials.form_create') 
                {{ Form::close() }}


                {{ Form::open(['route' => 'projects.parse_excel_step01', 'files' => true]) }} 
                @include('projects.partials.form_parse_excels_001') 
                {{ Form::close() }} --}}
                </div>
            </div>
        </div>
    </div>
@endsection
