@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-1"></div>
    <div class="col-10">
        <div class="card">
            <div class="card-header mb-3 bg-lime-lt">
                <h3 class="col-10 card-title">Modificar División</h3>
            </div>
            <div class="card-body">
                {!!Form::model($division,['route'=>['divisions.update',$division->id],
                'method'=> 'PUT']) !!}

                @include('divisions.partials.form')

                {!!Form::close()!!}
            </div>
        </div>
    </div>
</div>
@endsection