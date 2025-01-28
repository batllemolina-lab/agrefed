@extends('layouts.app')
@section('content')

<div class="container-fluid">


@if(session('content'))

<div id="mensajes"></div>

<div id="cargando_ojetos_proyecto">
    <div class="spinner-grow text-success" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <div class="spinner-grow text-success" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <div class="spinner-grow text-success" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>




@php
 $code = session('code');
 $decodedCode = htmlspecialchars_decode($code);

 $number = session('number');
 $decodedNumber = htmlspecialchars_decode($number);
 @endphp


<script>

    var csrf_token = $('meta[name="csrf-token"]').attr('content');
    var carga_por_trozos_url = "{{ route('projects.carga_por_trozos') }}";
    const code = "{{ $decodedCode }}";
    const numero = "{{ $decodedNumber }}";
    
    console.log('objetos a cargar: ' + numero);

    const intervalo = 50;
    const inicio = 12;
    
    
    const obtenerRespuesta = async (intervarloInicio, intervaloFinal) => {
        
        const data = {
        'code' : code,
        'inicio': intervarloInicio,
        'final' : intervaloFinal,
        '_token': csrf_token
        };

        const options = {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        };

        const response = await fetch(carga_por_trozos_url, options);
        if(!response.ok)
        {
            throw new Error(`Error en la solicitud: ${response.status}`);
        }

        const responseData = await response.json();
        console.log(`Datos del intervalo ${intervarloInicio}-${intervaloFinal}:`, responseData);

    }

    const realizarSolicitudes = async () => {

        for (let i = inicio; i <= numero; i += intervalo) {
            let finIntervalo = i + intervalo - 1;
            finIntervalo = Math.min(finIntervalo, numero);
            
            // METHOD HTTP
            await obtenerRespuesta(i, finIntervalo);
            
            //Creo div mensaje
            crearNuevoDiv(i,finIntervalo);
        }

        //ELIMINLO LOS SPINER DE CARGA
        document.getElementById('cargando_ojetos_proyecto').style.display = 'none';
        crearDivCargaCompleta();
        

    }

    const crearNuevoDiv = (i, finIntervalo) => {

        const mensajesContainer = document.getElementById('mensajes');

        const nuevoDiv = document.createElement('div');
        nuevoDiv.classList.add('alert', 'alert-success');
        nuevoDiv.setAttribute('role', 'alert');
        nuevoDiv.style.width = '20%';

        const span = document.createElement('span');
        span.setAttribute('id', 'mensaje-cantidad-carga');
        span.innerText = `Carga completa del objeto ${i} al objeto ${finIntervalo}`;

        nuevoDiv.appendChild(span);
        mensajesContainer.appendChild(nuevoDiv);
    }

    const crearDivCargaCompleta = () => {
        // Crea el nuevo div
        const nuevoDiv = document.createElement('div');
        nuevoDiv.classList.add('alert', 'alert-success', 'd-flex', 'align-items-center');
        nuevoDiv.setAttribute('role', 'alert');
		 nuevoDiv.style.width = '20%';

        // Crea el elemento SVG y agrega clases y atributos
        const svgElement = document.createElement('svg');
        svgElement.classList.add('bi', 'flex-shrink-0', 'me-2');
        svgElement.setAttribute('role', 'img');
        svgElement.setAttribute('aria-label', 'Success:');

         // Crea el elemento 'use' dentro del SVG y agrega el enlace xlink:href
         const useElement = document.createElement('use');
        useElement.setAttribute('xlink:href', '#check-circle-fill');

        // Agrega el elemento 'use' al SVG
        svgElement.appendChild(useElement);

        // Crea el div interno y agrega el texto
        const innerDiv = document.createElement('div');
        innerDiv.innerText = 'Carga Completa';

        // Agrega los elementos al nuevo div
        nuevoDiv.appendChild(svgElement);
        nuevoDiv.appendChild(innerDiv);

        const mensajesContainer = document.getElementById('mensajes');
        mensajesContainer.appendChild(nuevoDiv);
    }

    realizarSolicitudes();
          
</script>
@endif

    <div class="page-header d-print-none">
        <div class="row align-items-center mt-3">
            <div class="col">
                <h1>Proyectos</h1>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{route('projects.create')}}"
                        class="btn  btn-md border-success text-success d-none d-sm-inline-block">
                        <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success" width="24" height="24"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" /></svg>
                        Crear Proyecto
                    </a>
                </div>
            </div>
        </div>
    </div>
 
<div class="row justify-content-center">
    <div class="col-12 mt-2">
        <div class="card ">
            <div class="card-body p-0">
                <table class="table table-hover   projects-dt w-100 ">
                    <thead>
                        <tr>
                            <th width="20"></th>
                            <th width="100">Código</th>
                            <th width="340">Nombre</th>
                            <th width="340">Empresa</th>
                            <th width="100">Responsable</th>
                            <th width="80">Fecha</th>
                            <th width="360"> </th>
                            <th width="80"> </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($proyectos as $proyecto )
                         <tr>
                                <td>{{$proyecto->id}}</td>
                                <td>{{$proyecto->codigo}}</td>
                                <td>{{$proyecto->project_name}}</td>
                                <td>{{$proyecto->test}}</td>
                                <td>{{$proyecto->contact_person ?? ''}}</td>
                                <td>{{\Carbon\Carbon::parse($proyecto->created_at)->format('d/m/Y')}}</td>
                                <td>
                                    <a href="{{route('projects.gestion_proyecto_tree',$proyecto->codigo) }}" class="btn btn-sm rounded border text-primary btn-icon m-0 mr-1">Contenido</a>
                                    <a href="{{route('projects.gestion_proyecto_partidas_tree',$proyecto->codigo) }}" class="btn border btn-sm rounded  text-orange btn-icon mx-2">Proveedores</a>
                                    <a href="{{route('projects.inf_venta_gastos',$proyecto->codigo) }}" class="btn border btn-sm rounded  text-purple btn-icon mx-2">Ventas/Gastos</a>
                                </td>
                                <td>
                                <a href="{{route('projects.edit',$proyecto->codigo)}}" class="btn  btn-sm rounded  border-success btn-icon mx-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 7h-3a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-3" /><path d="M9 15h3l8.5 -8.5a1.5 1.5 0 0 0 -3 -3l-8.5 8.5v3" /><line x1="16" y1="5" x2="19" y2="8" /></svg></a>
                                
                                <button type="button" class="delete_project btn border-danger  btn-sm rounded  text-danger  btn-icon" data-id="{{$proyecto->codigo}}"  data-name="{{$proyecto->project_name}}" data-bs-toggle="modal" data-bs-target="#modal-danger">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash text-danger " width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><line x1="4" y1="7" x2="20" y2="7"></line><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"></path><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"></path></svg>
                                </button>
                                </td>
                         </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal modal-blur fade" id="modal-danger" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-danger"></div>
            <div class="modal-body text-center py-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24"
                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <path d="M12 9v2m0 4v.01"></path>
                    <path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75"></path>
                </svg>
                <h3 id="name_project">Vas a eliminar el Proyecto</h3>
                <div class="text-muted">¿Estás seguro/a?</div>
            </div>
            <div class="modal-footer">
                <div class="w-100">
                    <div class="row">
                        <div class="col"><a href="#" class="btn btn-white w-100" data-bs-dismiss="modal">
                                Cancelar
                            </a></div>

                        <div class=" col">
                            <form action="{{ route('projects.destroy') }}" id="deleteForm" method="POST"> 
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input type="hidden" name="project_id" id="project_id" value="">
                                <button type="submit" class="btn btn-danger w-100">Eliminar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>





@endsection
 
@push('js_scripts')
<script type="text/javascript">


$(document).ready(function() {


$(".delete_project").click(function(e) { 
    $("#project_id").val( $(this).data("id"));
    $('#name_project').text("Vas a eliminar el Proyecto de la Empresa " + $(this).data("name"))
});

});


$(function () {
    $('.projects-dt').DataTable({
        processing: true,
        serverSide: true,
        "dom": domLayout,
        "pageLength": 50,
                "language": {
                    "search":"Buscar",
            "lengthMenu": "_MENU_ filas",
            "zeroRecords": "No se han encontrado resultados",
            "info": "Página _PAGE_ de _PAGES_ . Mostrando _START_ a _END_ de _TOTAL_ filas",
            "infoEmpty": "No se han encontrado resultados",
            "infoFiltered": "(filtered de _MAX_ total )",
             "paginate": {
            "first":      "Primero",
            "last":       "Último",
            "next":       "Siguiente",
            "previous":   "Anterior"
    },
        } 

});
});

</script>

@endpush