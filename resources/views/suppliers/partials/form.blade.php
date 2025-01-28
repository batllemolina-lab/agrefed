<div class="row">
    <div class="col-lg-2">
        {{ Form::label('supplier_num','Código Proveedor') }}
        {{ Form::text('supplier_num',$supplier->supplier_num ?? null,['class'=>'form-control','required'=>'required']) }}
    </div>
    <div class="col-lg-6">
        {{ Form::label('name','Nombre Proveedor') }}
        {{ Form::text('name',$supplier->name ?? null,['class'=>'form-control','required'=>'required']) }}
    </div>
    <div class="col-lg-2">
        {{ Form::label('cif','CIF') }}
        {{ Form::text('cif',$supplier->cif ?? null,['class'=>'form-control','required'=>'required']) }}
    </div>

    <div class="col-lg-2">
        {{ Form::label('forma_pago','Forma de pago') }}
        {{ Form::text('forma_pago',$supplier->forma_pago ?? null,['class'=>'form-control','required'=>'required']) }}
    </div>
</div>

<div class="row py-3">
    <div class="col-lg-4">
        {{ Form::label('contact_person','Persona de Contacto') }}
        {{ Form::text('contact_person',$supplier->contact_person ?? null,['class'=>'form-control']) }}
    </div>
    <div class="col-lg-5">
        {{ Form::label('contact_email','E-mail Contacto') }}
        {{ Form::email('contact_email',$supplier->contact_email ?? null,['class'=>'form-control']) }}
    </div>
    <div class="col-lg-3">
        {{ Form::label('telephone','Teléfono') }}
        {{ Form::text('telephone',$supplier->telephone ?? null,['class'=>'form-control' ]) }}
    </div>
</div>

<div class="row py-3">
    <div class="col-lg-3">
        {{ Form::label('cp','Código Postal') }}
        {{ Form::text('cp',$supplier->cp ?? null,['class'=>'form-control']) }}
    </div> 
    <div class="col-lg-4">
        {{ Form::label('poblacion','Población') }}
        {{ Form::text('poblacion',$supplier->poblacion ?? null,['class'=>'form-control' ]) }}
    </div> 
    <div class="col-lg-4">
        {{ Form::label('provincia','Provincia') }}
        {{ Form::text('provincia',$supplier->provincia ?? null,['class'=>'form-control' ]) }}
    </div> 
</div>

<div class="row py-3">

      
 <div class=" col-12 form-selectgroup form-selectgroup-boxes ">
                        
<div class="row py-3"> 
    <h4 class=" p-2 border-bottom text-left text-lime">Asignar Tipologías a Proveedor</h4>
            @foreach ($typologies as  $aux_relation)
            @isset($aux_relation)
              <label class="col-3 mb-3 form-selectgroup-item flex-fill">
                <input type="checkbox" name="tipologies[]" value="{{$aux_relation->id}}" class="form-selectgroup-input" 
                @isset($supplier)
                @if($supplier->typologies->contains($aux_relation->id))
                 checked
                @endif
                @endisset
                >
                
                <div class="form-selectgroup-label d-flex align-items-center p-3">
                    <div class="me-3">
                    <span class="form-selectgroup-check"></span>
                    </div>
                    <div class="form-selectgroup-label-content d-flex align-items-center text-muted">
                  
                    <div>
                        <div class="font-weight-medium">{{$aux_relation->name}}</div> 
                    </div>
                    <br>
                    <div class="font-weight-medium  badge bg-indigo-lt">{{$aux_relation->typology_code ?? '---'}}</div>
                        
                    </div>
                </div>
                </label>

                @endisset
        @endforeach
</div>
        </div> 

</div>

<div class="border-top   pt-2 mt-4 d-flex justify-content-between">

    <a href="{{ route('suppliers.index')}}" class="btn btn-outline-danger">Cancelar</a>

    {{ Form::submit('Confirmar',['class'=>'btn btn-md btn-success']) }}
</div>


</div>