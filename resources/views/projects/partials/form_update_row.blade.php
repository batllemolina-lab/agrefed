<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>


{!! Form::model($proyecto_contenido, ['route' => ['projects.update_row_contenido_action'], 'method' => 'PUT']) !!}
{!! Form::hidden('proyectocontent', $proyecto_contenido->id) !!}
{!! Form::hidden('proyectocontentcode', $proyecto_contenido->proyecto->codigo) !!}
<div class="modal-body text-center py-4">

    <h3>Modificar: </h3>

    <h5>{{ $proyecto_contenido->project_code }}</h5>
    <p>
        {{ $proyecto_contenido->resumen }}
    </p>
    {!! Form::select('tipo_contenido_sel', $arr_select, $proyecto_contenido->tipo_content ?? null, [
        'class' => 'form-select',
    ]) !!}

</div>
<div class="modal-footer">
    <div class="w-100">
        <div class="row">
            <div class="col">

                <a href="#" class="btn btn-white w-100 close" data-bs-dismiss="modal">
                    Cancelar
                </a>
            </div>
            <div class="col">
                <button type="submit" href="" id="" class="btn btn-success w-100">
                    Modificar
                </button>
            </div>
        </div>
    </div>
</div>

{!! Form::close() !!}
