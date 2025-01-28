@extends('layouts.app')

@section('content')
<div class="container ">
    <div class="row justify-content-center pt-5">
        <div class="col-md-4 mt-5">
            <div class="card shadow bg-white " > 
                <div class="card-body">


                    <form method="POST" action="{{ route('login') }}">
                {{ Form::open(['route' => 'login']) }} 

                        <div class=" row">
                         
                            <div class="col-md-12 py-3 text-center  ">  <img src="{{asset('images/logo_agefred.png')}}" height="45" class="" alt="Agefred">
                            </div>
                            <div class="hr-text">
                                <span class="text-muted"> Acceder </span>
                              </div>
                            <div class="col-md-12 py-3">
                                <label for="email" class="form-label   text-md-right  text-muted">{{ __('E-Mail') }}</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                    name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class=" row">

                            <div class="col-md-12 py-2 mt-3">
                                <label for="password" class="form-label   text-md-right    text-muted">{{ __('Contraseña')
                                    }}</label>
                                <input id="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror" name="password"
                                    required autocomplete="current-password">

                                @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>



                        <div class=" row  justify-content-center my-2">
                            <div class="col-md-3 text-center">
                                <button type="submit" class="btn  btn-secondary">
                                 Entrar
                                </button>


                            </div>
                        </div>
            
                        {{ Form::close() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection