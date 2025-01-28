@extends('layouts.app')

@section('content')
    <style type="text/css">
        .fixed-col1 {
            position: -webkit-sticky;
            position: sticky;
            left: 0;
            z-index: 2;

            width: 140px;
        }

        .fixed-col2 {
            position: -webkit-sticky;
            position: sticky;
            left: 40px;
            width: 140px;
            z-index: 2;
            background-color: #fff;
        }

        .fixed-col3 {
            position: -webkit-sticky;
            position: sticky;
            left: 285px;
            z-index: 2;

        }

        .fixed-col4 {
            position: -webkit-sticky;
            position: sticky;
            left: 380px;
            z-index: 2;

        }

        .fixed-col5 {
            position: -webkit-sticky;
            position: sticky;
            left: 475px;
            z-index: 2;

        }

        .fixed-col6 {
            position: -webkit-sticky;
            position: sticky;
            left: 570px;
            z-index: 2;

        }
    </style>
    {!! Form::open(['route' => 'projects.inf_venta_gastos_update_action', 'files' => false]) !!}
    {!! Form::hidden('proyecto_id', $proyecto->project_id) !!}
    <div class="page-header sticky-top bg-white shadow-sm py-2  px-2 mt-0">

        <div class="row align-items-center">

            <x-boton-volver url="{{ route('projects.index') }}" />

            <div class="col-auto border-end">
                <span class=" h2 lh-sm antialiased fw-bolder "> {{ $proyecto->project_name }}</span><a
                    href="{{ route('projects.edit', $proyecto->codigo) }}" class=" d-inline btn  btn-sm border-0 px-0 pt-0"
                    type="button" id="nuevo_contenido"> <svg xmlns="http://www.w3.org/2000/svg"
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
                    class="btn border rounded  text-primary " type="button" id="nuevo_contenido"><svg
                        xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-table-import text-primary"
                        width="15" height="15" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path
                            d="M4 13.5v-7.5a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-6m-8 -10h16m-10 -6v11.5m-8 3.5h7m-3 -3l3 3l-3 3">
                        </path>
                    </svg> Contenido </a>

                <a href="{{ route('projects.gestion_proyecto_partidas_tree', $proyecto->codigo) }}"
                    class="btn border btn-md rounded  text-orange" type="button" id="nuevo_contenido"><svg
                        xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-table-import text-orange"
                        width="15" height="15" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path
                            d="M4 13.5v-7.5a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-6m-8 -10h16m-10 -6v11.5m-8 3.5h7m-3 -3l3 3l-3 3">
                        </path>
                    </svg> Proveedores </a>

                <a href="{{ route('projects.inf_venta_gastos', $proyecto->codigo) }}"
                    class="btn border btn-md rounded  btn-purple " type="button" id="nuevo_contenido"><svg
                        xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-table-import text-white"
                        width="15" height="15" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path
                            d="M4 13.5v-7.5a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-6m-8 -10h16m-10 -6v11.5m-8 3.5h7m-3 -3l3 3l-3 3">
                        </path>
                    </svg> Ventas/Gastos </a>

            </div>



            <div class="col-auto ms-auto d-print-none border-start">

                <button class="btn border-danger bg-red-lt" type="button" id="certificar_contenido"
                    data-id="{{ $proyecto->codigo }}" data-bs-toggle="modal" data-bs-target="#modal-certificar"><svg
                        xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-certificate text-danger"
                        width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <circle cx="15" cy="15" r="3"></circle>
                        <path d="M13 17.5v4.5l2 -1.5l2 1.5v-4.5"></path>
                        <path d="M10 19h-5a2 2 0 0 1 -2 -2v-10c0 -1.1 .9 -2 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -1 1.73">
                        </path>
                        <line x1="6" y1="9" x2="18" y2="9"></line>
                        <line x1="6" y1="12" x2="9" y2="12"></line>
                        <line x1="6" y1="15" x2="8" y2="15"></line>
                    </svg> Certificar</button>



                {{-- <button class="btn border-success text-success" type="button" id="guardar_version"
                    data-id="{{ $proyecto->codigo }}" data-bs-toggle="modal" data-bs-target="#modal-edit-row"><svg
                        xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-git-branch text-success"
                        width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <circle cx="7" cy="18" r="2"></circle>
                        <circle cx="7" cy="6" r="2"></circle>
                        <circle cx="17" cy="6" r="2"></circle>
                        <line x1="7" y1="8" x2="7" y2="16"></line>
                        <path d="M9 18h6a2 2 0 0 0 2 -2v-5"></path>
                        <polyline points="14 14 17 11 20 14"></polyline>
                    </svg> Guardar versión </button> --}}



                <button class="btn btn-lime" type="submit" name="guarda_actual" id="nuevo_contenido"><svg
                        xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-device-floppy"
                        width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2"></path>
                        <circle cx="12" cy="14" r="2"></circle>
                        <polyline points="14 4 14 8 8 8 8 4"></polyline>
                    </svg> Guardar </button>


            </div>
        </div>
    </div>



    <div class="col-12 mt-0 bg-white certification-table" style="padding:0px 0;max-width: 100%;overflow: auto;">
        <table class="table table-sm border  table-hover " id="table-cer">
            <thead class="bg-azure-lt">
                <th colspan="6" class="fixed-col1 bg-white border-0"></th>
                <th colspan="{{ $num_meses }}" class="text-center border bg-light">% ACTIVIDAD / MES</th>
                <th rowspan="2" class="text-center border bg-white">T</th>
                <th @if (isset($arr_meses_actividad['total_year'])) colspan="{{ $num_meses + 1 }}" @else
                colspan="{{ $num_meses }}" @endif
                    class="text-center border bg-green-lt">VENTAS</th>
                <th class="bg-light" width="2"></th>
                <th @if (isset($arr_meses_actividad['total_year'])) colspan="{{ $num_meses + 1 }}" @else
                colspan="{{ $num_meses }}" @endif
                    class="text-center border bg-pink-lt">GASTOS</th>
            </thead>
            <thead>
                <th class="fixed-col1 text-center border">NUM</th>
                <th class="fixed-col2 text-center border">DESCRIPCIÓN</th>
                <th class="fixed-col3 text-center border">Inicio GASTOS</th>
                <th class="fixed-col4 text-center border">GASTOS</th>
                <th class="fixed-col5 text-center border">Inicio VENTAS</th>
                <th class="fixed-col6 text-center border">VENTAS</th>
                @for ($i = 1; $i <= $num_meses; $i++)
                    <th width="20" class="text-center bg-light border text-black-50">
                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $arr_meses_actividad[$i] }}">
                            {{ $i }}</div>
                    </th>
                @endfor
                <td> </td>
                @for ($i = 1; $i <= $num_meses; $i++)
                    <th width="120" class="text-center bg-white text-black-50 border ">
                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $arr_meses_actividad[$i] }}"
                            style="width: 100%;min-width:45px;">{{ $i }}</div>
                    </th>
                    @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                        <th width="120" class="text-center bg-white text-black-50 border ">
                            <div data-bs-toggle="tooltip" data-bs-placement="top"
                                title="{{ $arr_meses_actividad['total_year'] }}" style="width: 100%;min-width:45px;">
                                {{ $arr_meses_actividad['total_year'] }}</div>
                        </th>
                    @endif
                @endfor

                <td class="bg-light" width="2">
                </td>
                @for ($i = 1; $i <= $num_meses; $i++)
                    <th width="20" class="text-center bg-white text-black-50 border ">
                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $arr_meses_actividad[$i] }}"
                            style="width: 100%;min-width:45px;">{{ $i }}</div>
                    </th>
                    @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                        <th width="120" class="text-center bg-white text-black-50 border ">
                            <div data-bs-toggle="tooltip" data-bs-placement="top"
                                title="{{ $arr_meses_actividad['total_year'] }}" style="width: 100%;min-width:45px;">
                                {{ $arr_meses_actividad['total_year'] }}</div>
                        </th>
                    @endif
                @endfor

            </thead>
            <tbody>
                {!! Form::hidden('num_meses', $num_meses) !!}
                @foreach ($proyecto->balance as $balance)
                    {!! Form::hidden('proyecto_contenido_ids[]', $balance->id) !!}
                    {!! Form::hidden('proyecto_ids_balance_content[' . $balance->id . ']', $balance->project_contenido_id) !!}
                    {!! Form::hidden('snapshot', $balance->snapshot) !!}
                    <tr class="p-0 bg-white">
                        <td class="fixed-col1 text-starts small fixcol"> {{ $balance->num_capitulo }}</td>
                        <td class="fixed-col2 text-starts small fixcol" style="height: 28px;width:100%;min-width:245px;">
                            {{ $balance->txt_capitulo }}</td>
                        <td class="fixed-col3 text-end bg-light border p-0 fixcol"
                            style="height: 28px;width:100%;min-width:95px;">
                            <input type="text" name="imp_ini_tot_gastos_{{ $balance->id }}"
                                id="imp_ini_tot_gastos_{{ $balance->project_contenido_id }}"
                                value="{{ number_format($balance->imp_ini_gastos, 0, ',', '.') }}"
                                class="pe-1 m-0 border-0 small text-end input_ini_val_gastos"
                                style="height: 28px;width:100%;min-width:95px;">
                        </td>
                        <td class="fixed-col4 text-end bg-light border p-0 fixcol" width="220"><input type="text"
                                name="imp_tot_gastos_{{ $balance->id }}"
                                id="imp_tot_gastos_{{ $balance->project_contenido_id }}"
                                value="{{ number_format($balance->imp_gastos, 0, ',', '.') }}"
                                class="pe-1 m-0 border-0 small text-end input_val_gastos"
                                style="height: 28px;width:100%;min-width:95px;"></td>

                        <td class="fixed-col5 text-end bg-light border p-0 fixcol""
                            style="height: 28px;width:100%;min-width:95px;">
                            <input type="text" name="imp_ini_tot_ventas_{{ $balance->id }}"
                                id="imp_ini_tot_ventas_{{ $balance->project_contenido_id }}"
                                value="{{ number_format($balance->imp_ini_ventas, 0, ',', '.') }}"
                                class="pe-1 m-0 border-0 small text-end input_ini_val_ventas"
                                style="height: 28px;width:100%;min-width:95px;">
                        </td>
                        <td class="fixed-col6 text-end bg-light border p-0 fixcol" width="220"><input type="text"
                                name="imp_tot_ventas_{{ $balance->id }}"
                                id="imp_tot_ventas_{{ $balance->project_contenido_id }}"
                                value="{{ number_format($balance->imp_ventas, 0, ',', '.') }}"
                                class="pe-1 m-0 border-0 small text-end input_val_ventas"
                                style="height: 28px;width:100%;min-width:95px;"></td>

                        @for ($i = 1; $i <= $num_meses; $i++)
                            <td width="120"
                                class="text-end bg-light border p-0 imp_actividad_{{ $balance->id }} fixcol"
                                id="imp_actividad_{{ $i }}_{{ $balance->project_contenido_id }}">
                                @if ($arr_meses_cert->contains($i))
                                    <input type="text" step="0.01"
                                        value="{{ $balance->data_actividad()['in_' . $i] ?? '' }}"
                                        data-col="{{ $i }}" data-id="{{ $balance->project_contenido_id }}"
                                        name="in_{{ $i }}_{{ $balance->id }}"
                                        id="in_{{ $i }}_{{ $balance->id }}" value="{{ $balance->por_01 }}"
                                        class="pe-1 m-0 border-0 small text-end  bg-dark-lt  input_actividad input_actividad_{{ $balance->project_contenido_id }}"
                                        readonly style="height: 28px;width: 100%;min-width:35px;">
                                @else
                                    <input type="text" step="0.01"
                                        value="{{ $balance->data_actividad()['in_' . $i] ?? '' }}"
                                        data-col="{{ $i }}" data-id="{{ $balance->project_contenido_id }}"
                                        name="in_{{ $i }}_{{ $balance->id }}"
                                        id="in_{{ $i }}_{{ $balance->id }}" value="{{ $balance->por_01 }}"
                                        class="pe-1 m-0 border-0 small text-end  bg-light input_actividad input_actividad_{{ $balance->project_contenido_id }}"
                                        style="height: 28px;width: 100%;min-width:35px;">
                                @endif
                            </td>
                        @endfor




                        <td width="150" style="width: 100%;min-width:45px;" class="text-end border small fixcol"
                            id="total_actividad_{{ $balance->project_contenido_id }}"></td>

                        @for ($i = 1; $i <= $num_meses; $i++)
                            <td width="50" class="text-end border col_ventas col_ventas_{{ $i }}"
                                data-id="{{ $balance->project_contenido_id }}"
                                id="place_ventas_{{ $i }}_{{ $balance->project_contenido_id }}"></td>

                            @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                                <td width="50" class="text-end border col_ventas_total"
                                    data-id="{{ $balance->project_contenido_id }}"
                                    id="place_ventas_total_{{ $balance->project_contenido_id }}"></td>
                            @endif
                        @endfor

                        <td class="bg-light" width="2"></td>

                        @for ($i = 1; $i <= $num_meses; $i++)
                            <td width="50" class="text-end border col_gastos col_gastos_{{ $i }}"
                                data-id="{{ $balance->project_contenido_id }}"
                                id="place_gastos_{{ $i }}_{{ $balance->project_contenido_id }}"></td>
                            @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                                <td width="50" class="text-end border col_gastos_total"
                                    data-id="{{ $balance->project_contenido_id }}"
                                    id="place_gastos_total_{{ $balance->project_contenido_id }}"></td>
                            @endif
                        @endfor


                    </tr>
                @endforeach

                {{-- <tr class=" border-0 border-5 border-dark  border-top "> --}}
                <tr class="bg-azure-lt " style="height:15px;">
                    <td colspan="{{ $num_meses * 3 + 10 }}"></td>
                </tr>
                <tr>
                    <td colspan="2" class="fixed-col1 text-end bg-azure-lt small font-weight-bold border "> TOTAL
                        PLANIFICADO
                    </td>
                    <td id="total_ini_gastos_box" class="fixed-col3 text-end border small"></td>
                    <td id="total_gastos_box" class="fixed-col4 text-end border small"></td>
                    <td id="total_ini_ventas_box" class="fixed-col5 text-end border small"></td>
                    <td id="total_ventas_box" class="fixed-col6 text-end border small"></td>
                    <td colspan="{{ $num_meses + 1 }}"></td>

<!-------------------------------------------------------------------VENTAS--------------------------------------------------------------->

<!---------------------------SECCION EN DONDE ESTA LA SUMATORIA QUE NECESITO PARA EL RESTO DE OPERACIONES VENTAS------------------------------->
                    @for ($i = 1; $i <= $num_meses; $i++)
                        <td width="50" class="text-end  border small bg-green-lt"
                            id="total_ventas_{{ $i }}"></td>
<!---------------------------SECCION EN DONDE ESTA LA SUMATORIA QUE NECESITO PARA EL RESTO DE OPERACIONES VENTAS------------------------------->

<!------------------------------------------------ACA VA LA SUMATORIA TOTAL DE TOTALES VENTAS-------------------------------------------------->
                        @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                            <td width="50" class="text-end  border total_ventas_total small bg-green-lt"
                                id="total_ventas_total"></td>
                        @endif
                    @endfor
<!------------------------------------------------ACA VA LA SUMATORIA TOTAL DE TOTALES VENTAS-------------------------------------------------->




<!-------------------------------------------------------------------GASTOS--------------------------------------------------------------->


<!----------------------INICIO SECCION EN DONDE ESTA LA SUMATORIA QUE NECESITO PARA EL RESTO DE OPERACIONES GASTOS------------------------------->
                    <td class="bg-light" width="2"></td>
                    @for ($i = 1; $i <= $num_meses; $i++)
                        <td width="50" class="text-end border total_gastos_{{ $i }} small bg-red-lt"
                            id="total_gastos_{{ $i }}"></td>
<!-------------------------FIN SECCION EN DONDE ESTA LA SUMATORIA QUE NECESITO PARA EL RESTO DE OPERACIONES GASTOS------------------------------->

<!--------------------------------------------INICIO ACA VA LA SUMATORIA TOTAL DE TOTALES GASTOS-------------------------------------------------->
                        @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                            <td width="50" class="text-end border total_gastos_total small bg-red-lt"
                                id="total_gastos_total"></td>
                        @endif
                    @endfor
                </tr>
<!---------------------------------------------FIN ACA VA LA SUMATORIA TOTAL DE TOTALES GASTOS-------------------------------------------------->

                <tr id="row_historico">
                    <td colspan="2" class="text-end small font-weight-bold border  ">
                        {{-- {!! Form::select('versiones', $lista_versiones, null, [
                            'class' => 'form-select form-select-sm',
                            'id' => 'select_versions',
                        ]) !!} --}}
                    </td>
                    <td id="total_ini_gastos_box_version" class="text-end border small cell_hist"></td>
                    <td id="total_gastos_box_version" class="text-end border small cell_hist"></td>
                    <td id="total_ini_ventas_box_version" class="text-end border small cell_hist"></td>
                    <td id="total_ventas_box_version" class="text-end border small cell_hist"></td>
                    <td colspan="{{ $num_meses + 1 }}" class=" cell_hist"></td>
                    {{-- @for ($i = 1; $i <= $num_meses; $i++)
                    <td width="50" class="text-end  border porcent_hist_{{$i}} small  " id="porcent_hist_{{$i}}"> </td>
                    @endfor --}}
                    @for ($i = 1; $i <= $num_meses; $i++)
                        <td width="50"
                            class="text-end  border small bg-gr een-lt cell_hist"
                            id="total_ventas_hist_{{ $i }}"> </td>
                        @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                            <td></td>
                        @endif
                    @endfor
                    <td class="bg-light" width="2"></td>
                    @for ($i = 1; $i <= $num_meses; $i++)
                        <td width="50"
                            class="text-end border total_gastos_{{ $i }} small bg-re d-lt cell_hist"
                            id="total_gastos_hist_{{ $i }}"></td>
                        @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                            <td></td>
                        @endif
                    @endfor
                </tr>



                <tr>
                    <td colspan="{{ $num_meses + 7 }}"
                        class="text-end bg-light small font-weight-bold h6 border align-middle">MES</td>

                    @for ($i = 1; $i <= $num_meses; $i++)
                        <th width="20" class="text-center bg-light border text-black-50">
                            <div data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $arr_meses_actividad[$i] }}"
                                class="small">{{ $arr_meses_actividad_small[$i] }}</div>
                        </th>
                        @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                            <td></td>
                        @endif
                    @endfor
                    <td class="bg-light" width="2"></td>
                    @for ($i = 1; $i <= $num_meses; $i++)
                        <th width="20" class="text-center bg-light border text-black-50">
                            <div data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $arr_meses_actividad[$i] }}"
                                class="small">{{ $arr_meses_actividad_small[$i] }}</div>
                        </th>
                        @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                            <td></td>
                        @endif
                    @endfor
                </tr>

                <tr>
                    <td colspan="3" class="border-0"></td>
                    <td colspan="3" rowspan="3" class="text-center border align-middle font-weight-bold h4">
                        PLANIFICADO
                    </td>










































<!----------------SECCION DONDE SE DEBEN APLICAR LAS FORMULAS------------------------------------------------------------------>


                    <td colspan="{{ $num_meses + 1 }}" class="text-end small font-weight-bold h6 ">% Total Previsto</td>
                    @for ($i = 1; $i <= $num_meses; $i++)
                        <td width="50" class="text-end  border small cell_hist" id="total_previsto_ventas_{{$i}}"></td>
                        @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                            <td width="50" class="text-end  border small" id="">00</td>
                        @endif
                    @endfor


                    <td class="bg-light" width="2"></td>
                    @for ($i = 1; $i <= $num_meses; $i++)
                        <td width="50" class="text-end  border small " id="total_previsto_gastos_{{$i}}">00</td>
                        @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                            <td width="50" class="text-end  border small " id="t">00</td>
                        @endif
                    @endfor
                </tr>


                <tr>
                    <td colspan="3" class="border-0"></td>
                    <td colspan="{{ $num_meses + 1 }}" class="text-end small font-weight-bold h6">IMPORTE MES PLANIFICADO
                    </td>
                    @for ($i = 1; $i <= $num_meses; $i++)
                        <td width="50" class="text-end  border small t" id="total_ventas_col_{{ $i }}"></td>
                        @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                            <td width="50" class="text-end  border small " id="test">00</td>
                        @endif
                    @endfor

                    <td class="bg-light" width="2"></td>
                    @for ($i = 1; $i <= $num_meses; $i++)
                        <td width="50" class="text-end  border small " id="total_gastos_col_{{ $i }}"></td>
                        @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                            <td width="50" class="text-end  border small " id="t">00</td>
                        @endif
                    @endfor
                </tr>
                <tr>
                    <td colspan="3" class="border-0"></td>
                    <td colspan="{{ $num_meses + 1 }}" class="text-end small font-weight-bold h6">IMPORTE ORIGEN
                        PLANIFICA
                    </td>
                   
                    @for ($i = 1; $i <= $num_meses; $i++)
                        <td width="50" class="text-end  border small " id="importe_mes_planificado_ventas_{{$i}}"></td>
                        @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                            <td width="50" class="text-end  border small " id="">00</td>
                        @endif
                    @endfor


                    <td class="bg-light" width="2"></td>
                    @for ($i = 1; $i <= $num_meses; $i++)
                        <td width="50" class="text-end  border small " id="importe_mes_planificado_gastos_{{$i}}">00</td>
                        @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                            <td width="50" class="text-end  border small " id="t">00</td>
                        @endif
                    @endfor
                </tr>

                <tr>
                    <td colspan="3" class="border-0"></td>
                    <td rowspan="4" colspan="3"
                        class="text-center border align-middle font-weight-bold h4 bg-white">
                        REAL
                    </td>
                    <td colspan="{{ $num_meses + 1 }}" class="text-end small border font-weight-bold h6">CERTIFICACIÓN
                        MES
                    </td>

                    @for ($i = 1; $i <= $num_meses; $i++)
                    
                        <td width="50" class="text-end  border small " id="">{{$total_cert}}</td>
                        @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                            <td width="50" class="text-end  border small " id="t">00</td>
                        @endif
                    @endfor
                    <td class="bg-light" width="2"></td>
                    @for ($i = 1; $i <= $num_meses; $i++)
                        <td width="50" class="text-end  border small " id="">{{$total_gastos_cert}}</td>
                        @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                            <td width="50" class="text-end  border small " id="">00</td>
                        @endif
                    @endfor
                </tr>

                <tr>
                    <td colspan="3" class="border-0"></td>
                    <td colspan="{{ $num_meses + 1 }}" class="text-end small font-weight-bold h6">IMPORTE ORIGEN REAL
                    </td>
                    @for ($i = 1; $i <= $num_meses; $i++)
                        <td width="50" class="text-end  border small " id="importe_origen_real_ventas_{{$i}}">00</td>
                        @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                            <td width="50" class="text-end  border small " id="t">00</td>
                        @endif
                    @endfor
                    <td class="bg-light" width="2"></td>

                    @for ($i = 1; $i <= $num_meses; $i++)
                        <td width="50" class="text-end  border small " id="importe_origen_real_gastos_{{$i}}">00</td>
                        @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                            <td width="50" class="text-end  border small " id="t">00</td>
                        @endif
                    @endfor
                </tr>

                <tr>
                    <td colspan="3" class="border-0"></td>
                    <td colspan="{{ $num_meses + 1 }}" class="text-end small font-weight-bold h6">% DESV MES</td>
                    @for ($i = 1; $i <= $num_meses; $i++)
                        <td width="50" class="text-end  border small " id="resultado_ventas_desv_mes_{{$i}}">00</td>
                        @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                            <td width="50" class="text-end  border small " id="t">00</td>
                        @endif
                    @endfor
                    <td class="bg-light" width="2"></td>

                    @for ($i = 1; $i <= $num_meses; $i++)
                        <td width="50" class="text-end  border small " id="resultado_gastos_desv_mes_{{$i}}">00</td>
                        @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                            <td width="50" class="text-end  border small " id="t">00</td>
                        @endif
                    @endfor
                </tr>

                <tr>
                    <td colspan="3" class="border-0"></td>
                    <td colspan="{{ $num_meses + 1 }}" class="text-end small font-weight-bold h6">% DESV TOTAL</td>
                    @for ($i = 1; $i <= $num_meses; $i++)
                        <td width="50" class="text-end  border small " id="resultado_ventas_desv_total_{{$i}}">00</td>
                        @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                            <td width="50" class="text-end  border small " id="t">00</td>
                        @endif
                    @endfor

                    <td class="bg-light" width="2"></td>
                    @for ($i = 1; $i <= $num_meses; $i++)
                        <td width="50" class="text-end  border small " id="resultado_gastos_desv_total_{{$i}}">00</td>
                        @if (isset($arr_meses_actividad['total_year']) && str_contains($arr_meses_actividad[$i], 'Dec'))
                            <td width="50" class="text-end  border small " id="t">00</td>
                        @endif
                    @endfor
                </tr>


            </tbody>
        </table>
    </div>
    {{-- {!! Form::close() !!} --}}

<!---------------------------------------FINALIZACIÓN SECCION DONDE SE VAN A APLICAR LAS FORMULAS--------------------------------------------->












































    <pre>
{{-- {{dd($proyecto->versiones)}} --}}

</pre>

    <div class="modal modal-blur fade" id="modal-edit-row" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
            <div class="modal-content" id="response_content">

                {{-- {{ Form::open(['route' => 'projects.save_version']) }} --}}
                {!! Form::hidden('codigo', $proyecto->codigo) !!}
                <div class="p-4">
                    <h3 class="mb-0 text-success">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="icon icon-tabler icon-tabler-git-branch text-success" width="24" height="24"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <circle cx="7" cy="18" r="2"></circle>
                            <circle cx="7" cy="6" r="2"></circle>
                            <circle cx="17" cy="6" r="2"></circle>
                            <line x1="7" y1="8" x2="7" y2="16"></line>
                            <path d="M9 18h6a2 2 0 0 0 2 -2v-5"></path>
                            <polyline points="14 14 17 11 20 14"></polyline>
                        </svg>
                        Guardar versión
                    </h3>
                    <br>
                    <p class="small lead text-muted pt-0">Guardar todos los datos y generar una copia para comparar</p>
                    <label for="nombre_version" class="small">Nombre de la versión</label>
                    <input type="text" class="form-control" name="nombre_version"
                        value="Versión del {{ \Carbon\Carbon::now()->format('dMY \a \l\a\s H:i') }} ">
                    <div class="row content-justify-between">
                        <div class="col pt-3">
                            <button type="button" class="btn bg-light  " data-bs-dismiss="modal">Cancelar</button>
                        </div>
                        <div class="col pt-3 text-end">
                            <button type="submit" name="guarda_version" class="btn btn-success">Confirmar</button>
                        </div>
                    </div>
                </div>
                {{-- </form> --}}
            </div>
        </div>
    </div>


    <div class="modal modal-blur fade" id="modal-certificar" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
            <div class="modal-content">

                {{-- {{ Form::open(['route' => 'projects.save_version']) }} --}}
                {!! Form::hidden('codigo', $proyecto->codigo) !!}
                <div class="p-4">
                    <h3 class="mb-0 text-danger">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="icon icon-tabler icon-tabler-certificate text-danger" width="24" height="24"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <circle cx="15" cy="15" r="3"></circle>
                            <path d="M13 17.5v4.5l2 -1.5l2 1.5v-4.5"></path>
                            <path
                                d="M10 19h-5a2 2 0 0 1 -2 -2v-10c0 -1.1 .9 -2 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -1 1.73">
                            </path>
                            <line x1="6" y1="9" x2="18" y2="9"></line>
                            <line x1="6" y1="12" x2="9" y2="12"></line>
                            <line x1="6" y1="15" x2="8" y2="15"></line>
                        </svg> <span class=" ">Certificar</span>
                    </h3>
                    <br>
                    <label for="nombre_version" class="small">Selecciona un mes</label>
                    <select name="mes_sel" id="mes_sel_certifica" class="form-select">
                        @for ($i = 1; $i <= $num_meses; $i++)
                            <option value="{{ $i }}">{{ $i . ' - ' . $arr_meses_actividad[$i] }}</option>
                        @endfor
                    </select>

                    <div class="row py-3" id="response_content_certf">

                    </div>


                    <div class="row content-justify-between">
                        <div class="col pt-3">
                            <button type="button" class="btn bg-light   " data-bs-dismiss="modal">Cancelar</button>
                        </div>
                        <div class="col pt-3 text-end">
                            <button type="submit" name="certificar" class="btn btn-pink text-white">Confirmar</button>
                        </div>
                    </div>
                </div>
                {{-- </form> --}}
            </div>
        </div>
    </div>
    </form>
@endsection

@push('css_scripts')
@endpush






<!--------------------------------------------------------------------INICIO JAVASCRIPT----------------------------------------------------------->
@push('js_scripts')
    <script src="{{ asset('assets/js/freeze-table.js') }}" defer></script>
    <script>


        $('#certificar_contenido').on('click', function() {
            let mes_sel = $('select[name=mes_sel] option').filter(':selected').val()

            getCertificationData(mes_sel);


        });

        $('#mes_sel_certifica').on('change', function() {
            let mes_sel = $(this).val();

            getCertificationData(mes_sel);
        });

        let total_cert = 0;
        function getCertificationData(mes_sel) {
            $.ajax({
                type: "POST",
                url: '{{ route('projects.get_certification_data') }}',
                data: {
                    'selected_month': mes_sel,
                    'project_code': '{{ $proyecto->codigo }}',
                    'project_snapshot': '{{ $balance->snapshot }}',
                    "_token": "{{ csrf_token() }}",
                },
                success: function(balance_months) {
                    let total_gastos_cert = new Intl.NumberFormat(
                        'de-DE').format(Math.round(balance_months[mes_sel]["sales"]));
                    let total_ventas_cert = new Intl.NumberFormat(
                        'de-DE').format(Math.round(balance_months[mes_sel]["expenses"]));
                  

                    if (typeof balance_months[mes_sel]["total"] !== 'undefined') {

                        total_cert = new Intl.NumberFormat(
                            'de-DE').format(Math.round(balance_months[mes_sel]["total"]));
                    }

                    $('#response_content_certf').html(
                        '<div class="col-6"><label for="">Importe Ventas</label> <input type="text" readonly class="form-control" name="total_ventas_cert" value="' +
                        total_ventas_cert +
                        '"> </div><div class="col-6"><label for="">Importe Gastos</label> <input type="text" readonly class="form-control" name="total_gastos_cert" value="' +
                        total_gastos_cert +
                        '"> </div><div class="col-6 mt-2"><label for="">Total</label> <input type="text"  class="form-control" name="total_cert" value="' +
                        total_cert + '"> </div>'
                    );
                }
              
            });
            
        };

      
        document.addEventListener('DOMContentLoaded', function() {
            //console.log("init");


            let token = document.querySelector('input[name="_token"]').value;
            let url = '{{ route('projects.datos_version') }}';
            fetch(url, {
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json, text-plain, */*",
                        "X-Requested-With": "XMLHttpRequest",
                        "X-CSRF-TOKEN": token
                    },
                    method: 'post',
                    credentials: "same-origin",
                    body: JSON.stringify({
                        /* ver_selected: ver_selected, */
                        codigo: '{{ $proyecto->codigo }}',
                    })
                })
                .then((data) => data.json())
                .then((data) => {
                   
                    if (data == '0') {

                        let row_hist = document.getElementById('row_historico');

                        const tds_hist = row_hist.getElementsByClassName(
                            'cell_hist');

                        for (let i = 0; i < tds_hist.length; i++) {
                            tds_hist[i].textContent = '';
                        }


                    } else {

                        document.getElementById('total_gastos_box_version')
                            .textContent =
                            data
                            .tot_imp_gastos;
                        document.getElementById('total_ventas_box_version')
                            .textContent =
                            data
                            .tot_imp_ventas;

                        for (let index = 1; index <= data.num_campos; index++) {
                            document.getElementById('total_ventas_hist_' + index)
                                .textContent =
                                data.total_ventas[index];
                            document.getElementById('total_gastos_hist_' + index)
                                .textContent =
                                data.total_gastos[index];

                        }
                    }
                })
                .catch(function(error) {
                    //console.log(error);
                    
                });

//--------------------------------------INICIO SECCION EN DONDE SE TRABAJA EL PRIMER CUADRO DE GASTOS Y VENTAS----------------------------------
            document.querySelectorAll('.input_val_gastos').forEach(function(itemInp) {

                itemInp.addEventListener('change', function(e) {



                    ///suma de columnas
                    total_gastos = 0;
                    document.querySelectorAll('.input_val_gastos').forEach(
                        function(val) {
                            value = val.value.toLocaleString('de-DE');
                            value = value.replace(".", "");
                            if (value == "") {
                                value = 0;
                            }
                            total_gastos += parseFloat(value);

                        });
                    document.getElementById('total_gastos_box').textContent = new Intl
                        .NumberFormat(
                            'de-DE').format(Math.round(total_gastos));
                });

            });


            document.querySelectorAll('.input_val_ventas').forEach(function(itemInp) {

                itemInp.addEventListener('change', function(e) {
                    total_ventas = 0;
                    document.querySelectorAll('.input_val_ventas').forEach(
                        function(val) {
                            value = val.value.toLocaleString('de-DE');
                            value = value.replace(".", "");
                            if (value == "") {
                                value = 0;
                            }
                            total_ventas += parseFloat(value);
                        });

                    document.getElementById('total_ventas_box').textContent = new Intl
                        .NumberFormat(
                            'de-DE').format(Math.round(total_ventas));
                });
            });

            document.querySelectorAll('.input_ini_val_gastos').forEach(function(itemInp) {

                itemInp.addEventListener('change', function(e) {
                    total_ini_gastos = 0
                    document.querySelectorAll('.input_ini_val_gastos')
                        .forEach(function(val) {
                            value = val.value.toLocaleString('de-DE');
                            value = value.replace(".", "");
                            if (value == "") {
                                value = 0;
                            }
                            total_ini_gastos += parseFloat(value);
                        });

                    document.getElementById('total_ini_gastos_box').textContent = new Intl
                        .NumberFormat(
                            'de-DE').format(Math.round(total_ini_gastos));
                });
            });

            document.querySelectorAll('.input_ini_val_ventas').forEach(function(itemInp) {

                itemInp.addEventListener('change', function(e) {
                    total_ini_ventas = 0;
                    document.querySelectorAll('.input_ini_val_ventas')
                        .forEach(function(val) {
                            value = val.value.toLocaleString('de-DE');
                            value = value.replace(".", "");
                            if (value == "") {
                                value = 0;
                            }
                            total_ini_ventas += parseFloat(value);

                        });

                    document.getElementById('total_ini_ventas_box').textContent = new Intl
                        .NumberFormat(
                            'de-DE').format(Math.round(total_ini_ventas));
                });
            });
//-------------------------------------FINALIZACION SECCION PRIMER CUADRO DE VENTAS Y GASTOS---------------------------------------------------



            const inpts_act = document.querySelectorAll('.input_actividad').forEach(function(itemInp) {

                calcula_rows(itemInp.dataset.col, itemInp.dataset.id, itemInp.value);

                itemInp.addEventListener('change', function(e) {
                    calcula_rows(this.dataset.col, this.dataset.id, this.value);
                });
            });


//--------------------------------ESTE ES EL LLAMADO AL TOTAL QUE SE ENCUENTRA EN LA TABLA DE VENTAS Y GASTOS------------------------------------
            document.querySelectorAll('.col_ventas_total').forEach(function(ventas_t) {
                calculate_total_year(ventas_t.dataset.id, "venta");
            });
            

            document.querySelectorAll('.col_gastos_total').forEach(function(gastos_t) {
                calculate_total_year(gastos_t.dataset.id, "gastos");
            });



//--------------------------------FIN ESTE ES EL LLAMADO AL TOTAL QUE SE ENCUENTRA EN LA TABLA DE VENTAS Y GASTOS---------------------------------


//-------------ACA SE REALIZA TODO EL PROCESO DE SUMA Y GASTOS TOTALES DEL AÑO EN EL CUADRO DE VENTA Y EN EL CUADRO DE GASTOS -------------------
            function calculate_total_year(id, tipo) {
                if (tipo == "venta") {
                    sum_ventas = [].slice.call(document.querySelectorAll('.col_ventas[data-id="' + id +
                            '"]'))
                        .reduce(
                            (
                                acum, ventas) => {
                                let val = ventas.textContent;
                                val = val.replace(".", "");
                                if (val == "") {
                                    val = 0;
                                }
                                val = Number.parseFloat(val);
                                return acum + val;
                            }, 0);
                    if (sum_ventas > 0) {
                        document.getElementById('place_ventas_total_' + id).classList.add(
                            'bg-green-lt');
                        document.getElementById('place_ventas_total_' + id).innerHTML = new Intl
                            .NumberFormat(
                                'de-DE').format(Math.round(sum_ventas));
                    }
                }
                if (tipo == "gastos") {
                    sum_gastos = [].slice.call(document.querySelectorAll('.col_gastos[data-id="' + id +
                            '"]'))
                        .reduce(
                            (
                                acum, ventas) => {
                                let val = ventas.textContent;
                                val = val.replace(".", "");
                                if (val == "") {
                                    val = 0;
                                }
                                val = Number.parseFloat(val);
                                return acum + val;
                            }, 0);
                    if (sum_gastos > 0) {
                        document.getElementById('place_gastos_total_' + id).classList.add(
                            'bg-red-lt');
                        document.getElementById('place_gastos_total_' + id).innerHTML = new Intl
                            .NumberFormat(
                                'de-DE').format(Math.round(sum_gastos));
                    };
                 };
            };
//-------------FIN REALIZA TODO EL PROCESO DE SUMA Y GASTOS TOTALES DEL AÑO EN EL CUADRO DE VENTA Y EN EL CUADRO DE GASTOS -------------------
            


     
           function calcula_rows(sel, id, val) {

                let col_sel = sel;
                let col_id = id;
                let col_val = val;

                document.getElementById('imp_actividad_' + col_sel + '_' + col_id).classList.remove(
                    'bg-danger');
                document.getElementById('imp_actividad_' + col_sel + '_' + col_id).classList.add(
                    'bg-light');

                if (isNaN(col_val)) {
                    document.getElementById('imp_actividad_' + col_sel + '_' + col_id).classList.remove(
                        'bg-light');
                    document.getElementById('imp_actividad_' + col_sel + '_' + col_id).classList.add(
                        'bg-danger');
                }

                const valor_row = [].slice.call(document.querySelectorAll('.input_actividad_' + col_id))
                    .reduce(
                        (
                            acum, itemInp) => {
                            if (itemInp.readOnly == true) {
                                return acum;
                            }
                            let valor_s = itemInp.value.replace(/,/g, '.');
                            valor_s = Number.parseFloat(valor_s);
                            if (isNaN(valor_s)) {
                                valor_s = 0;
                            }
                            return acum + valor_s;
                        }, 0);

                document.getElementById('total_actividad_' + col_id).textContent =
                    `${valor_row.toFixed(2)}%`;

                valor_row > 100 ? document.getElementById('total_actividad_' + col_id).classList.add(
                        'bg-danger') :
                    document.getElementById('total_actividad_' + col_id).classList.remove('bg-danger');


//----------------------------------INICIO DE FORMULAS EN EL CUADRO DE VENTAS Y GASTOS------------------------------------------                   
                if (col_val !== '') {
                    value = document.getElementById('imp_tot_ventas_' + col_id).value.toLocaleString('de-DE');
                    value = value.replace(".", "");
                    const tot_ventas = (value /100) * col_val;
                        //console.log(tot_ventas);

                    value = document.getElementById('imp_tot_gastos_' + col_id).value.toLocaleString('de-DE');
                    value = value.replace(".", "");
                    const tot_gastos = (value /100) *col_val;
                    //console.log(tot_gastos);

//----------------------------------FIN DE FORMULAS EN EL CUADRO DE VENTAS Y GASTOS------------------------------------------  


//--------------------INICIO ACA SE ACTUALIZAN LOS VALORES CON LOS COLORES QUE CORRESNPONDEN CUANDO SE AGREGA ALGUN VALOR VENTAS VERDE, GASTOS ROJO
                    if (!Number.isNaN(tot_ventas)) {
                        document.getElementById('place_ventas_' + col_sel + '_' + col_id).textContent =
                            new Intl.NumberFormat(
                                'de-DE').format(Math.round(tot_ventas));
                        document.getElementById('place_ventas_' + col_sel + '_' + col_id).classList.add(
                            'bg-green-lt');
                    }

                    if (!Number.isNaN(tot_gastos)) {
                        document.getElementById('place_gastos_' + col_sel + '_' + col_id).textContent =
                            new Intl.NumberFormat(
                                'de-DE').format(Math.round(tot_gastos));
                        document.getElementById('place_gastos_' + col_sel + '_' + col_id).classList.add(
                            'bg-red-lt');
                    }
                }
//------------------------FIN ACTUALIZAN LOS VALORES CON LOS COLORES QUE CORRESNPONDEN CUANDO SE AGREGA ALGUN VALOR VENTAS VERDE, GASTOS ROJO



//-----------------------------------------------INICIO SUMA DE COLUMNAS DE PRIMER CUADRO -------------------------------------------------------
                total_gastos = 0;
                document.querySelectorAll('.input_val_gastos').forEach(function(val) {
                    value = val.value.toLocaleString('de-DE');
                    value = value.replace(".", "");
                    if (value == "") {
                        value = 0;
                    }
                    total_gastos += parseFloat(value);
                });
                total_ventas = 0;
                document.querySelectorAll('.input_val_ventas').forEach(function(val) {
                    value = val.value.toLocaleString('de-DE');
                    value = value.replace(".", "");
                    if (value == "") {
                        value = 0;
                    }
                    total_ventas += parseFloat(value);
                });
                total_ini_gastos = 0
                document.querySelectorAll('.input_ini_val_gastos').forEach(function(val) {
                    value = val.value.toLocaleString('de-DE');
                    value = value.replace(".", "");
                    if (value == "") {
                        value = 0;
                    }
                    total_ini_gastos += parseFloat(value);
                });
                total_ini_ventas = 0;
                document.querySelectorAll('.input_ini_val_ventas').forEach(function(val) {
                    value = val.value.toLocaleString('de-DE');
                    value = value.replace(".", "");
                    if (value == "") {
                        value = 0;
                    }
                    total_ini_ventas += parseFloat(value);

                });
//-----------------------------------------------FIN SUMA DE COLUMNAS DE PRIMER CUADRO-------------------------------------------------------
 


//---------------INICIO ACA SE MODIFICA EL CONTENIDO TEXTUAL DEL ELEMENTO, EN ESTE CASO DEL PRIMER CUADRO--------------------------                
                document.getElementById('total_gastos_box').textContent = new Intl.NumberFormat('de-DE')
                    .format(Math.round(total_gastos));

                document.getElementById('total_ventas_box').textContent = new Intl.NumberFormat('de-DE')
                    .format(Math.round(total_ventas));
                document.getElementById('total_ini_gastos_box').textContent = new Intl.NumberFormat('de-DE')
                    .format(Math.round(total_ini_gastos));
                document.getElementById('total_ini_ventas_box').textContent = new Intl.NumberFormat('de-DE')
                    .format(Math.round(total_ini_ventas));
                        //console.log(total_ini_ventas);

                        
//-------------------FIN  MODIFICA EL CONTENIDO TEXTUAL DEL ELEMENTO, EN ESTE CASO DEL PRIMER CUADRO-----------------------------                
 




//------------------------ACA SE UTILIZA PARA GENERAR LAS OPERACIONES DEL CUADRO DE VENTAS/GASTOS----------------------------------
                        let ventas_total = {};                
                        let gastos_total = {};
                        let total_acumulado_ventas = 0;
                        let total_acumulado_gastos = 0;
                        let importe_origen_real_ventas = 0;
                        let importe_origen_real_gastos = 0;
                        let totalCert = {{$total_cert}};
                        let totalCertGastos = {{$total_gastos_cert}};
                    
                for (let i = 1; i <= {{ $num_meses }}; i++) {
                    let total_ventas_cols = 0;
                
                    
                    document.querySelectorAll('.col_ventas_' + i).forEach(function(val) {
                        value_cell = val.innerHTML.toLocaleString('de-DE');
                        value_cell = value_cell.replace(".", "");
                        value_cell = parseInt(value_cell);
                    
                        if (isNaN(value_cell)) value_cell = 0;
                        total_ventas_cols += value_cell;
    
                    
                    });                    
                        total_acumulado_ventas += total_ventas_cols;

                        ventas_total[i] = total_ventas_cols;

                        importe_origen_real_ventas += parseInt({{$total_cert}});

                        let valorCalculadoVentas = (-(1 - (totalCert / total_ventas_cols)) * 100).toFixed(2);

                        let valorCalculadoVentasTotal = (-(1 - (importe_origen_real_ventas / total_acumulado_ventas ))*100).toFixed(2);
                      
   

//-----------------------------------------------------------INICIO %DESV TOTAL -------------------------------------------------                        
                        document.getElementById('resultado_ventas_desv_total_' + i).textContent = valorCalculadoVentasTotal;
//-----------------------------------------------------------FIN %DESV TOTAL ----------------------------------------------------               

//-----------------------------------------------------------INICIO %DESV MES ---------------------------------------------------                      
                        document.getElementById('resultado_ventas_desv_mes_' + i).textContent = valorCalculadoVentas;
//-----------------------------------------------------------FIN %DESV MES ------------------------------------------------------                       
            
//------------------------------------INICIO SUMATORIA PRINCIPAL DE VENTAS-------------------------------------------------------
                        document.getElementById('total_ventas_' + i).textContent = new Intl.NumberFormat(
                        'de-DE').format(Math.round(total_ventas_cols));
//------------------------------------FIN SUMATORIA PRINCIPAL DE VENTAS----------------------------------------------------------

//-----------------------------Seleccionar la celda correspondiente y agregar el valor de 'total_ventas_cols'--------------------
                        document.getElementById('total_ventas_col_' + i).textContent = new Intl.NumberFormat(
                        'de-DE').format(Math.round(total_ventas_cols));



//----------------------------------------INICIO IMPORTE ORIGEN PLAINIFICA-------------------------------------------------------

                        document.getElementById('importe_mes_planificado_ventas_' + i).textContent = new Intl.NumberFormat(
                        'de-DE').format(Math.round(total_acumulado_ventas));

//----------------------------------------FIN IMPORTE ORIGEN PLAINIFICA----------------------------------------------------------

//----------------------------------------INICIO TOTAL PREVISTO VENTAS-----------------------------------------------------------
                        let total_ventas_previsto = Object.values(ventas_total).reduce((a, b) => a + b);
                        for (let i = 1; i <= {{ $num_meses }}; i++) {
                            let total_previsto_ventas = (ventas_total[i] * 100 / total_ventas_previsto).toFixed(2);

                            document.getElementById('total_previsto_ventas_' + i).textContent = new Intl.NumberFormat(
                                'de-DE',{ minimumFractionDigits: 2 }).format(total_previsto_ventas);
                            }
//----------------------------------------FIN TOTAL PREVISTO VENTAS--------------------------------------------------------------

                 
//--------------------------------------------INICIO IMPORTE ORIGEN REAL VENTAS -------------------------------------------------
                            document.getElementById('importe_origen_real_ventas_' + i).textContent = new Intl.NumberFormat(
                                'de-DE').format(Math.round(importe_origen_real_ventas));
//--------------------------------------------FIN IMPORTE ORIGEN REAL VENTAS ----------------------------------------------------




//-------------------------------------------GASTOS-------------------------------------------------------------------------------------------------

                    total_gastos_cols = 0;
                    document.querySelectorAll('.col_gastos_' + i).forEach(function(val) {
                        value_cell = val.innerHTML.toLocaleString('de-DE');
                        value_cell = value_cell.replace(".", "");
                        value_cell = parseInt(value_cell);
                        if (isNaN(value_cell)) value_cell = 0;
                        total_gastos_cols += value_cell;
                    });
                    document.getElementById('total_gastos_' + i).textContent = new Intl.NumberFormat(
                        'de-DE').format(Math.round(total_gastos_cols));

                    gastos_total[i] = total_gastos_cols;
                    total_acumulado_gastos += total_gastos_cols;
                    importe_origen_real_gastos += parseInt({{ $total_gastos_cert}});
                   

                    let valorCalculadoGastos = (-(1 - (totalCertGastos / total_gastos_cols)) * 100).toFixed(2);
                      
                    let valorCalculadoGastosTotal = (-(1 - (importe_origen_real_gastos / total_acumulado_gastos ))*100).toFixed(2);




//-----------------------------------------------------------INICIO %DESV TOTAL -------------------------------------------------                       
                    document.getElementById('resultado_gastos_desv_total_' + i).textContent = valorCalculadoGastosTotal;
//-----------------------------------------------------------FIN %DESV TOTAL ----------------------------------------------------        

//-----------------------------------------------------------INICIO %DESV MES ---------------------------------------------------                        
                    document.getElementById('resultado_gastos_desv_mes_' + i).textContent = valorCalculadoGastos;
//-----------------------------------------------------------FIN %DESV MES ------------------------------------------------------ 


//----------------------------Seleccionar la celda correspondiente y agregar el valor de 'total_gastos_cols'---------------------

                    document.getElementById('total_gastos_col_' + i).textContent = new Intl.NumberFormat(
                        'de-DE').format(Math.round(total_gastos_cols));

//----------------------------------------INICIO IMPORTE ORIGEN PLAINIFICA GASTOS------------------------------------------------

                    document.getElementById('importe_mes_planificado_gastos_' + i).textContent = new Intl.NumberFormat(
                        'de-DE').format(Math.round(total_acumulado_gastos));

//----------------------------------------FIN IMPORTE ORIGEN PLAINIFICA GATOS----------------------------------------------------


//----------------------------------------TOTAL PREVISTO GASTOS------------------------------------------------------------------
                        let total_gastos_previsto = Object.values(gastos_total).reduce((a, b) => a + b);
                        for (let i = 1; i <= {{ $num_meses }}; i++) {
                            let total_previsto_gastos = (gastos_total[i] * 100 / total_gastos_previsto).toFixed(2);

                            document.getElementById('total_previsto_gastos_' + i).textContent = new Intl.NumberFormat(
                                'de-DE', { minimumFractionDigits: 2 }).format(total_previsto_gastos);

                            }
//----------------------------------------FIN TOTAL PREVISTO GASTOS---------------------------------------------------------------



                 
//--------------------------------------------INICIO IMPORTE ORIGEN REAL VENTAS --------------------------------------------
                            document.getElementById('importe_origen_real_gastos_' + i).textContent = new Intl.NumberFormat(
                                'de-DE').format(Math.round(importe_origen_real_gastos));
//--------------------------------------------FIN IMPORTE ORIGEN REAL VENTAS --------------------------------------------





                };
            };
            
          
//------------------------FIN PARA GENERAR LAS OPERACIONES DEL CUADRO DE VENTAS/GASTOS----------------------------------


//-----------------ACA SE GENERAN LAS OPERACIONES DEL CAMPO DE SUMA DE CADA FILA INCLUYENDO LOS TOTALES FINALES-----------------------
            var exist_total_venta = document.getElementById('total_ventas_total');
            if (exist_total_venta) {
                total_ventas_total = 0;
                document.querySelectorAll('.col_ventas_total').forEach(function(val) {

                    var value_cell = val.innerHTML.toLocaleString('de-DE');
                    value_cell = value_cell.replace(".", "");
                    value_cell = parseInt(value_cell);
                    if(!value_cell) value_cell = 0;
                    total_ventas_total += value_cell;
                 //  console.log(total_ventas_total)
                });

                document.getElementById('total_ventas_total').textContent = new Intl.NumberFormat('de-DE').format(Math.round(total_ventas_total));


                total_gastos_total = 0;
                document.querySelectorAll('.col_gastos_total').forEach(function(val) {
                    value_cell = val.innerHTML.toLocaleString('de-DE');
                    value_cell = value_cell.replace(".", "");
                    value_cell = parseInt(value_cell);
                    if (isNaN(value_cell)) value_cell = 0;
                    total_gastos_total += value_cell;

                });
                document.getElementById('total_gastos_total').textContent = new Intl.NumberFormat(
                    'de-DE').format(Math.round(total_gastos_total));
            }
        });

       
        

      





































        /*
       (function calculos (){

            let miVariable = "Hola mundo";
            miVariableGlobal = miVariable;
            // Aquí va el resto de tu código
			document.getElementById("test").textContent = miVariable;
			
            
        })();
       */
		
       
        

      
             





//-----------------FIN GENERAN LAS OPERACIONES DEL CAMPO DE SUMA DE CADA FILA INCLUYENDO LOS TOTALES FINALES-----------------------
    </script>
@endpush
<!-------------------------------------------------------FINALIZACION JAVASCRIPT---------------------------------------------------------------->





{{-- <table class="table table-sm border"  >
  <tr class="bg-azure-lt">
    <th rowspan="2" class="text-center border pt-3">NUM</th>
    <th rowspan="2" class="text-center border pt-3">DESCRIPCION</th>
    <th rowspan="2" class="text-center border pt-3">GASTOS</th>
    <th rowspan="2" class="text-center border pt-3">VENTAS</th>
    <th colspan="15" class="text-center border bg-danger -lt">% ACTIVIDAD / MES  <br>

    SEGUN FECHAS DEL PROYECTO

    </th>
    <th rowspan="2"  class="text-center border bg-white pt-3 ">T</th>
    <th colspan="15" class="text-center border bg-green-lt">VENTAS </th>
    <th colspan="15" class="text-center border bg-pink-lt">GASTOS</th>
  </tr>

  <tr>
@for ($i = 1; $i < $num_meses; $i++)
<td width="20" class="text-center bg-light border text-black-50">{{$i}}</td>
@endfor
    <td width="20" class="text-center bg-light border text-black-50">01</td>
    <td width="20" class="text-center bg-light border text-black-50">02</td>
    <td width="20" class="text-center bg-light border text-black-50">03</td>
    <td width="20" class="text-center bg-light border text-black-50">04</td>
    <td width="20" class="text-center bg-light border text-black-50">05</td>
    <td width="20" class="text-center bg-light border text-black-50">06</td>
    <td width="20" class="text-center bg-light border text-black-50">07</td>
    <td width="20" class="text-center bg-light border text-black-50">08</td>
    <td width="20" class="text-center bg-light border text-black-50">09</td>
    <td width="20" class="text-center bg-light border text-black-50">10</td>
    <td width="20" class="text-center bg-light border text-black-50">11</td>
    <td width="20" class="text-center bg-light border text-black-50">12</td>
    <td width="20" class="text-center bg-light border text-black-50">13</td>
    <td width="20" class="text-center bg-light border text-black-50">14</td>
    <td width="20" class="text-center bg-light border text-black-50">15</td>

    <td width="120" class="text-center bg-white text-black-50 border">01</td>
    <td width="120" class="text-center bg-white text-black-50 border">02</td>
    <td width="120" class="text-center bg-white text-black-50 border">03</td>
    <td width="120" class="text-center bg-white text-black-50 border">04</td>
    <td width="120" class="text-center bg-white text-black-50 border">05</td>
    <td width="120" class="text-center bg-white text-black-50 border">06</td>
    <td width="120" class="text-center bg-white text-black-50 border">07</td>
    <td width="120" class="text-center bg-white text-black-50 border">08</td>
    <td width="120" class="text-center bg-white text-black-50 border">09</td>
    <td width="120" class="text-center bg-white text-black-50 border">10</td>
    <td width="120" class="text-center bg-white text-black-50 border">11</td>
    <td width="120" class="text-center bg-white text-black-50 border">12</td>
    <td width="120" class="text-center bg-white text-black-50 border">13</td>
    <td width="120" class="text-center bg-white text-black-50 border">14</td>
    <td width="120" class="text-center bg-white text-black-50 border">15</td>

    <td width="20" class="text-center bg-white border">01</td>
    <td width="20" class="text-center bg-white border">02</td>
    <td width="20" class="text-center bg-white border">03</td>
    <td width="20" class="text-center bg-white border">04</td>
    <td width="20" class="text-center bg-white border">05</td>
    <td width="20" class="text-center bg-white border">06</td>
    <td width="20" class="text-center bg-white border">07</td>
    <td width="20" class="text-center bg-white border">08</td>
    <td width="20" class="text-center bg-white border">09</td>
    <td width="20" class="text-center bg-white border">10</td>
    <td width="20" class="text-center bg-white border">11</td>
    <td width="20" class="text-center bg-white border">12</td>
    <td width="20" class="text-center bg-white border">13</td>
    <td width="20" class="text-center bg-white border">14</td>
    <td width="20" class="text-center bg-white border">15</td>

  </tr>
@foreach ($proyecto->balance as $balance)

<tr class="p-0  bg-white" >
    <td class="text-starts small"> {{$balance->num_capitulo}}</td>
    <td class="text-starts small"> {{$balance->txt_capitulo}}</td>
    <td class="text-end bg-light border p-1" width="220"><input type="text" id="imp_tot_gastos_{{$balance->project_contenido_id}}" value="{{$balance->imp_gastos}}" class="p-0 m-0 border-0 small text-end form-control" style="width: 90px;"></td>
    <td class="text-end bg-light border p-1" width="220"><input type="text" id="imp_tot_ventas_{{$balance->project_contenido_id}}" value="{{$balance->imp_ventas}}" class="p-0 m-0 border-0 small text-end form-control" style="width: 90px;"></td>


    <td width="120" class="text-end bg-light border p-1 imp_actividad_{{$balance->id}}"><input type="text" step="0.01"  data-col="01"  data-id="{{$balance->project_contenido_id}}"  id="in_01_{{$balance->id}}" value="{{$balance->por_01}}" class="p-0 m-0 border-0 small text-end  input_actividad input_actividad_{{$balance->project_contenido_id}}"></td>
    <td width="120" class="text-end bg-light border p-1 imp_actividad_{{$balance->id}}"><input type="text" step="0.01"  data-col="02"  data-id="{{$balance->project_contenido_id}}"  id="in_02_{{$balance->id}}" value="{{$balance->por_02}}" class="p-0 m-0 border-0 small text-end  input_actividad input_actividad_{{$balance->project_contenido_id}}"></td>
    <td width="120" class="text-end bg-light border p-1 imp_actividad_{{$balance->id}}"><input type="text" step="0.01"  data-col="03"  data-id="{{$balance->project_contenido_id}}"  id="in_03_{{$balance->id}}" value="{{$balance->por_03}}" class="p-0 m-0 border-0 small text-end  input_actividad input_actividad_{{$balance->project_contenido_id}}"></td>
    <td width="120" class="text-end bg-light border p-1 imp_actividad_{{$balance->id}}"><input type="text" step="0.01"  data-col="04"  data-id="{{$balance->project_contenido_id}}"  id="in_04_{{$balance->id}}" value="{{$balance->por_04}}" class="p-0 m-0 border-0 small text-end  input_actividad input_actividad_{{$balance->project_contenido_id}}"></td>
    <td width="120" class="text-end bg-light border p-1 imp_actividad_{{$balance->id}}"><input type="text" step="0.01"  data-col="05"  data-id="{{$balance->project_contenido_id}}"  id="in_05_{{$balance->id}}" value="{{$balance->por_05}}" class="p-0 m-0 border-0 small text-end  input_actividad input_actividad_{{$balance->project_contenido_id}}"></td>
    <td width="120" class="text-end bg-light border p-1 imp_actividad_{{$balance->id}}"><input type="text" step="0.01"  data-col="06"  data-id="{{$balance->project_contenido_id}}"  id="in_06_{{$balance->id}}" value="{{$balance->por_06}}" class="p-0 m-0 border-0 small text-end  input_actividad input_actividad_{{$balance->project_contenido_id}}"></td>
    <td width="120" class="text-end bg-light border p-1 imp_actividad_{{$balance->id}}"><input type="text" step="0.01"  data-col="07"  data-id="{{$balance->project_contenido_id}}"  id="in_07_{{$balance->id}}" value="{{$balance->por_07}}" class="p-0 m-0 border-0 small text-end  input_actividad input_actividad_{{$balance->project_contenido_id}}"></td>
    <td width="120" class="text-end bg-light border p-1 imp_actividad_{{$balance->id}}"><input type="text" step="0.01"  data-col="08"  data-id="{{$balance->project_contenido_id}}"  id="in_08_{{$balance->id}}" value="{{$balance->por_08}}" class="p-0 m-0 border-0 small text-end  input_actividad input_actividad_{{$balance->project_contenido_id}}"></td>
    <td width="120" class="text-end bg-light border p-1 imp_actividad_{{$balance->id}}"><input type="text" step="0.01"  data-col="09"  data-id="{{$balance->project_contenido_id}}"  id="in_09_{{$balance->id}}" value="{{$balance->por_09}}" class="p-0 m-0 border-0 small text-end  input_actividad input_actividad_{{$balance->project_contenido_id}}"></td>
    <td width="120" class="text-end bg-light border p-1 imp_actividad_{{$balance->id}}"><input type="text" step="0.01"  data-col="10"  data-id="{{$balance->project_contenido_id}}"  id="in_10_{{$balance->id}}" value="{{$balance->por_10}}" class="p-0 m-0 border-0 small text-end  input_actividad input_actividad_{{$balance->project_contenido_id}}"></td>
    <td width="120" class="text-end bg-light border p-1 imp_actividad_{{$balance->id}}"><input type="text" step="0.01"  data-col="11"  data-id="{{$balance->project_contenido_id}}"  id="in_11_{{$balance->id}}" value="{{$balance->por_11}}" class="p-0 m-0 border-0 small text-end  input_actividad input_actividad_{{$balance->project_contenido_id}}" ></td>
    <td width="120" class="text-end bg-light border p-1 imp_actividad_{{$balance->id}}"><input type="text" step="0.01"  data-col="12"  data-id="{{$balance->project_contenido_id}}"  id="in_12_{{$balance->id}}" value="{{$balance->por_12}}" class="p-0 m-0 border-0 small text-end  input_actividad input_actividad_{{$balance->project_contenido_id}}" ></td>
    <td width="120" class="text-end bg-light border p-1 imp_actividad_{{$balance->id}}"><input type="text" step="0.01"  data-col="13"  data-id="{{$balance->project_contenido_id}}"  id="in_13_{{$balance->id}}" value="{{$balance->por_13}}" class="p-0 m-0 border-0 small text-end  input_actividad input_actividad_{{$balance->project_contenido_id}}" ></td>
    <td width="120" class="text-end bg-light border p-1 imp_actividad_{{$balance->id}}"><input type="text" step="0.01"  data-col="14"  data-id="{{$balance->project_contenido_id}}"  id="in_14_{{$balance->id}}" value="{{$balance->por_14}}" class="p-0 m-0 border-0 small text-end  input_actividad input_actividad_{{$balance->project_contenido_id}}" ></td>
    <td width="120" class="text-end bg-light border p-1 imp_actividad_{{$balance->id}}"><input type="text" step="0.01"  data-col="15"  data-id="{{$balance->project_contenido_id}}"  id="in_15_{{$balance->id}}" value="{{$balance->por_15}}" class="p-0 m-0 border-0 small text-end  input_actividad input_actividad_{{$balance->project_contenido_id}}" ></td>


    <td width="150" class="text-end border" id="total_actividad_{{$balance->project_contenido_id}}"> </td>

    <td width="50" class="text-end border" id="place_ventas_01_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_ventas_02_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_ventas_03_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_ventas_04_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_ventas_05_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_ventas_06_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_ventas_07_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_ventas_08_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_ventas_09_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_ventas_10_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_ventas_11_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_ventas_12_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_ventas_13_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_ventas_14_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_ventas_15_{{$balance->project_contenido_id}}"> </td>


    <td width="50" class="text-end border" id="place_gastos_01_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_gastos_02_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_gastos_03_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_gastos_04_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_gastos_05_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_gastos_06_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_gastos_07_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_gastos_08_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_gastos_09_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_gastos_10_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_gastos_11_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_gastos_12_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_gastos_13_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_gastos_14_{{$balance->project_contenido_id}}"> </td>
    <td width="50" class="text-end border" id="place_gastos_15_{{$balance->project_contenido_id}}"> </td>

</tr>

@endforeach
</table> --}}
