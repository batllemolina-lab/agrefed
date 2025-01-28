@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-1"></div>
    <div class="col-6">
        <div class="card">
            <div class="card-header mb-3 bg-lime-lt">
                <h3 class="col-10 card-title">Modificar Técnico</h3>
            </div>
            <div class="card-body">
                {!!Form::model($technical,['route'=>['technicals.update',$technical->id],
                'method'=> 'PUT']) !!}

                @include('technicals.partials.form')

                {!!Form::close()!!}
            </div>
        </div>
    </div>
</div>
@endsection