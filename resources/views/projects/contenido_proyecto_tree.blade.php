@extends('layouts.app')
@section('content')
<!-- Page title -->
<div class="page-header sticky-top bg-white shadow-sm py-2  px-2 mt-0">
  <div class="row align-items-center">
    <x-boton-volver />

    <div class="col-auto border-end">
      <span class=" h2 lh-sm antialiased fw-bolder "> {{$proyecto->project_name}}</span><a
        href="{{route('projects.edit',$proyecto->codigo) }}" class=" d-inline btn  btn-sm border-0 px-0 pt-0"
         id="nuevo_contenido"> <svg xmlns="http://www.w3.org/2000/svg"
          class="icon icon-tabler icon-tabler-pencil text-success  p-0 m-0 mx-1" width="15" height="15"
          viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
          stroke-linejoin="round">
          <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
          <path d="M4 20h4l10.5 -10.5a1.5 1.5 0 0 0 -4 -4l-10.5 10.5v4"></path>
          <line x1="13.5" y1="6.5" x2="17.5" y2="10.5"></line>
        </svg></a><br>
      <small>REF.: {{$proyecto->project_code}}</small>
    </div>

    <div class="col-auto ">

      <a href="{{route('projects.gestion_proyecto_tree',$proyecto->codigo) }}" class="btn border rounded  btn-primary "
      id="nuevo_contenido"><svg xmlns="http://www.w3.org/2000/svg"
          class="icon icon-tabler icon-tabler-table-import text-white" width="15" height="15" viewBox="0 0 24 24"
          stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
          <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
          <path
            d="M4 13.5v-7.5a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-6m-8 -10h16m-10 -6v11.5m-8 3.5h7m-3 -3l3 3l-3 3">
          </path>
        </svg> Contenido </a>

      <a href="{{route('projects.gestion_proyecto_partidas_tree',$proyecto->codigo) }}"
        class="btn border btn-md rounded  text-orange"  id="nuevo_contenido"><svg
          xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-table-import text-orange" width="15"
          height="15" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
          stroke-linejoin="round">
          <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
          <path
            d="M4 13.5v-7.5a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-6m-8 -10h16m-10 -6v11.5m-8 3.5h7m-3 -3l3 3l-3 3">
          </path>
        </svg> Proveedores </a>

      <a href="{{route('projects.inf_venta_gastos',$proyecto->codigo) }}"
        class="btn border btn-md rounded  text-purple " id="nuevo_contenido"><svg
          xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-table-import text-purple" width="15"
          height="15" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
          stroke-linejoin="round">
          <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
          <path
            d="M4 13.5v-7.5a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-6m-8 -10h16m-10 -6v11.5m-8 3.5h7m-3 -3l3 3l-3 3">
          </path>
        </svg> Ventas/Gastos </a>

    </div>

    <div class="col-auto ms-auto d-print-none border-start">

      <div class="dropdown d-inline">
        <button class="btn bg-azure-lt  border-info rounded dropdown-toggle  " type="button" id="mostrar_tipos"
          data-bs-toggle="dropdown" aria-expanded="false">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-eye text-info p-0 m-0 mx-1"
            width="15" height="15" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
            stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
            <circle cx="12" cy="12" r="2"></circle>
            <path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7">
            </path>
          </svg>
        </button>
        <ul class="dropdown-menu" aria-labelledby="mostrar_tipos">
          @foreach ($tipos as $tipo)
          <label class="dropdown-item font-sm text-uppercase">
            <input class="form-check-input m-0 me-2 sel_check_tipo form-sm " type="checkbox" id="input_sel_{{$tipo}}"
              checked value="{{$tipo}}"> {{$tipo}}
          </label>
          @endforeach
          <label class="dropdown-item font-sm  ">
            <input class="form-check-input m-0 me-2 sel_check_tipo_all form-sm " type="checkbox" id="input_sel_all" checked> Ver todos
          </label>
        </ul>
      </div>


      {{-- <div class=" d-inline btn btn-light btn_new_row" data-id="{{$proyecto->codigo}}"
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
      </div> --}}


    </div>

  </div>

</div>
</div>

<div class="col-12 mt-2">
  <div class="card ">
    <div class="card-body p-1">

      <table class="table table-sm table-hover table-bordered" id="table_contenido">
        @php 

   $visible_partida = 0; 
   $visible_subpartida = 0;
   $visible = 0;
 $traverse = function ($categories, $prefix = '<td></td>') use (&$traverse,$arr_class_tr,$tipologies,$tipologies_subcontrata,$arr_class_badge,$visible_partida,$visible_subpartida,$visible) {
  $acum_content='-';
        foreach ($categories as $category) { 

if(  
   $category->tipo_content == 'capitulo' OR
   $category->tipo_content == 'subcapitulo' OR
   $category->tipo_content == 'partida' OR
   $category->tipo_content == 'subpartida' )
   { 
   $acum_content = $category->canobj;
   if( $category->canobj == '0.00' ){
 $acum_visible = 0;
// dd($category,$category->canobj);
} else {
  $acum_visible = 1; 
}
     }    else {

      if( isset($acum_content) AND $acum_content == '0.00' ){
 $acum_visible = 0;
// dd($category,$category->canobj);
} else {
  $acum_visible = 1; 
}
     }
          @endphp 

          @if($category->tipo_content == 'descrip' && $category->codeproyect=='' && $category->nat=='' &&
          $category->unidad_type=='' && $category->canobj=='0' && $category->obj=='0' && $category->impobj=='0' &&
          $category->canpres=='0' && $category->pres=='0' && $category->imppres=='0')

          <tr class="{{$arr_class_tr[$category->tipo_content ?? 'descrip']}} tr_contenido"
            data-tipo="{{$category->tipo_content ?? 'item'}}">
            <td colspan="2"></td>
            <td colspan="8" class=" antialiased small">{!! nl2br($category->resumen) !!}</td>
            <td colspan="1"></td>
          </tr>


          @else


          <tr class=" {{$arr_class_tr[$category->tipo_content] ?? 'otros'}} tr_contenido"
            data-tipo="{{$category->tipo_content ?? 'item'}}">
            @if ($category->tipo_content == 'capitulo' || $category->tipo_content == 'subcapitulo')
            <td width="100" colspan="2">{{$category->codeproyect}}</td>
            @else
            <td width="20"></td>
            <td width="80">{{$category->codeproyect}}</td>
          @endif

            <td width="120" class=" ">
              <h5
                class="antialiased font-thin text-uppercase badge {{$arr_class_badge[$category->tipo_content] ?? '..'}}  w-100 text-left">
                {{$category->tipo_content}}
                @if($category->tipo_content=='capitulo' || $category->tipo_content=='subcapitulo' ||
                $category->tipo_content=='partida' || $category->tipo_content=='subpartida' )
                <div  class="d-inline btn_edit_row" data-id="{{$category->id}}" data-bs-toggle="modal"
                  data-bs-target="#modal-edit-row">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-pencil m-0 p-0 " width="8"
                    height="8" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <path d="M4 20h4l10.5 -10.5a1.5 1.5 0 0 0 -4 -4l-10.5 10.5v4"></path>
                    <line x1="13.5" y1="6.5" x2="17.5" y2="10.5"></line>
                  </svg></div> @endif
              </h5>
  
            </td>

  
            <td class=" antialiased">
              @if( $category->tipo_content == 'subpartida' )
                {{$category->tipo->name ?? ''}}
              @endif
                 </td>
            <td class="antialiased">{{$category->resumen}}</td>
            <td width="15">{{$category->unidad_type}}</td>
            <td width="40" class="text-end">{{$category->canobj}}</td>
            <td width="40" class="text-end">{{number_format($category->obj,2,',','.')}}</td>
            <td width="40" class="text-end">{{number_format($category->impobj,2,',','.')}}</td>
            <td width="40" class="text-end">{{$category->canpres }}</td>
            <td width="40" class="text-end">{{number_format($category->pres,2,',','.')}}</td>
            <td width="40" class="text-end">{{number_format($category->imppres,2,',','.')}}</td>

            <td width="120"> 
                @if(
                $category->tipo_content == 'capitulo' ||
                $category->tipo_content == 'subcapitulo' ||
                $category->tipo_content == 'partida' ||
                $category->tipo_content == 'subpartida'
                 ) 
             @if(isset($category->tipo) && $category->tipo->name=='Subcontrata') 
                {!! Form::select('tipology['.$category->id.']', $tipologies_subcontrata , $category->typology_code ?? null,
                ['class'=>'text-muted form-select form-select-sm sel_typ_capitulo','data-id'=>$category->id]) !!}
                
            @else
                {!! Form::select('tipology['.$category->id.']', $tipologies, $category->typology_code ?? null,
                ['class'=>'text-muted form-select form-select-sm sel_typ_capitulo','data-id'=>$category->id]) !!}
            @endif
                

                @endif

            </td>
          </tr>
          @endif 
      


          @if( ($category->tipo_content == 'partida' || $category->tipo_content == 'subpartida' )  && $category->descripcion !== null)
                  <tr class="descrip  tr_contenido"
                    data-tipo="descrip">
                    <td colspan="2"></td>
                    <td colspan="8" class=" antialiased small">{!! nl2br($category->descripcion->descripcion) !!}</td>
                    <td colspan="1"></td>
                  </tr>
          @endif 
      
          



          @php
          $traverse($category->children, $prefix.'');
        }
        };
        $traverse($contenido_proyecto);
        @endphp
      </table>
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
<link href="{{ asset('assets/css/tabler-vendors.min.css')}}" rel="stylesheet" />
<link href="{{ asset('assets/css/datatables.min.css')}}" rel="stylesheet" />
@endpush

@push('js_scripts')


<script type="text/javascript">
  @foreach ($tipos as $tipo) 
    if(!localStorage.getItem("SEL_{{$tipo}}") ) { localStorage.setItem( 'SEL_{{$tipo}}', 'on'); }
    check_tipo_sel('{{$tipo}}');
  @endforeach

  if(!localStorage.getItem("all_tr_contenido") ) { localStorage.setItem( 'all_tr_contenido', 'on'); check_tipo_sel_all();}
  var cont_sel=0;
$('.sel_check_tipo').each(function(item){ 
 if($(this).prop( "checked") ==false){  cont_sel--;   }
   }); 
   $('#input_sel_all').prop( "checked", false );
   if (cont_sel == 0){$('#input_sel_all').prop( "checked", true ); }



  function check_tipo_sel(tipo){
 
 if(localStorage.getItem("SEL_"+tipo) == 'on') {
   $('tr[data-tipo="'+tipo+'"]').fadeIn(); 
   $('#input_sel_'+tipo).prop( "checked", true );
 } else {
   $('tr[data-tipo="'+tipo+'"]').fadeOut();
   $('#input_sel_'+tipo).prop( "checked", false );
 }
}

function check_tipo_sel_all(){
 
 if(localStorage.getItem("all_tr_contenido") == 'on') {
   $('.tr_contenido').fadeIn(); 
   $('#input_sel_all').prop( "checked", true );
   
 } else {
   $('.tr_contenido').fadeOut();
   $('#input_sel_all').prop( "checked", false );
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

$('.sel_check_tipo_all').on('change',function() {  
    if ($(this).is(':checked')) {
      var element = $('.tr_contenido').fadeIn(); 
    $('.sel_check_tipo').prop('checked','checked');
      localStorage.setItem( 'all_tr_contenido' , 'on');
   $('.sel_check_tipo').each(function(item){
     $(this).prop( "checked",true);
     localStorage.setItem( 'SEL_'+$(this).val(), 'on'); 
     });



    } else {
      var element = $('.tr_contenido').fadeOut(); 
    $('.sel_check_tipo').prop('checked',null);
      localStorage.setItem( 'all_tr_contenido', 'off');
   $('.sel_check_tipo').each(function(item){
     $(this).prop( "checked",false);
     localStorage.setItem( 'SEL_'+$(this).val(), 'off'); 
     });

    }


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
        window.location.reload();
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
        
      },
      error: function (request, status, error) {
        console.log(request.responseText);
      }
    });
  
});
</script>
@endpush