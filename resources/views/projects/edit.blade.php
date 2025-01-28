@extends('layouts.app')

@section('content')
    <div class="row justify-content-center mt-3">
        <div class="col-10">
            <div class="card">
                <div class="card-header mb-3  bg-lime-lt ">
                    <h3 class="col-10 card-title ">Modificar Proyecto</h3>
                </div>
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible" role="alert">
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
                    {!! Form::model($project, [
                        'route' => ['projects.update', $project->project_id],
                        'method' => 'PUT',
                        'files' => true,
                    ]) !!}

                    @include('projects.partials.form')

                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
@endsection
