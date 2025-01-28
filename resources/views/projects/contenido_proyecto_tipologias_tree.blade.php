@extends('layouts.app')
@section('content')
<!-- Page title -->
<div class="page-header sticky-top bg-white shadow-sm py-2  px-2 mt-0">
  <div class="row align-items-center">
    <x-boton-volver />

    <div class="col-auto border-end">
      <span class=" h2 lh-sm antialiased fw-bolder "> {{$proyecto->project_name}}</span><a href="{{route('projects.edit',$proyecto->codigo) }}"
        class=" d-inline btn  btn-sm border-0 px-0 pt-0"  id="nuevo_contenido"> <svg
          xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-pencil text-success  p-0 m-0 mx-1"
          width="15" height="15" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
          stroke-linecap="round" stroke-linejoin="round">
          <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
          <path d="M4 20h4l10.5 -10.5a1.5 1.5 0 0 0 -4 -4l-10.5 10.5v4"></path>
          <line x1="13.5" y1="6.5" x2="17.5" y2="10.5"></line>
        </svg></a><br> 
      <small>REF.: {{$proyecto->project_code}}</small> 
    </div>


    <div class="col-auto ">

      <a href="{{route('projects.gestion_proyecto_tree',$proyecto->codigo) }}" class="btn border rounded  text-primary "  id="nuevo_contenido"><svg xmlns="http://www.w3.org/2000/svg"
        class="icon icon-tabler icon-tabler-table-import text-primary" width="15" height="15" viewBox="0 0 24 24"
        stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
        <path
          d="M4 13.5v-7.5a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-6m-8 -10h16m-10 -6v11.5m-8 3.5h7m-3 -3l3 3l-3 3">
        </path>
      </svg> Contenido </a>
      
      <a href="{{route('projects.gestion_proyecto_partidas_tree',$proyecto->codigo) }}" class="btn border btn-md rounded  bg-orange  text-white"  id="nuevo_contenido"><svg xmlns="http://www.w3.org/2000/svg"
        class="icon icon-tabler icon-tabler-table-import text-white" width="15" height="15" viewBox="0 0 24 24"
        stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
        <path
          d="M4 13.5v-7.5a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-6m-8 -10h16m-10 -6v11.5m-8 3.5h7m-3 -3l3 3l-3 3">
        </path>
      </svg> Proveedores </a>
      
      <a href="{{route('projects.inf_venta_gastos',$proyecto->codigo) }}" class="btn border btn-md rounded  text-purple " id="nuevo_contenido"><svg xmlns="http://www.w3.org/2000/svg"
        class="icon icon-tabler icon-tabler-table-import text-purple" width="15" height="15" viewBox="0 0 24 24"
        stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
        <path
          d="M4 13.5v-7.5a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-6m-8 -10h16m-10 -6v11.5m-8 3.5h7m-3 -3l3 3l-3 3">
        </path>
      </svg> Ventas/Gastos </a>
    </div>

    {{-- <div class="col-auto ms-auto d-print-none  border-start">
      <div class="btn-list pt-1">
        <div class="d-inline btn btn-light btn_new_row" data-id="{{$proyecto->codigo}}"
          data-bs-toggle="modal" data-bs-target="#modal-edit-row"> <svg xmlns="http://www.w3.org/2000/svg"
            class="icon icon-tabler icon-tabler-new-section" width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
            stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
            <line x1="9" y1="12" x2="15" y2="12"></line>
            <line x1="12" y1="9" x2="12" y2="15"></line>
            <path
              d="M4 6v-1a1 1 0 0 1 1 -1h1m5 0h2m5 0h1a1 1 0 0 1 1 1v1m0 5v2m0 5v1a1 1 0 0 1 -1 1h-1m-5 0h-2m-5 0h-1a1 1 0 0 1 -1 -1v-1m0 -5v-2m0 -5">
            </path>
          </svg>
        </div>
      </div>
    </div> --}}
  </div>
</div>

<div class="col-12 mt-2">
  <div class="card ">
    <div class="card-body p-1"> 

      @include('projects.partials.menu_proveedores')

        @foreach ($lista_tipologias as $typology)
          <div class="row tr_content" > 

        
            <div class="col-12 mb-4">
              <table class="table table-sm small table-bordered tipology_{{$typology->id ?? 0}}" data-tipo="tipology_{{$typology->id ?? 0}}">
                <tr class="bg-light">
                  <th width="220" class="bg-azure-lt "> <h2 class="text-azure">{{$typology->name}}</h2></th>
                  <th width="80" class="bg-white text-danger">Importe Oferta</th>
                  <th width="100" class="bg-red-lt text-end">€ Dif. S/Coste Estudio</th>
                  <th width="100" class="bg-red-lt text-end">% Dif.Respecto Estudio</th>
                  <th width="100" class="bg-teal-lt text-end">€ Dif. con Coste Máximo de Compra</th>
                  <th width="100" class="bg-teal-lt text-end">% Dif. con Coste Máximo de Compra</th>
                  <th width="80" class="bg-azure-lt text-end">€ Dif. S/ Venta</th>
                  <th width="80" class="bg-azure-lt text-end">% Dif. S/ Venta</th>
                  <th width="70" class="bg-yellow-lt text-end"><span class="  badge bg-yellow  ">K {{($proyecto->kvalue/100)}}</span><br> Coste real/venta</th>
                </tr>    
                @foreach ($typology->propuestas_por_typology($proyecto->project_id)   as  $datos_proveedor) 
                {{-- {{dd($datos_proveedor)}} --}}
                <tr   data-supplier="{{json_encode($datos_proveedor)}}" class="open_mod @if ($datos_proveedor["approved"]==1)
                  bg-green-lt
                @endif t_prov_{{$datos_proveedor['supplier_id']}}">
                  <td class="text-start">{{ ($datos_proveedor['name'])}}</td>
                  <td class="text-danger text-end">{{ number_format($datos_proveedor['suma_importe_oferta'][0],2,',','.') ?? 0}}</td>
           
                  <td class="text-end">
                    {{-- {{ number_format($datos_proveedor['suma_importe_total'][0],2,',','.') ?? 0}} --}}
                    {{ number_format($datos_proveedor['dif_coste_estudio'][0],2,',','.') ?? 0}}
                  </td>
                  <td class="text-end">{{ number_format($datos_proveedor['dif_porc_respect_estudio'][0],2,',','.') ?? 0}}%</td>
         

                  
                  <td class="text-end">{{ number_format($datos_proveedor['dif_coste_max_compra'][0],2,',','.') ?? 0  }}</td>
                  <td class="text-end">

                
                 {{number_format($datos_proveedor['dif_porc_coste_max_compra'][0],2,',','.')}}%   
                  </td>
         
                 
                  <td class="text-end">{{ number_format($datos_proveedor['dif_s_venta'][0],2,',','.') ?? 0  }}</td>
                  <td class="text-end">
                   {{number_format( $datos_proveedor['dif_per_s_venta'][0] ,2,',','.')  ?? 0}}%
                   
                  </td>

                  
                  <td class="text-end">

                    {{number_format( $datos_proveedor['k_real'][0] ,2,',','.')  ?? 0}}
                    
                  </td>
                </tr>


                @endforeach


                <tr class="bg-light small">
                  <td colpan="2" class="text-end">COSTE MÁXIMO DE COMPRA</td>
                  <td class="text-end">{{-- {{ number_format($datos_proveedor['importe_max_compra'][0],2,',','.') }} --}}</td>
                  <td colspan="7" class=" bg-white" rowspan="4"></td>
                </tr>
                
                <tr class="bg-light small">
                  <td colpan="2" class="text-end">OFERTA ÓPTIMA</td>
                  <td class="text-end "></td> 
                </tr>
                
                <tr class="bg-light small">
                  <td colpan="2" class="text-end">DIFERENCIAL MÁXIMO POSIBLE</td>
                  <td class="text-end "></td> 
                </tr>

                <tr>
                  <td colspan="2" class="border-0">
                    
                    <a href="{{route('excel.export',[$proyecto->codigo,$typology->id]) }}" class=" btn btn-light p-1 border-success  text-success " id="send_mail"> <svg
                    xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-file-x" width="24" height="24"
                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <path d="M14 3v4a1 1 0 0 0 1 1h4"></path>
                    <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"></path>
                    <path d="M10 12l4 4m0 -4l-4 4"></path>
                  </svg>Exportar a Excel </a></td>
                </tr>

              </table>
            </div>

          </div>
        @endforeach
    </div>
  </div>
</div>



<div class="modal modal-blur fade" id="modal-accept-tipology" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered" role="document">
    <div class="modal-content " id="response_content">
      <div class="modal-body text-center py-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M12 9v2m0 4v.01"></path><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75"></path></svg>
        <h3 class="mb-0 text-danger">
          Vas a aceptar la propuesta del proveedor <span id="supplier-name-modal"></span>
        </h3>
        <br>
        <label for="nombre_version" class="small">¿Estás seguro?</label>
        

        <div class="row py-3" id="response_content_certf">
<input type="hidden" name="supplier_id">
<input type="hidden" name="project_id">
<input type="hidden" name="typology_id">
        </div>
        <div class="row content-justify-between">
          <div class="col pt-3">
            <button type="button" class="btn bg-light   " id="close-modal" data-bs-dismiss="modal">Cancelar</button>
          </div>
          <div class="col pt-3 text-end">
            <button type="submit" name="certificar" id="approve_supplier" class="btn btn-pink text-white">Confirmar</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


@endsection

@push('css_scripts')
<link href="{{ asset('assets/css/tabler-vendors.min.css')}}" rel="stylesheet" />
<link href="{{ asset('assets/css/datatables.min.css')}}" rel="stylesheet" />
@endpush

@push('js_scripts')


<script type="text/javascript">
//   @foreach ($tipos as $tipo) 

// if(!localStorage.getItem("SEL_{{$tipo}}") ) { localStorage.setItem( 'SEL_{{$tipo}}', 'on'); }

// check_tipo_sel('{{$tipo}}'); @endforeach

$( document ).ready(function() {
    $(".open_mod").click(function(){
      supplier_data=$(this).data("supplier");
      $("input[name='project_id']").val(supplier_data.project_id);
      $("input[name='supplier_id']").val(supplier_data.supplier_id);
      $("input[name='typology_id']").val(supplier_data.typology_id);

      $('#modal-accept-tipology').modal('show');
      $("#supplier-name-modal").text(supplier_data.name);
      
    })
    $("#close-modal").click(function(){
      $('#modal-accept-tipology').modal('hide');
    })
});
    

function check_tipo_sel(tipo){
 
  if(localStorage.getItem("SEL_"+tipo) == 'on') {
    $('tr[data-tipo="'+tipo+'"]').fadeIn(); 
    $('#input_sel_'+tipo).prop( "checked", true );
  } else {
    $('tr[data-tipo="'+tipo+'"]').fadeOut();
    $('#input_sel_'+tipo).prop( "checked", false );
  }
}


$('.sel_check_tipo').on('change',function() {  
    if ($(this).is(':checked')) {
      var element = $('tr[data-tipo="'+$(this).val()+'"]').fadeIn(); 
      localStorage.setItem( 'SEL_'+$(this).val(), 'on');
    } else {
      var element = $('tr[data-tipo="'+$(this).val()+'"]').fadeOut(); 
      localStorage.setItem( 'SEL_'+$(this).val(), 'off');
    }
}); 





$('#approve_supplier').on('click', function() {

var project_id=  $("input[name='project_id']").val();
var supplier_id=  $("input[name='supplier_id']").val();
var typology_id=  $("input[name='typology_id']").val();

$.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}});
$.ajax({
    url:'{{route('projects.accept_supplier')}}',
    type:'POST',
    data:{ 'project_id':project_id, 'supplier_id':supplier_id,'typology_id':typology_id,
  '_token':  $('#token').val()
},
  success:function(response){ 
      $('#modal-accept-tipology').modal('hide');
      window.location.reload();
        },
  error: function (request, status, error) {
          console.log(request.responseText);
        }
});

});


$('.btn_edit_row').on('click', function() {

var id_contenido= $(this).attr('data-id'); 
$.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}});
$.ajax({
    url:'{{route('projects.update_row_contenido')}}',
    type:'POST',
    data:{ 'id_contenido':id_contenido, 'id_proyecto':'{{$proyecto->codigo}}',
  '_token':  $('#token').val()
},beforeSend: function() {
  $('#modal-edit-row').modal({backdrop: 'static', keyboard: false});
  $('#response_content').html('<div class="p-5 h3 text-center text-dark"><i class="icon-spinner2  spinner"></i> </div>');
},
  success:function(response){ 
      $('#response_content').html(response);
        },
  error: function (request, status, error) {
          console.log(request.responseText);
        }
});

});








$('.btn_edit_propuesta').on('click', function() {

var id_prop= $(this).attr('data-id'); 
$.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}});
$.ajax({
    url:'{{route('projects.update_row_propuesta')}}',
    type:'POST',
    data:{ 'id_prop':id_prop, 'prjSel':'{{$proyecto->codigo}}',
  '_token':  $('#token').val()
},beforeSend: function() {
  $('#modal-edit-row').modal({backdrop: 'static', keyboard: false});
  $('#response_content').html('<div class="p-5 h3 text-center text-dark"><i class="icon-spinner2  spinner"></i> </div>');
},
  success:function(response){ 
      $('#response_content').html(response);
        },
  error: function (request, status, error) {
          console.log(request.responseText);
        }
});

});





$('.btn_attach_row').on('click', function() {

var id_contenido= $(this).attr('data-id'); 
$.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}});
$.ajax({
    url:'{{route('projects.attach_file')}}',
    type:'POST',
    data:{ 'id_contenido':id_contenido, 'id_proyecto':'{{$proyecto->codigo}}',
  '_token':  $('#token').val()
},beforeSend: function() {
  $('#modal-edit-row').modal({backdrop: 'static', keyboard: false});
  $('#response_content').html('<div class="p-5 h3 text-center text-dark"><i class="icon-spinner2 spinner"></i> </div>');
},
  success:function(response){ 
      $('#response_content').html(response);
        },
  error: function (request, status, error) {
          console.log(request.responseText);
        }
});

});









$('.btn_new_row').on('click', function() {
console.log('object');
var id_contenido= $(this).attr('data-id'); 
$.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}});
$.ajax({
    url:'{{route('projects.create_row_contenido')}}',
    type:'POST',
    data:{ 'id_contenido':id_contenido, 'id_proyecto':'{{$proyecto->codigo}}',
  '_token':  $('#token').val()
},beforeSend: function() {
  $('#modal-edit-row').modal({backdrop: 'static', keyboard: false});
  $('#response_content').html('<div class="p-5 h3 text-center text-dark"><i class="icon-spinner2  spinner"></i> </div>');
},
  success:function(response){ 
      $('#response_content').html(response);
        },
  error: function (request, status, error) {
          console.log(request.responseText);
        }
});

});



$('.sel_typ_capitulo').on('change',function() { 
    var typeSel = $(this).val();  
    var rowSel= $(this).attr('data-id'); 
    $.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}});
    $.ajax({
        url:'{{route('projects.update_row_type')}}',
        type:'POST',
        data:{ 'typeSel':typeSel, 'rowSel':rowSel, 'prjSel':'{{$proyecto->codigo}}','_token':  $('#token').val()
              },
      beforeSend: function() {
        $('#modal-edit-row').modal({backdrop: 'static', keyboard: false});
        $('#response_content').html('<div class="p-5 h3 text-center text-dark"><i class="icon-spinner2  spinner"></i> </div>');
      },
      success:function(response) {
       location.reload();
      },
      error: function (request, status, error) {
        console.log(request.responseText);
      }
    });
});

$('.sel_suppliers').change(function() { 
   if ($(this).is(':checked')) { 
    var checked = 1;
   }else{
     var checked = 0;
   }
    var supplier_id = $(this).val(); 
    var partida_id= $(this).attr('data-id'); 
    $.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}});
    $.ajax({
        url:'{{route('projects.update_suppliers')}}',
        type:'POST',
        data:{ 'supplier_id':supplier_id, 'partida_id':partida_id, 'checked':checked, 'prjSel':'{{$proyecto->codigo}}','_token':  $('#token').val()
              },
              
      success:function(response) {
 location.reload();
      },
      error: function (request, status, error) {
        console.log(request.responseText);
      }
    });
  
});
</script>
@endpush