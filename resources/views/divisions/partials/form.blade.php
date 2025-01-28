<div class="row">
    <div class="col-lg-10">
        {{ Form::label('division_name', 'Nombre División') }}
        {{ Form::text('division_name', $division->division_name ?? null, ['class' => 'form-control', 'required' => 'required']) }}
    </div>
    <div class="col-lg-2">
        {{ Form::label('mb', '% MB') }}
        {{ Form::number('mb', $division->mb ?? null, ['class' => 'form-control', 'required' => 'required', 'min' => '0', 'max' => '100', 'step' => 'any']) }}
    </div>
</div>

<div class="border-top   pt-2 mt-4 d-flex justify-content-between">
    <a href="{{ route('divisions.index') }}" class="btn btn-outline-danger">Cancelar</a>
    {{ Form::submit('Guardar', ['class' => 'btn btn-success']) }}
</div>
