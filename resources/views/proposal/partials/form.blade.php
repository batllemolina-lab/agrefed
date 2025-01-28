<div class="card">
    <div
        class="card-header  @if ($proposal->total == null) bg-yellow-lt text-dark  @else bg-success  text-white @endif py-2 h4">

        {{ $proposal->partida->resumen }}
        <div class=" text-center ps-2 font-weight-normal">
            <div class=" "> Cantidad: {{ $proposal->partida->canpres }}
                {{ $arr_medidas[$proposal->partida->unidad_type] ?? '' }}</div>
        </div>
    </div>

    <div class="card-body">

        {{ Form::open(['route' => ['proposal.update_action', $proposal->proposal_code], 'files' => true]) }}

        <input type="hidden" name="code" value="{{ $proposal->proposal_code }}">
        <input type="hidden" name="project_code" value="{{ $proyecto->codigo }}">
        <input type="hidden" name="id" value="{{ $proposal->proposal_code }}">
        <input type="hidden" name="scode" value="{{ $proposal->supplier->id }}">

        <div class="row ">


            <div class="mb-1 col-lg-4 col-sm-12 ">
                <label class="form-label " for="total_{{ $proposal->id }}">Importe TOTAL para
                    <b>{{ $proposal->partida->canpres }}
                        {{ $arr_medidas[$proposal->partida->unidad_type] ?? '' }}</b></label>

                <div class="input-icon mb-3">
                    <input type="text" class="form-control text-end" name="total" id="total_{{ $proposal->id }}"
                        placeholder="0" required value="{{ $proposal->total }}">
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

                <label class="form-label" for="file_url_{{ $proposal->id }}">Adjuntar documento <small
                        class="text-muted"><em>[opcional]</em></small></label>
                <input type="file" class="form-control" class="form-control" data-id="id" name="file_url"
                    id="file_url_{{ $proposal->id }}">

                <br>

                <div class="pb-3 text-end">
                    @if (isset($proposal->file_url))
                        @if ($proposal->file_url != null)
                            <a href="{{ route('download_file', $proposal->file_url) }}" target="_blank"> <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="icon icon-tabler icon-tabler-paperclip small" width="15" height="15"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path
                                        d="M15 7l-6.5 6.5a1.5 1.5 0 0 0 3 3l6.5 -6.5a3 3 0 0 0 -6 -6l-6.5 6.5a4.5 4.5 0 0 0 9 9l6.5 -6.5">
                                    </path>
                                </svg> Ver archivo </a>
                        @endif
                    @endif
                </div>



            </div>



            <div class=" col-lg-6 col-sm-12  text-end">
                <label class="form-label text-start" for="comment{{ $proposal->id }}">Comentarios</label>
                <textarea class="form-control text-start" name="comment" id="comment{{ $proposal->id }}"
                    rows="7">{{ $proposal->comment }}</textarea>
            </div>






            <div class=" col-lg-2 col-sm-12  text-center  pt-5 ">
                <button class="btn rounded btn-md text-success  border-success " type="submit"><svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="icon icon-tabler icon-tabler-pencil text-success p-0 m-0  " width="15" height="15"
                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M4 20h4l10.5 -10.5a1.5 1.5 0 0 0 -4 -4l-10.5 10.5v4"></path>
                        <line x1="13.5" y1="6.5" x2="17.5" y2="10.5"></line>
                    </svg>
                    Modificar </button>
            </div>


        </div>
        {{ Form::close() }}
    </div>
