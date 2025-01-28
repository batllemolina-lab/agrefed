<div class="row">
    <div class="col-lg-6">
        {{ Form::label('name','Nombre Técnico') }}
        {{ Form::text('name',$technic->name??null,['class'=>'form-control','required'=>'required']) }}
    </div>
    <div class="col-lg-6 ">
        {{ Form::label('email','Email') }}
        {{ Form::text('email',$technic->email??null,['class'=>'form-control','required'=>'required']) }}
    </div>
</div>

<div class="border-top   pt-2 mt-4 d-flex justify-content-between">
    <a href="{{ route('technicals.index')}}" class="btn btn-outline-danger">Cancelar</a>
    {{ Form::submit('Guardar',['class'=>'btn btn-success']) }}
</div>