<button type="button" class="btn-close close-modal" data-bs-dismiss="modal" aria-label="Close"></button>


{!! Form::open(['route' => 'projects.update_row_propuesta_action', 'method' => 'PUT', 'files' => true]) !!}
{!! Form::hidden('proyectocontent', $proyecto->codigo) !!}
{!! Form::hidden('proposal_id', $propuesta->id) !!}
<div class="modal-body text-center py-4">
    <h3>Modificar propuesta de {{ $propuesta->supplier->name }} para: <br>
        <small class="text-muted">{{ $propuesta->partida->resumen }}</small>
    </h3>
    <hr>
    <div class="row pb-3">

        <div class="col-lg-4 pb-3 text-start">
            <label class="form-label">Importe * </label>
            <div class="input-icon mb-3">
                <input type="text" class="form-control text-end" name="total" placeholder="0000.00" required
                    value="{{ $propuesta->total ?? null }}">
                <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-currency-euro"
                        width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M17.2 7a6 7 0 1 0 0 10"></path>
                        <path d="M13 10h-8m0 4h8"></path>
                    </svg>
                </span>
            </div>
        </div>

        <div class="col-lg-8 pb-3 text-start">
            {{ Form::label('file_url', 'Archivo adjunto proveedor', ['class' => 'form-label']) }}
            {{ Form::file('file_url', null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>

        <div class="col-lg-6 pb-3 text-start">
            {{ Form::label('sended_at', 'Fecha enviado', ['class' => 'form-label']) }}
            {{ Form::date('sended_at', Carbon\Carbon::parse($propuesta->sended_at)->format('Y-m-d') ?? null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>

        <div class="col-lg-6 pb-3 text-start">
            {{ Form::label('filled_at', 'Fecha Respuesta', ['class' => 'form-label']) }}
            {{ Form::date('filled_at', Carbon\Carbon::parse($propuesta->filled_at)->format('Y-m-d') ?? null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>

        <div class="col-lg-12 pb-3 text-start">
            {{ Form::label('comment', 'Comentarios', ['class' => 'form-label']) }}
            {{ Form::textarea('comment', $propuesta->comment ?? null, ['class' => 'form-control', 'required' => 'required', 'rows' => '3']) }}
        </div>

        <div class="mb-3 text-start mt-3">
            <div class="form-label">¿Esta propuesta está forzada? </div>
            <label class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="forced"
                    @if ($propuesta->forced == 1) checked @endif>
                <span class="form-check-label"> Sí</span>
            </label>
        </div>



    </div>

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

{{-- {!! Form::close() !!} --}}
