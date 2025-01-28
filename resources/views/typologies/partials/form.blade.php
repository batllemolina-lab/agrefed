<div class="row">
    <div class="col-lg-4">
        {{ Form::label('typology_code','Código Tipología') }}
        {{ Form::text('typology_code',$typology->typology_code??null,['class'=>'form-control' ]) }}
    </div>
    <div class="col-lg-4">
        {{ Form::label('name','Nombre Tipología') }}
        {{ Form::text('name',$typology->name??null,['class'=>'form-control','required'=>'required']) }}
    </div>

    <div class="col-lg-4">
        {{ Form::label('tipo','Tipo ') }}
        {{ Form::select('tipo',$tipos_subpartidas, $typology->tipo ??null,['class'=>'form-select','required'=>'required']) }}
    </div>
</div>
@if (isset($typologies_supplier))


<div class="row py-4">
    <div class="row justify-content-center">
        <h4 class="bg-lime-lt p-2 border-bottom text-center border-top w-50">Ordena a los proveedores según su prioridad
        </h4>
    </div>

    <div class="row justify-content-center">

        <table class="table table-sm  bg-white w-50" id="formTable" data-sortable>
            <thead>
                <tr>
                    <th></th> 
                    <th>Núm. Prov.</th>
                    <th>Proveedor</th>
                </tr>
            </thead>
            <tbody id="sortThis">
                @foreach ($typologies_supplier as $aux_relation)  
                <tr id="sup_bloque_{{$aux_relation->id}}" data-index="{{ $aux_relation->pivot->id }}"
                    data-position="{{ $aux_relation->pivot->supplier_priority ?? 0}}"
                    data-typology="{{ $aux_relation->pivot->typology_id }}"
                    data-supplier="{{ $aux_relation->pivot->supplier_id }}">
                   <td>    <div class=" handle btn border-grey-300 text-muted btn-sm p-1" title="Ordenar">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrows-down-up" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <line x1="17" y1="3" x2="17" y2="21"></line>
                        <path d="M10 18l-3 3l-3 -3"></path>
                        <line x1="7" y1="21" x2="7" y2="3"></line>
                        <path d="M20 6l-3 -3l-3 3"></path>
                     </svg></td> 
                    <td>
                        {{ $aux_relation->supplier_num}} <br>
                    </td>
                    <td>
                        {{ $aux_relation->name}} <br>
                    </td>
                </tr>

                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endif


<div class="border-top   pt-2 mt-4 d-flex justify-content-between">
    <a href="{{ route('typologies.index')}}" class="btn btn-outline-danger">Cancelar</a>
    {{ Form::submit('Guardar',['class'=>'btn btn-success']) }}
</div>