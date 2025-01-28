<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @csrf

    <meta name="robots" content="noindex" />
    <meta name="googlebot" content="noindex" />
    <title>{{ $proyecto->project_name }}</title>
    <link href="{{ asset('assets/css/tabler.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/tabler-vendors.min.css') }}" rel="stylesheet" />

</head>

<body>

    <div class="page-header bg-white sticky-top mt-0">

        <div class="container-fluid mt-1">


            <div class="row py-1 my-1 mb-3 ">
                <div class="col-2 bg-white"><img src="{{ asset('images/logo_agefred.png') }}" class="img-fluid"
                        alt="Agefred"></div>

                <div class="col-2 text-start">
                    <h5 class="text-muted fw-thin lh-sm ">Proveedor:</h5>
                    <h3 class="text-dark fw-thin lh-sm ">{{ $supplier->name }}</h3>
                </div>


                <div class=" col-lg-4  col-sm-12 ">
                    <h5 class="text-muted fw-thin lh-sm ">Proyecto:</h5>
                    <h3 class="d-inline lh-sm antialiased fw-bolder">{{ $proyecto->project_name }}</h3>
                </div>



                <div class=" col-lg-4 text-start small">
                    Presupuestos solicitados: {{ $estatus_proposals['presupuestos_total'] }} | Enviados:
                    {{ $estatus_proposals['presupuestos_enviadas'] }} | Pendientes:
                    {{ $estatus_proposals['presupuestos_pendientes'] }}

                    <hr class="p-0 my-1">
                    Este proyecto aceptará propuestas hasta el:
                    {{ \Carbon\Carbon::parse($proyecto->offer_expiration_date)->format('d/m/Y') }}
                </div>

            </div>




            <div class="container mt-1">

                @if (session('success'))
                    <div class="alert alert-important alert-success alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                            </div>
                            <div>
                                <div class="text-white">{!! session('success') !!}</div>
                            </div>
                        </div>
                        <a class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="close"></a>

                    </div>
                @endif
                @if (session('warning'))
                    <div class="alert alert-important alert-warning alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                            </div>
                            <div>
                                <div class="text-white">{!! session('warning') !!}</div>
                            </div>
                        </div>
                        <a class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="close"></a>

                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-important alert-warning alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                            </div>
                            <div>
                                <div class="text-white">{!! session('error') !!}</div>
                            </div>
                        </div>
                        <a class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif



                <div class=" card bg-light mb-4">

                    <div class="row p-3">

                        <div class="col-lg-3 col-sm-12 pb-3  ">
                            <p class="text-muted">Adjuntar un archivo conjunto para todas las peticiones de
                                presupuesto.<br>Tipos de archivo permitido, PDF, XLS</p>

                            {{ Form::open(['route' => ['proposal.store_all', $proyecto->codigo], 'files' => true]) }}

                            <input type="hidden" name="project_id" value="{{ $proyecto->project_id }}">
                            <input type="hidden" name="project_code" value="{{ $proyecto->codigo }}">
                            <input type="hidden" name="supplier_id" value="{{ $supplier->id }}">
                            <input type="hidden" name="project_send_code"
                                value="{{ $supplier->code . '_' . $proyecto->codigo }}">

                        </div>

                        <div class="col-lg-3 col-sm-12 mb-3  pt-2">
                            <label class="form-label" for="file_url_global">Adjuntar documento * </label>
                            <input type="file" class="form-control" class="form-control" data-id="id"
                                name="file_url_global" id="file_url_global" required>

                        </div>

                        <div class="col-lg-4 col-sm-12 mb-3 pt-2">
                            <label class="form-label text-start" for="comment">Comentarios</label>
                            <textarea class="form-control text-start" name="comment" id="comment" rows="2"></textarea>
                        </div>


                        <div class="col-lg-2 col-sm-12 text-center pt-4">
                            <button class="btn  text-success  border-success" type="submit"> Enviar <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="icon icon-tabler icon-tabler-send ms-1 text-success" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <line x1="10" y1="14" x2="21" y2="3"></line>
                                    <path
                                        d="M21 3l-6.5 18a0.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a0.55 .55 0 0 1 0 -1l18 -6.5">
                                    </path>
                                </svg>
                            </button>
                        </div>

                    </div>
                </div>



                {{ Form::close() }}


                <h2 class="border-bottom mb-3">Desglose de partidas a presupuestar:</h2>


                @foreach ($proposals as $proposal)
                    <div class="col-lg-12 col-sm-12 my-3">
                        <div class=" card @if ($proposal->total == null) border @else  border-success @endif ">
                            <div
                                class="card-header  @if ($proposal->total == null) bg-yellow-lt text-dark  @else bg-success  text-white @endif py-2 h4">

                                {{ $proposal->partida->resumen }}
                                <div class=" text-center ps-2 font-weight-normal">
                                    <div class=" "> Cantidad: {{ $proposal->partida->canpres }}
                                        {{ $arr_medidas[$proposal->partida->unidad_type] ?? '' }}</div>
                                </div>
                            </div>
                            <div class="card-body p-3">

                                <div class="row">

                                    <div class=" col-lg-4 col-sm-12 bg-light p-3 border">
                                        <ul class="small">
                                            @foreach ($proposal->partida->childs as $descrips)
                                                <li> {!! $descrips->resumen !!}</li>
                                            @endforeach
                                            @if ($proposal->partida->descripcion !== null)
                                                <li>{!! nl2br($proposal->partida->descripcion->descripcion) !!} </li>
                                            @endif
                                        </ul>
                                    </div>

                                    <div class=" col-lg-8 col-sm-12 py-2">

                                        @if ($proposal->total == null)
                                            {{ Form::open(['route' => ['proposal.store', $proposal->proposal_code], 'files' => true]) }}

                                            <input type="hidden" name="code" value="{{ $proposal->proposal_code }}">
                                            <input type="hidden" name="project" value="{{ $proposal->project_id }}">
                                            <input type="hidden" name="project_send_code"
                                                value="{{ $supplier->code . '_' . $proyecto->codigo }}">
                                            <input type="hidden" name="id" value="{{ $proposal->id }}">

                                            <div class="row ">


                                                <div class="mb-1 col-lg-4 col-sm-12 ">
                                                    <label class="form-label "
                                                        for="total_{{ $proposal->id }}">Importe TOTAL para
                                                        <b>{{ $proposal->partida->canpres }}
                                                            {{ $arr_medidas[$proposal->partida->unidad_type] ?? '' }}</b></label>

                                                    <div class="input-icon mb-3">
                                                        <input type="text" class="form-control text-end" name="total"
                                                            id="total_{{ $proposal->id }}" placeholder="0" required>
                                                        <span class="input-icon-addon">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                class="icon icon-tabler icon-tabler-currency-euro"
                                                                width="24" height="24" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none">
                                                                </path>
                                                                <path d="M17.2 7a6 7 0 1 0 0 10"></path>
                                                                <path d="M13 10h-8m0 4h8"></path>
                                                            </svg>
                                                        </span>
                                                    </div>

                                                    <label class="form-label"
                                                        for="file_url_{{ $proposal->id }}">Adjuntar documento <small
                                                            class="text-muted"><em>[opcional]</em></small></label>
                                                    <input type="file" class="form-control" class="form-control"
                                                        data-id="id" name="file_url"
                                                        id="file_url_{{ $proposal->id }}">
                                                </div>






                                                <div class=" col-lg-6 col-sm-12 text-end">
                                                    <label class="form-label text-start"
                                                        for="comment{{ $proposal->id }}">Comentarios</label>
                                                    <textarea class="form-control text-start" name="comment" id="comment{{ $proposal->id }}" rows="5"></textarea>
                                                </div>






                                                <div class=" col-lg-2 col-sm-12 text-end  pt-5 ">
                                                    <button class="btn rounded btn-md text-success  border-success "
                                                        type="submit"> Enviar <svg xmlns="http://www.w3.org/2000/svg"
                                                            class="icon icon-tabler icon-tabler-send ms-1 text-success"
                                                            width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                                            stroke="currentColor" fill="none" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                            <line x1="10" y1="14" x2="21" y2="3"></line>
                                                            <path
                                                                d="M21 3l-6.5 18a0.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a0.55 .55 0 0 1 0 -1l18 -6.5">
                                                            </path>
                                                        </svg>
                                                    </button>
                                                </div>


                                            </div>
                                            {{ Form::close() }}
                                        @else
                                            <div class="row">

                                                <div class=" col-lg-6 col-sm-12   text-start  ">
                                                    <div class="text-success py-3">Presupuesto enviado el
                                                        {{ Carbon\Carbon::parse($proposal->sended_at)->format('dMy \a \l\a\s H:i') }}
                                                    </div>
                                                    <table class="table border">

                                                        <tr>
                                                            <td width="180" class="border-end "><b
                                                                    class="text-muted">Importe:</b></td>
                                                            <td>{{ number_format($proposal->total, 2, ',', '.') . '€' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="border-end"><b class="text-muted">Archivo
                                                                    adjuntado:</b></td>
                                                            <td>
                                                                @if (isset($proposal->file_url))
                                                                    @if ($proposal->file_url != null)
                                                                        <a href="{{ route('download_file', $proposal->file_url) }}"
                                                                            target="_blank"> <svg
                                                                                xmlns="http://www.w3.org/2000/svg"
                                                                                class="icon icon-tabler icon-tabler-paperclip small"
                                                                                width="15" height="15"
                                                                                viewBox="0 0 24 24" stroke-width="2"
                                                                                stroke="currentColor" fill="none"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round">
                                                                                <path stroke="none" d="M0 0h24v24H0z"
                                                                                    fill="none"></path>
                                                                                <path
                                                                                    d="M15 7l-6.5 6.5a1.5 1.5 0 0 0 3 3l6.5 -6.5a3 3 0 0 0 -6 -6l-6.5 6.5a4.5 4.5 0 0 0 9 9l6.5 -6.5">
                                                                                </path>
                                                                            </svg> Ver archivo </a>
                                                                    @endif
                                                                @endif

                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td class="border-end"><b
                                                                    class="text-muted">Comentarios:</b></td>
                                                            <td class="small">{{ $proposal->comment ?? '' }}
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>

                                                <div class=" col-lg-6  col-sm-12 text-center pt-5">
                                                    <button type="button"
                                                        class="btn rounded text-center btn_edit_proposal border-success text-success"
                                                        data-id="{{ $proposal->id }}"
                                                        data-scode="{{ $proposal->supplier_id }}"
                                                        data-bs-toggle="modal" data-bs-target="#modal_edit_row">
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                            class="icon icon-tabler icon-tabler-pencil text-success p-0 m-0  "
                                                            width="15" height="15" viewBox="0 0 24 24" stroke-width="2"
                                                            stroke="currentColor" fill="none" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                            <path
                                                                d="M4 20h4l10.5 -10.5a1.5 1.5 0 0 0 -4 -4l-10.5 10.5v4">
                                                            </path>
                                                            <line x1="13.5" y1="6.5" x2="17.5" y2="10.5"></line>
                                                        </svg> Modificar propuesta
                                                    </button>
                                                </div>


                                            </div>
                                        @endif

                                    </div>

                                </div>

                            </div>
                        </div>

                    </div>
                @endforeach







            </div>

        </div>



    </div>

    <div class="modal modal-blur fade" id="modal_edit_row" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="card">
                    <div class="card-body p-1" id="response_content"></div>
                </div>
            </div>
        </div>
    </div>



    <script src="{{ asset('assets/js/tabler.min.js') }}" defer></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <script>
        $('.btn_edit_proposal').on('click', function() {
            var typeSel = $(this).val();
            var rowSel = $(this).attr('data-id');
            var scode = $(this).attr('data-scode');


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: '{{ route('proposals.update_proposal_supplier', [$proyecto->codigo]) }}',
                type: 'POST',
                data: {
                    'typeSel': typeSel,
                    'scode': scode,
                    'codetransitional': '{{ now()->format('Smsmyds') }}',
                    'rowSel': rowSel,
                    'prjSel': '{{ $proyecto->codigo }}',
                    '_token': $('#token').val()
                },
                beforeSend: function() {
                    $('#response_content').html(
                        '<div class="p-5 h3 text-center text-dark"><i class="icon-spinner2  spinner"></i> </div>'
                    );
                },
                success: function(response) {
                    $('#response_content').html(response);
                },
                error: function(request, status, error) {
                    console.log(request.responseText);
                }
            });
        });
    </script>

</body>

</html>
