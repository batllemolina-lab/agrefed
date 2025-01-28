@extends('layouts.app')
@section('content')
    <!-- Page title -->
    <div class="page-header sticky-top bg-white shadow-sm py-2  px-2 mt-0">
        <div class="row align-items-center">
            <x-boton-volver />
            <div class="col-auto border-end">
                <span class=" h2 lh-sm antialiased fw-bolder"> {{ $proyecto->project_name }}</span><a
                    href="{{ route('projects.edit', $proyecto->codigo) }}" class=" d-inline btn  btn-sm border-0 px-0 pt-0"
                    id="nuevo_contenido"> <svg xmlns="http://www.w3.org/2000/svg"
                        class="icon icon-tabler icon-tabler-pencil text-success  p-0 m-0 mx-1" width="15" height="15"
                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M4 20h4l10.5 -10.5a1.5 1.5 0 0 0 -4 -4l-10.5 10.5v4"></path>
                        <line x1="13.5" y1="6.5" x2="17.5" y2="10.5"></line>
                    </svg></a><br>
                <small>REF.: {{ $proyecto->project_code }}</small>
            </div>
            <div class="col-auto ">

                <a href="{{ route('projects.gestion_proyecto_tree', $proyecto->codigo) }}"
                    class="btn border rounded  text-primary " id="nuevo_contenido"><svg xmlns="http://www.w3.org/2000/svg"
                        class="icon icon-tabler icon-tabler-table-import text-primary" width="15" height="15"
                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path
                            d="M4 13.5v-7.5a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-6m-8 -10h16m-10 -6v11.5m-8 3.5h7m-3 -3l3 3l-3 3">
                        </path>
                    </svg> Contenido </a>
                <a href="{{ route('projects.gestion_proyecto_partidas_tree', $proyecto->codigo) }}"
                    class="btn border btn-md rounded  btn-orange" id="nuevo_contenido"><svg
                        xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-table-import text-white"
                        width="15" height="15" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path
                            d="M4 13.5v-7.5a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-6m-8 -10h16m-10 -6v11.5m-8 3.5h7m-3 -3l3 3l-3 3">
                        </path>
                    </svg> Proveedores </a>
                <a href="{{ route('projects.inf_venta_gastos', $proyecto->codigo) }}"
                    class="btn border btn-md rounded  text-purple " id="nuevo_contenido"><svg
                        xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-table-import text-purple"
                        width="15" height="15" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path
                            d="M4 13.5v-7.5a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-6m-8 -10h16m-10 -6v11.5m-8 3.5h7m-3 -3l3 3l-3 3">
                        </path>
                    </svg> Ventas/Gastos </a>
            </div>
            <div class="col-auto ms-auto d-print-none  border-start">
                <div class="btn-list pt-1">
                    <a href="{{ route('send.email', $proyecto->codigo) }}" class="d-inline btn btn-success " id="send_mail">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-mail" width="24"
                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                            <polyline points="3 7 12 13 21 7"></polyline>
                        </svg>Enviar email
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 mt-2">
        <div class="card ">
            <div class="card-body p-1">
                @include('projects.partials.menu_proveedores')
                <table class="table table-sm table-bordered " id="table_contenido">
                    @foreach ($contenido_proyecto as $subpartidas)
                        @if ($subpartidas->typology)
                            @if ($subpartidas->obj > 0)
                                <tr class="text-muted bg-yellow-lt "
                                    data-tipo="tipology_{{ $subpartidas->typology_code ?? '' }}"
                                    id="{{ $subpartidas->codeproyect }}">
                                    <td width="80"> {{ $subpartidas->codeproyect }}
                                        <br>
                                        <h5
                                            class="antialiased font-thin text-uppercase badge bg-yellow-lt  fs-6 lh-sm  text-left small">
                                            {{ $subpartidas->tipo_content }}
                                        </h5>
                                    </td>
                                    <td width="520"
                                        class="small antialiased   @if ($subpartidas->tipo_content == 'descrip') border-0 @endif  ">
                                        <span
                                            class=" @if ($subpartidas->tipo_content == 'partida') h4 font-weight-bold text-dark @endif">{{ $subpartidas->resumen }}</span>
                                        <table class="small table">
                                            <tr>
                                                <td width="150" class="h5 text-dark p-0">
                                                    {{ number_format($subpartidas->impobj, 2, '.', '') }}€
                                                    <br />
                                                    {{ $subpartidas->canpres }} {{ $subpartidas->unidad_type }}
                                                </td>
                                                <td width="80" class="h3 p-0">
                                                </td>
                                                <td>
                                                    <select class="text-muted form-select form-select-sm sel_typ_capitulo"
                                                        data-id="{{ $subpartidas->id }}" disabled>
                                                        <option>{{ $subpartidas->typology_name }}</option>
                                                    </select>
                                                    <br />
                                                    <button class="btn btn-sm btn-light rounded text-center btn_attach_row"
                                                        data-id="{{ $subpartidas->id }}" data-bs-toggle="modal"
                                                        data-bs-target="#modal-edit-row">
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                            class="icon icon-tabler icon-tabler-paperclip small"
                                                            width="15" height="15" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h14v14H0z" fill="none"></path>
                                                            <path
                                                                d="M15 7l-6.5 6.5a1.5 1.5 0 0 0 3 3l6.5 -6.5a3 3 0 0 0 -6 -6l-6.5 6.5a4.5 4.5 0 0 0 9 9l6.5 -6.5">
                                                            </path>
                                                        </svg> Añadir información al proyecto
                                                    </button>
                                                    @if ($subpartidas->file_attach !== null)
                                                        <a href="{{ route('download_file', $subpartidas->file_attach) }}"
                                                            target="_blank"
                                                            class="btn btn-sm  rounded btn-azure m-1">Ver</a>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if ($subpartidas->descripcion !== null)
                                                <tr>
                                                    <td colspan="3" class="h4 font-weight-regular">
                                                        {!! nl2br($subpartidas->descripcion->descripcion) !!} </td>
                                                </tr>
                                            @endif
                                        </table>
                                    </td>
                                    <td class="  bg-white p-0">
                                        <table class="table  small  border  bg-white p-0 m-0">
                                            <thead>
                                                <th width="40"></th>
                                                <th width="220" class="border">Proveedor</th>
                                                <th width="90" class="text-center border">Enviado</th>
                                                <th width="90" class="text-center border">Respuesta </th>
                                                <th width="60" class="text-center border">Importe Prov.</th>
                                                <th width="80" class="text-center border p-1">Co.Obj*<span
                                                        class="font-weight-bold badge bg-yellow-lt">K</span> </th>
                                                <th width="60" class="text-center border">Diferencia</th>
                                                <th width="60" class="text-center border">%Diferencia</th>
                                                <th width="170" class="ps-3 border">Observaciones</th>
                                                <th width="90" class=" border">Archivo</th>
                                            </thead>
                                            @php
                                                $arr_suppliers_used = [];
                                            @endphp
                                            @foreach ($subpartidas->proposals as $propuesta)
                                                <tr class=" t_prov_{{ $propuesta['supplier_id'] ?? 0 }}">
                                                    <td width="20" class="border p-1">
                                                        <div class=" btn btn-sm btn-light btn_edit_propuesta p-1"
                                                            data-id="{{ $propuesta['id'] }}" data-bs-toggle="modal"
                                                            data-bs-target="#modal-edit-row">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                class="icon icon-tabler icon-tabler-pencil text-muted  p-0 m-0  "
                                                                width="15" height="15" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none">
                                                                </path>
                                                                <path
                                                                    d="M4 20h4l10.5 -10.5a1.5 1.5 0 0 0 -4 -4l-10.5 10.5v4">
                                                                </path>
                                                                <line x1="13.5" y1="6.5" x2="17.5"
                                                                    y2="10.5"></line>
                                                            </svg>
                                                        </div>
                                                    </td>
                                                    <td width="220" class=" ">
                                                        @if ($propuesta['sended_at'] == null)
                                                            <label class="form-check">
                                                                <input class="form-check-input sel_suppliers"
                                                                    {{ 'checked' }} data-id="{{ $subpartidas->id }}"
                                                                    value="{{ $propuesta['supplier_id'] }}"
                                                                    type="checkbox">
                                                                <span
                                                                    class="form-check-label">{{ $propuesta['name'] ?? '' }}</span>
                                                            </label>
                                                        @else
                                                            <span>{{ $propuesta['name'] }}</span>
                                                        @endif
                                                    </td>
                                                    <td width="90" class="border text-center">
                                                        @if ($propuesta['sended_at'] !== null)
                                                            {{ Carbon\Carbon::parse($propuesta['sended_at'])->format('dMy') }}
                                                        @endif
                                                    </td>
                                                    <td width="90" class="text-center">
                                                        @if ($propuesta['filled_at'] !== null)
                                                            {{ Carbon\Carbon::parse($propuesta['filled_at'])->format('dMy') }}
                                                        @endif
                                                    </td>
                                                    <td width="60"
                                                        class="text-end border @if ($propuesta['forced'] == 1) bg-purple-lt @endif">
                                                        <span
                                                            @if ($propuesta['forced'] == 1) data-bs-toggle="tooltip" data-bs-placement="top" title="Forzada" @endif>
                                                            @if ($propuesta['total'])
                                                                {{ number_format($propuesta['total'], 2, ',', '.') . '€' }}
                                                            @endif
                                                        </span>
                                                    </td>
                                                    <td class="text-end border p-1">
                                                        {{ number_format($subpartidas->impobj * ($proyecto->kvalue / 100), 2, ',', '.') }}€
                                                    </td>
                                                    <td width="60" class="text-end border">
                                                        @if ($propuesta['total'])
                                                            {{ number_format($propuesta['total'] - $subpartidas->impobj * ($proyecto->kvalue / 100), 2, ',', '.') . '€' }}
                                                        @endif
                                                    </td>
                                                    <td width="60" class="text-end border">

                                                        @if ($propuesta['total'] > 0 && $subpartidas->impobj > 0 && $proyecto->kvalue / 100 > 0)
                                                            {{ number_format(floatval($propuesta['total'] * 100) / floatval($subpartidas->impobj * ($proyecto->kvalue / 100)) - 100, 2, ',', '.') }}%
                                                        @endif
                                                    </td>
                                                    <td width="170" class="ps-3 border small text-muted">
                                                        {{ $propuesta['comment'] ?? '' }} </td>
                                                    <td width="90" class="small text-muted">
                                                        @if ($propuesta['file_url'] !== null)
                                                            <a href="{{ route('download_file', $propuesta['file_url']) }}"
                                                                target="_blank"> <svg xmlns="http://www.w3.org/2000/svg"
                                                                    class="icon icon-tabler icon-tabler-paperclip small"
                                                                    width="15" height="15" viewBox="0 0 24 24"
                                                                    stroke-width="2" stroke="currentColor" fill="none"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z"
                                                                        fill="none">
                                                                    </path>
                                                                    <path
                                                                        d="M15 7l-6.5 6.5a1.5 1.5 0 0 0 3 3l6.5 -6.5a3 3 0 0 0 -6 -6l-6.5 6.5a4.5 4.5 0 0 0 9 9l6.5 -6.5">
                                                                    </path>
                                                                </svg> Ver </a>
                                                        @endif

                                                    </td>
                                                </tr>
                                                @php
                                                    $arr_suppliers_used[] = $propuesta['supplier_id'];
                                                    
                                                @endphp
                                            @endforeach
                                        </table>
                                        <div class="row p-1 m-2">
                                            @if (count($subpartidas->suppliers) > 0)
                                                @foreach ($subpartidas->suppliers as $supplier)
                                                    @if ($supplier->id > 0)
                                                        @if (!in_array($supplier->id, $arr_suppliers_used))
                                                            @php
                                                                $checked = '';
                                                                $show = true;
                                                            @endphp

                                                            @foreach ($subpartidas->proposals as $aux_check)
                                                                @if (isset($supplier->id) && isset($aux_check->id))
                                                                    @if ($supplier->id == $aux_check->id)
                                                                        @php
                                                                            $checked = 'checked';
                                                                        @endphp
                                                                    @endif
                                                                @endif
                                                            @endforeach
                                                            @foreach ($subpartidas->proposals as $proposals)
                                                                @if ($proposals['supplier_id'] == $supplier->id)
                                                                    @php
                                                                        $show = false;
                                                                    @endphp
                                                                @endif
                                                            @endforeach
                                                            @if ($show == true)
                                                                <div class=" alert alert-info col-3 ms-1 p-2 cursor-pointer"
                                                                    data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    title="Click para añadir proveedor a esta partida">
                                                                    <label class="form-check cursor-pointer">
                                                                        <input
                                                                            class="form-check-input sel_suppliers cursor-pointer"
                                                                            {{ $checked ?? 'checked' }}
                                                                            data-id="{{ $subpartidas->id }}"
                                                                            value="{{ $supplier->id }}" type="checkbox">
                                                                        <span
                                                                            class="form-check-label">{{ $supplier->name }}</span>
                                                                    </label>
                                                                </div>
                                                            @endif
                                                        @endif
                                                    @endif
                                                @endforeach
                                            @endif
                                            @if ($subpartidas->typology->suppliers->count() == 0)
                                                <p class="text-muted text-center small"><em>No existen proveedores
                                                        asignados</em>
                                                </p>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @endif
                        @endif
                    @endforeach
                </table>
            </div>
        </div>
    </div>
    {{-- Modals --}}
    <div class="modal modal-blur fade" id="modal-edit-row" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content" id="response_content">

            </div>
        </div>
    </div>
    <div class="modal modal-blur fade" id="modal-addremove-supplier" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
            <div class="modal-content" id="response_content">
                <div class="modal-status bg-success"></div>
                <div class="modal-body   bg-green-lt text-center py-4">
                    <h3>Actualizando ..</h3>

                </div>
            </div>
        </div>
    </div>
@endsection

@push('css_scripts')
    <link href="{{ asset('assets/css/tabler-vendors.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/datatables.min.css') }}" rel="stylesheet" />
@endpush
@push('js_scripts')
    <script type="text/javascript">
        function check_tipo_sel(tipo) {

            if (localStorage.getItem("SEL_" + tipo) == 'on') {
                $('tr[data-tipo="' + tipo + '"]').fadeIn();
                $('#input_sel_' + tipo).prop("checked", true);
            } else {
                $('tr[data-tipo="' + tipo + '"]').fadeOut();
                $('#input_sel_' + tipo).prop("checked", false);
            }
        }
        if ($('.modal-backdrop').is(':visible')) {
            $('body').removeClass('modal-open');
            $('.modal-backdrop').remove();
        };
        $('.sel_check_tipo').on('change', function() {
            if ($(this).is(':checked')) {
                var element = $('tr[data-tipo="' + $(this).val() + '"]').fadeIn();
                localStorage.setItem('SEL_' + $(this).val(), 'on');
            } else {
                var element = $('tr[data-tipo="' + $(this).val() + '"]').fadeOut();
                localStorage.setItem('SEL_' + $(this).val(), 'off');
            }
        });
        $('.btn_edit_row').on('click', function() {

            var id_contenido = $(this).attr('data-id');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: '{{ route('projects.update_row_contenido') }}',
                type: 'POST',
                data: {
                    'id_contenido': id_contenido,
                    'id_proyecto': '{{ $proyecto->codigo }}',
                    '_token': $('#token').val()
                },
                beforeSend: function() {
                    $('#modal-edit-row').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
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
        $('.btn_edit_propuesta').on('click', function() {

            var id_prop = $(this).attr('data-id');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: '{{ route('projects.update_row_propuesta') }}',
                type: 'POST',
                data: {
                    'id_prop': id_prop,
                    'prjSel': '{{ $proyecto->codigo }}',
                    '_token': $('#token').val()
                },
                beforeSend: function() {
                    $('#modal-edit-row').modal();
                    $('#response_content').html(
                        '<div class="p-5 h3 text-center text-dark"><i class="icon-spinner2  spinner"></i> </div>'
                    );
                },
                success: function(response) {
                    $('#response_content').html(response);

                    $('.close').on('click', function() {
                        $('body').removeClass('modal-open');
                        $('.modal-backdrop').remove();
                    });
                },
                error: function(request, status, error) {
                    console.log(request.responseText);
                }
            });

        });
        $('.btn_attach_row').on('click', function() {

            var id_contenido = $(this).attr('data-id');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: '{{ route('projects.attach_file') }}',
                type: 'POST',
                data: {
                    'id_contenido': id_contenido,
                    'id_proyecto': '{{ $proyecto->codigo }}',
                    '_token': $('#token').val()
                },
                beforeSend: function() {
                    $('#modal-edit-row').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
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
        $('.btn_proposals_global_row').on('click', function() {

            var id_contenido = $(this).attr('data-id');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: '{{ route('projects.view_proposal_global') }}',
                type: 'POST',
                data: {
                    'id_contenido': id_contenido,
                    'id_proyecto': '{{ $proyecto->codigo }}',
                    '_token': $('#token').val()
                },
                beforeSend: function() {
                    $('#modal-edit-row').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
                    $('#response_content').html(
                        '<div class="p-5 h3 text-center text-dark"><i class="icon-spinner2 spinner"></i> </div>'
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
        $('.btn_new_row').on('click', function() {
            console.log('object');
            var id_contenido = $(this).attr('data-id');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: '{{ route('projects.create_row_contenido') }}',
                type: 'POST',
                data: {
                    'id_contenido': id_contenido,
                    'id_proyecto': '{{ $proyecto->codigo }}',
                    '_token': $('#token').val()
                },
                beforeSend: function() {
                    $('#modal-edit-row').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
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
        $('.sel_typ_capitulo').on('change', function() {
            $("#modal-addremove-supplier").modal('show');
            var typeSel = $(this).val();
            var rowSel = $(this).attr('data-id');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: '{{ route('projects.update_row_type') }}',
                type: 'POST',
                data: {
                    'typeSel': typeSel,
                    'rowSel': rowSel,
                    'prjSel': '{{ $proyecto->codigo }}',
                    '_token': $('#token').val()
                },

                success: function(response) {
                    /* location.reload(); */
                    $('body').removeClass('modal-open');
                    $('.modal-backdrop').remove();
                    $("#modal-addremove-supplier").modal('hide');
                },
                error: function(request, status, error) {
                    console.log(request.responseText);
                }
            });
        });
        $('.sel_suppliers').change(function() {
            if ($(this).is(':checked')) {
                var checked = 1;
            } else {
                var checked = 0;
            }

            /* $("#modal-addremove-supplier").modal('show'); */

            var supplier_id = $(this).val();
            var partida_id = $(this).attr('data-id');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: '{{ route('projects.update_suppliers') }}',
                type: 'POST',
                data: {
                    'supplier_id': supplier_id,
                    'partida_id': partida_id,
                    'checked': checked,
                    'prjSel': '{{ $proyecto->codigo }}',
                    '_token': $('#token').val()
                },

                success: function(response) {
                    /* location.reload(); */
                    /* $('body').removeClass('modal-open'); */
                    /* $('.modal-backdrop').remove();
                    $("#modal-addremove-supplier").modal('hide'); */
                },
                error: function(request, status, error) {
                    console.log(request.responseText);
                }
            });

        });
    </script>
@endpush
