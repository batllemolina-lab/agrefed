<div class="row p-2 mt-0 mx-0 m-1 border border-azure bg-azure-lt">
    <div class="col-4 text-center border-end">
        <a href="{{ route('projects.gestion_proyecto_partidas_tree', $proyecto->codigo) }}"
            class="btn @if (\Request::is('gestion-proyecto-partidas/*')) btn-info @else border-info text-azure @endif btn-md rounded p-2">
            Ver partidas </a>
        <a href="{{ route('projects.gestion_proyecto_tipologias_tree', $proyecto->codigo) }}"
            class="btn @if (\Request::is('gestion-proyecto-tipologias/*')) btn-info @else border-info text-azure @endif btn-md rounded p-2">
            Resumen Tipología Proveedores </a>
        <a href="{{ route('projects.gestion_proyecto_proveedores_tree', $proyecto->codigo) }}"
            class="btn @if (\Request::is('gestion-proyecto-proveedores/*')) btn-info @else border-info text-azure @endif btn-md rounded p-2">
            Ver Proveedores </a>

        @if ($proyecto->proposals_global->count() > 0)
            <button type="button" class="btn btn-transparent border-danger text-danger btn_proposals_global_row"
                data-id="{{ $proyecto->id }}" data-bs-toggle="modal" data-bs-target="#modal-edit-row">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-alert-triangle text-danger"
                    width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                    fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <path d="M12 9v2m0 4v.01"></path>
                    <path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75">
                    </path>
                </svg> Propuestas globales</button>
        @endif
    </div>


    <div class="col-6 pt-2 ps-2   border-start border-white">
        <span class="py-0 mb-2 me-2 text-info"> Proveedores: </span>

        @if ($proveedores->count() > 0)
            @foreach ($proveedores as $proveedor)
                <label class="form-check form-check-inline supplier-label" data-column="{{ $proveedor[0]->id }}">
                    <input class="form-check-input  toggle_vis  " checked data-column="{{ $proveedor[0]->id }}"
                        id="check_{{ $proveedor[0]->id }}" name="check_{{ $proveedor[0]->id }}" type="checkbox">
                    <span class="form-check-label  text-dark">{{ $proveedor[0]->name }} </span>
                </label>
            @endforeach
        @endif
    </div>


    <div class="col-2 text-center">

        <div class="dropdown d-inline">
            <button class="btn bg-azure-lt col-12  border-info rounded dropdown-toggle  " type="button"
                id="mostrar_tipos" data-bs-toggle="dropdown" aria-expanded="false">
                Tipologías
            </button>
            <ul class="dropdown-menu" aria-labelledby="mostrar_tipos">
                <label class="dropdown-item font-sm ">
                    <input class="form-check-input m-0 me-2 sel_check_tipology form-sm " type="checkbox"
                        id="input_sel_all" value="all" checked="checked" value="all">Todas
                </label>
                @foreach ($tipos_arr as $tipo)
                    <label class="dropdown-item font-sm ">
                        <input class="form-check-input m-0 me-2 sel_check_tipology sel_check_tipology_data form-sm"
                            type="checkbox" id="input_sel_{{ $tipo->id }}" checked="checked"
                            value="{{ $tipo->id }}">{{ $tipo->name }}
                    </label>
                @endforeach

                <label class="dropdown-item font-sm ">
                    <input class="form-check-input m-0 me-2 sel_check_tipology sel_check_tipology_data form-sm "
                        type="checkbox" id="input_sel_0" value="0" checked="checked" value="0">Sin tipología
                </label>
            </ul>
        </div>
    </div>
</div>


@push('js_scripts')
    <script type="text/javascript">
        @foreach ($proveedores as $proveedor)
            if (!localStorage.getItem("SEL_P_{{ $proveedor[0]->id }}")) {
                localStorage.setItem('SEL_P_{{ $proveedor[0]->id }}', 'on');
            }
            proveed_check_status('{{ $proveedor[0]->id }}');
        @endforeach


        function proveed_check_status(proveedor) {


            if (localStorage.getItem("SEL_P_" + proveedor) == 'on') {
                $('tr[data-tipo="' + proveedor + '"]').fadeIn();
                $('#check_' + proveedor).prop("checked", "checked");
                $('.t_prov_' + proveedor).show();
            } else {

                $('tr[data-tipo="' + proveedor + '"]').fadeOut();
                $('#check_' + proveedor).prop("checked", null);
                $('.t_prov_' + proveedor).hide();
            }
            if (localStorage.getItem('Hide_Supplier_' + proveedor) == 'on') {
                $('.supplier-label[data-column="' + proveedor + '"]').fadeOut();
            }
        }




        $('.toggle_vis').on('change', function() {

            const pr_id = $(this).attr('data-column');

            if ($(this).is(':checked')) {
                $('.t_prov_' + pr_id).show();

                localStorage.removeItem('SEL_P_' + pr_id);
                localStorage.setItem('SEL_P_' + pr_id, 'on');
            } else {
                $('.t_prov_' + pr_id).hide();
                localStorage.removeItem('SEL_P_' + pr_id);
                localStorage.setItem('SEL_P_' + pr_id, 'off');
            }
        });


        @foreach ($tipos_arr as $tipo)
            if (!localStorage.getItem("SEL_T_{{ $tipo->id }}")) {
                localStorage.setItem('SEL_T_{{ $tipo->id }}', 'on');
            }
            tipo_check_status('{{ $tipo->id }}');
        @endforeach




        function tipo_check_status(tipo) {

            if (localStorage.getItem("SEL_T_" + tipo) == 'on') {

                var element = $('tr[data-tipo="tipology_' + tipo + '"]').fadeIn();
                var element = $('table[data-tipo="tipology_' + tipo + '"]').fadeIn();
                $('#check_' + tipo).prop("checked", "checked");
                $('#input_sel_' + tipo).prop("checked", "checked");
                $('.t_prov_' + tipo).show();
            } else {


                var element = $('tr[data-tipo="tipology_' + tipo + '"]').fadeOut();
                var element = $('table[data-tipo="tipology_' + tipo + '"]').fadeOut();
                $('#check_' + tipo).prop("checked", null);
                $('#input_sel_' + tipo).prop("checked", null);
                $('.t_prov_' + tipo).hide();
            }
            if (localStorage.getItem("SEL_T_all") == 'on') {
                $('#check_all').prop("checked", "checked");
                $('#input_sel_all').prop("checked", "checked");
                $('.t_prov_all').show();
            } else {
                $('#check_all').prop("checked", null);
                $('#input_sel_all').prop("checked", null);
                $('.t_prov_all').hide();
            }
            if (localStorage.getItem("SEL_T_0") == 'on') {
                $('#check_0').prop("checked", "checked");
                $('#input_sel_0').prop("checked", "checked");
                $('.t_prov_0').show();
            } else {
                $('#check_0').prop("checked", null);
                $('#input_sel_0').prop("checked", null);
                $('.t_prov_0').hide();
            }
        }


        $('.sel_check_tipology').on('change', function() {
            var typeSel = $(this).val();

            if (typeSel == 'all') {
                var tipology_ids = $('.sel_check_tipology_data').map((_, el) => el.value).get()
                if ($(this).is(':checked')) {
                    for (tipology_id of tipology_ids) {
                        localStorage.setItem('SEL_T_' + tipology_id, 'on');
                        var element = $('tr[data-tipo="tipology_' + tipology_id + '"]').fadeIn();
                        $('table[data-tipo="tipology_' + tipology_id + '"]').fadeIn();
                    }
                    localStorage.removeItem('SEL_T_' + typeSel);
                    localStorage.setItem('SEL_T_' + typeSel, 'on');

                    $('.tr_content').fadeIn();
                    $('.sel_check_tipology_data').prop('checked', true);

                    //Creamos un array con los id de las tipologias seleccionadas
                    var arr_checked_tipology_id = $('.sel_check_tipology_data:checkbox:checked').map(function() {
                        return this.value;
                    }).get();
                    //Creamos un array con los id de los proveedores seleccionados i su estado
                    var arr_suppliers = $('.toggle_vis:checkbox').map(function() {
                        var arr_supplier = {
                            "supplier_id": this.dataset.column,
                            "checked": this.checked
                        };

                        return arr_supplier;
                    }).get();
                    sendSelectedTypologies(arr_checked_tipology_id, arr_suppliers);

                } else {
                    for (tipology_id of tipology_ids) {
                        localStorage.setItem('SEL_T_' + tipology_id, 'off');
                        var element = $('tr[data-tipo="tipology_' + tipology_id + '"]').fadeOut();
                        $('table[data-tipo="tipology_' + tipology_id + '"]').fadeOut();
                    }

                    localStorage.removeItem('SEL_T_' + typeSel);
                    localStorage.setItem('SEL_T_' + typeSel, 'off');
                    $('.tr_content').fadeOut();

                    $('.sel_check_tipology_data').prop('checked', null);
                    $('#mostrar_tipos input:checkbox').hide();


                    //Creamos un array con los id de las tipologias seleccionadas
                    var arr_checked_tipology_id = $('.sel_check_tipology_data:checkbox:checked').map(function() {
                        return this.value;
                    }).get();
                    //Creamos un array con los id de los proveedores seleccionados i su estado
                    var arr_suppliers = $('.toggle_vis:checkbox').map(function() {
                        var arr_supplier = {
                            "supplier_id": this.dataset.column,
                            "checked": this.checked
                        };

                        return arr_supplier;
                    }).get();
                    sendSelectedTypologies(arr_checked_tipology_id, arr_suppliers);
                }


            } else {
                //Creamos un array con los id de las tipologias seleccionadas
                var arr_checked_tipology_id = $('.sel_check_tipology_data:checkbox:checked').map(function() {
                    return this.value;
                }).get();
                //Creamos un array con los id de los proveedores seleccionados i su estado
                var arr_suppliers = $('.toggle_vis:checkbox').map(function() {
                    var arr_supplier = {
                        "supplier_id": this.dataset.column,
                        "checked": this.checked
                    };

                    return arr_supplier;
                }).get();
                sendSelectedTypologies(arr_checked_tipology_id, arr_suppliers);


                if ($(this).is(':checked')) {
                    var element = $('tr[data-tipo="tipology_' + typeSel + '"]').fadeIn();
                    $('table[data-tipo="tipology_' + typeSel + '"]').fadeIn();

                    localStorage.removeItem('SEL_T_' + typeSel);
                    localStorage.setItem('SEL_T_' + typeSel, 'on');
                    $(this).prop('checked', "checked");

                } else {
                    var element = $('tr[data-tipo="tipology_' + typeSel + '"]').fadeOut();
                    $('table[data-tipo="tipology_' + typeSel + '"]').fadeOut();

                    $(this).prop('checked', null);
                    $('#input_sel_all').prop('checked', null);
                    localStorage.removeItem('SEL_T_' + typeSel);
                    localStorage.setItem('SEL_T_' + typeSel, 'off');
                }



            }




        });

        function sendSelectedTypologies(arr_checked_tipology_id, arr_suppliers) {
            $.ajax({
                type: "POST",
                url: '{{ route('projects.selected_tipologies') }}',
                data: {
                    'arr_tipologies_id': arr_checked_tipology_id,
                    'arr_suppliers': arr_suppliers,
                    'project_code': '{{ $proyecto->codigo }}',
                    "_token": "{{ csrf_token() }}",
                },
                success: function(supplier_status) {
                    if (supplier_status.length == 0) {
                        var supplier_ids = $('.supplier-label').map((_, el) => el.dataset.column)
                            .get()
                        for (supplier_id of supplier_ids) {
                            $('.supplier-label[data-column="' + supplier_id + '"]').fadeOut();
                            localStorage.setItem('Hide_Supplier_' + supplier_id, 'on');
                        }
                    }
                    for (let supplier_id in supplier_status) {
                        console.log(supplier_id, supplier_status[supplier_id]);
                        if (supplier_status[supplier_id] == false) {
                            $('.supplier-label[data-column="' + supplier_id + '"]').fadeOut();
                            localStorage.setItem('Hide_Supplier_' + supplier_id, 'on');
                        } else if (supplier_status[supplier_id] == true) {
                            $('.supplier-label[data-column="' + supplier_id + '"]').fadeIn();
                            localStorage.removeItem('Hide_Supplier_' + supplier_id);
                        }
                    }

                }
            });

        };
    </script>
@endpush
