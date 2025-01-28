@extends('layouts.app')
@section('content')
    <!-- Page title -->
    <div class="page-header sticky-top bg-white shadow-sm py-2  px-2 mt-0">
        <div class="row align-items-center">
            <x-boton-volver />

            <div class="col-auto border-end">
                <span class=" h2 lh-sm antialiased fw-bolder "> {{ $proyecto->project_name }}</span><a
                    href="{{ route('projects.edit', $proyecto->codigo) }}" class=" d-inline btn btn-sm border-0 px-0 pt-0"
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
                    class="btn border btn-md rounded  bg-orange  text-white" id="nuevo_contenido"><svg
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
                    <div class="d-inline btn btn-light btn_new_row" data-id="{{ $proyecto->codigo }}" data-bs-toggle="modal"
                        data-bs-target="#modal-edit-row"> <svg xmlns="http://www.w3.org/2000/svg"
                            class="icon icon-tabler icon-tabler-new-section" width="24" height="24"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <line x1="9" y1="12" x2="15" y2="12"></line>
                            <line x1="12" y1="9" x2="12" y2="15"></line>
                            <path
                                d="M4 6v-1a1 1 0 0 1 1 -1h1m5 0h2m5 0h1a1 1 0 0 1 1 1v1m0 5v2m0 5v1a1 1 0 0 1 -1 1h-1m-5 0h-2m-5 0h-1a1 1 0 0 1 -1 -1v-1m0 -5v-2m0 -5">
                            </path>
                        </svg></div>

                </div>

            </div>

        </div>
    </div>

    <div class="col-12 mt-2">
        <div class="card ">
            <div class="card-body p-1">

                <div class="row p-2">
                    <div class="col text-center">
                        <a href="{{ route('projects.gestion_proyecto_partidas_tree', $proyecto->codigo) }}"
                            class="btn btn-light btn-sm rounded p-2  "> Ver partidas </a>
                        <a href="{{ route('projects.gestion_proyecto_tipologias_tree', $proyecto->codigo) }}"
                            class="btn btn-light btn-sm rounded p-2  "> Resumen Tipología Proveedores </a>
                        <a href="{{ route('projects.gestion_proyecto_proveedores_tree', $proyecto->codigo) }}"
                            class="btn btn-info btn-sm rounded p-2  "> Ver Proveedores </a>
                    </div>
                </div>




                <div class="row p-2">
                    <div class="col-12">

                        @foreach ($proveedores as $proveedor)
                            <h3 class="text-info border-bottom">{{ $proveedor[0]->supplier->name }}</h3>
                            <table class="table table-sm table-bordered table-hover">
                                @foreach ($proveedor as $propuestas)
                                    <tr class="text-muted {{ $propuestas->partida->codeproyect ?? 'otros' }}    tr_aceptar_row_{{ $propuestas->partida->id ?? '0' }}"
                                        id="tr_propuesta_{{ $propuestas->id ?? '0' }}">
                                        <td width="80" class="small">
                                            {{ $propuestas->partida->codeproyect ?? 'otros' }} </td>

                                        <td width="80" class=" small">
                                            <h5
                                                class="antialiased font-thin text-uppercase badge {{ $arr_class_badge[$propuestas->partida->tipo_content] }}  w-100 text-left small">
                                                {{ $propuestas->partida->tipo_content }}
                                            </h5>
                                        </td>

                                        <td width="420" class="small antialiased"
                                            @if ($propuestas->partida->tipo_content == 'descrip') colspan="5" @endif>
                                            {{ $propuestas->partida->resumen }}
                                        </td>

                                        <td width="65" class=" text-center small">{{ $propuestas->partida->canpres }}
                                            {{ $propuestas->partida->unidad_type }}</td>

                                        <td width="40" class="text-end">
                                            {{ number_format($propuestas->partida->impobj, 2, '.', '') }}€</td>

                                        <td width="120">
                                            <button type="button"
                                                class="btn btn-sm btn-info btn-block  btn_aceptar btn_aceptar_row_{{ $propuestas->partida->id ?? '0' }}"
                                                data-code_partida="{{ $propuestas->partida->id ?? '0' }}"
                                                data-code_propuesta="{{ $propuestas->id ?? '0' }}">Aceptar
                                                propuesta</button>
                                            <button type="button"
                                                class="btn btn-sm btn-pink btn-block  btn_cancelar_aceptar btn_cancelar_aceptar_{{ $propuestas->id ?? '0' }}"
                                                data-code_partida="{{ $propuestas->partida->id ?? '0' }}"
                                                data-code_propuesta="{{ $propuestas->id ?? '0' }}"
                                                style="display: none;">Cancelar aceptado</button>
                                        </td>

                                    </tr>
                                @endforeach
                            </table>
                        @endforeach

                    </div>
                </div>



            </div>
        </div>
    </div>



    <div class="modal modal-blur fade" id="modal-edit-row" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
            <div class="modal-content" id="response_content">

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


        $('.sel_check_tipo').on('change', function() {
            if ($(this).is(':checked')) {
                var element = $('tr[data-tipo="' + $(this).val() + '"]').fadeIn();
                localStorage.setItem('SEL_' + $(this).val(), 'on');
            } else {
                var element = $('tr[data-tipo="' + $(this).val() + '"]').fadeOut();
                localStorage.setItem('SEL_' + $(this).val(), 'off');
            }
        });








        $('.btn_aceptar').on('click', function(e) {
            let partida_id = $(this).attr('data-code_partida');
            let propuesta_id = $(this).attr('data-code_propuesta');
            $('.tr_aceptar_row_' + partida_id).addClass('bg-light');
            $('.btn_aceptar_row_' + partida_id).hide();
            $('.btn_cancelar_aceptar_' + propuesta_id).fadeIn();

            $('#tr_propuesta_' + propuesta_id).removeClass('bg-light');
            $('#tr_propuesta_' + propuesta_id).addClass('bg-teal-lt');


            //ajax post
            console.log(partida_id, e, propuesta_id);
        });





        $('.btn_cancelar_aceptar').on('click', function(e) {
            let partida_id = $(this).attr('data-code_partida');
            let propuesta_id = $(this).attr('data-code_propuesta');
            $('.tr_aceptar_row_' + partida_id).removeClass('bg-light');
            $('.btn_aceptar_row_' + partida_id).show();
            $('.btn_cancelar_aceptar_' + propuesta_id).hide();

            $('#tr_propuesta_' + propuesta_id).removeClass('bg-light');
            $('#tr_propuesta_' + propuesta_id).removeClass('bg-teal-lt');

            //ajax post
            console.log(partida_id, e, propuesta_id);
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
                    location.reload();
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
                    location.reload();
                },
                error: function(request, status, error) {
                    console.log(request.responseText);
                }
            });

        });
    </script>
@endpush
