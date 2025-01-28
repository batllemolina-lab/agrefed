@extends('layouts.app')

@section('content')
    @if (session('info'))
        <div class="row">
            <div class="col-10"></div>
            <div class="col-2">
                <div class="alert alert-important alert-success alert-dismissible" role="alert">
                    <div class="d-flex">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-check" width="24"
                                height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M5 12l5 5l10 -10"></path>
                            </svg>
                        </div>
                        <div style="margin-left: 10px">
                            {{ session('info') }}
                        </div>
                    </div>
                    <a class="btn-close btn-close-dark" data-bs-dismiss="alert" aria-label="close"></a>
                </div>
            </div>
        </div>
    @endif

    <div class="container-fluid">
        <!-- Page title -->
        <div class="page-header d-print-none">
            <div class="row align-items-center">
                <div class="col">
                    <h1>
                        Proveedores
                    </h1>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">

                        <a href="{{ route('suppliers.create') }}"
                            class="btn  btn-md border-success text-success  d-none d-sm-inline-block">
                            <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <line x1="12" y1="5" x2="12" y2="19" />
                                <line x1="5" y1="12" x2="19" y2="12" />
                            </svg>
                            Crear Proveedor
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="col-12 mt-2">
            <div class="card ">
                <div class="card-body p-1">

                    <table class="table table-sm small  w-100 dataTable">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Nombre</th>
                                <th>Persona de contacto</th>
                                <th>Email</th>
                                <th>Teléfono</th>
                                <th>Forma Pago</th>
                                <th>Población</th>
                                <th>Tipología</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>


                            @foreach ($suppliers as $key => $supplier)
                                <tr>
                                    <td><b>{{ $supplier->supplier_num ?? '' }}</b></td>
                                    <td>{{ $supplier->name ?? '' }}</td>
                                    <td>{{ $supplier->contact_person ?? '' }}</td>
                                    <td>{{ $supplier->contact_email ?? '' }}</td>
                                    <td>{{ $supplier->telephone ?? '' }}</td>
                                    <td>{{ $supplier->forma_pago ?? '' }}</td>
                                    <td>{{ $supplier->poblacion ?? '' }}</td>
                                    <td>{{ $supplier->tipo_subpartida->name ?? '' }}</td>
                                    <td width="120">
                                        <a class="btn border-success btn-icon mx-2"
                                            href="{{ route('suppliers.edit', $supplier->id) }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M9 7h-3a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-3" />
                                                <path d="M9 15h3l8.5 -8.5a1.5 1.5 0 0 0 -3 -3l-8.5 8.5v3" />
                                                <line x1="16" y1="5" x2="19" y2="8" />
                                            </svg>
                                        </a>

                                        <button type="button"
                                            class="delete_project btn border-danger text-danger  btn-icon"
                                            data-id="{{ $supplier->id }}" data-bs-toggle="modal"
                                            data-bs-target="#modal-danger"> <svg xmlns="http://www.w3.org/2000/svg"
                                                class="icon icon-tabler icon-tabler-trash text-danger" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <line x1="4" y1="7" x2="20" y2="7"></line>
                                                <line x1="10" y1="11" x2="10" y2="17">
                                                </line>
                                                <line x1="14" y1="11" x2="14" y2="17">
                                                </line>
                                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"></path>
                                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"></path>
                                            </svg> </button>

                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>



        <div class="modal modal-blur fade" id="modal-danger" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                <div class="modal-content">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="modal-status bg-danger"></div>
                    <div class="modal-body text-center py-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24"
                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M12 9v2m0 4v.01"></path>
                            <path
                                d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75">
                            </path>
                        </svg>
                        <h3>Vas a eliminar el proveedor</h3>
                        <div class="text-muted">¿Estás seguro?</div>
                    </div>
                    <div class="modal-footer">
                        <div class="w-100">
                            <div class="row">
                                <div class="col"><a href="#" class="btn btn-white w-100"
                                        data-bs-dismiss="modal">
                                        Cancelar
                                    </a></div>
                                <div class="col"><a href="" id="delete_project_button"
                                        class="btn btn-danger w-100">
                                        Eliminar
                                    </a></div>
                            </div>
                        </div>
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
        <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
        <script type="text/javascript">
            $(document).ready(function() {

                $(".delete_project").click(function(e) {
                    e.preventDefault();
                    var delete_url = "{{ route('suppliers.destroy', 'id') }}";
                    delete_url = delete_url.replace('id', $(this).data("id"));
                    $("a#delete_project_button").attr("href", delete_url);
                });




                var table = $('.dataTable').DataTable({
                    "pageLength": 50,
                    "language": {
                        "search": "Buscar",
                        "lengthMenu": "_MENU_ filas",
                        "zeroRecords": "No se han encontrado resultados",
                        "info": "Página _PAGE_ de _PAGES_ . Mostrando _START_ a _END_ de _TOTAL_ filas",
                        "infoEmpty": "No se han encontrado resultados",
                        "infoFiltered": "(filtered de _MAX_ total )",
                        "paginate": {
                            "first": "Primero",
                            "last": "Último",
                            "next": "Siguiente",
                            "previous": "Anterior"
                        },
                    },
                    "columnDefs": [

                        {
                            "orderable": false,
                            "targets": [8],
                        }
                    ]
                });
            });
        </script>
    @endpush
