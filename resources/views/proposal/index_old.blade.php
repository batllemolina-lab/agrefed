<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{csrf_token()}}"> 
    @csrf

    <meta name="robots" content="noindex" />
    <meta name="googlebot" content="noindex" />
    <title>{{$proyecto->project_name}}</title>
    <link href="{{ asset('assets/css/tabler.min.css') }}" rel="stylesheet" />
 
<link href="{{ asset('assets/css/tabler.min.css') }}" rel="stylesheet" />
<link href="{{ asset('assets/css/tabler-vendors.min.css')}}" rel="stylesheet" />
<link href="{{ asset('assets/css/datatables.min.css')}}" rel="stylesheet" />
<script src="{{ asset('assets/admin/js/custom.js') }}" defer></script>
<script src="{{ asset('assets/js/tabler.min.js') }}" defer></script>

</head>
<div class="page-header sticky-top bg-white shadow-sm py-3  px-2 mt-0">
  <div class="row align-items-center">

    <div class="col lh-sm ">
      {{-- <h5 class="text-muted fw-thin  lh-sm ">Contenidos del proyecto</h5> --}}
      <h1 class="d-inline lh-sm antialiased fw-bolder "> {{$proyecto->project_name}} </h1>
    </div>
  </div>
</div>

<div class="col-12 mt-2">
  <div class="card ">
    <div class="card-body p-1">


      <table class="table table-sm table-hover table-bordered" id="table_contenido">
        @php
        $traverse = function ($categories, $prefix = '<td></td>') use
        (&$traverse,$arr_class_tr,$tipologies,$arr_class_badge,$partidas_childs,$proposals) {


          
        foreach ($categories as $category) {
        @endphp

        @if($category->tipo_content == 'descrip' && $category->codeproyect=='' && $category->nat=='' &&
        $category->unidad_type=='' && $category->canobj=='0' && $category->obj=='0' && $category->impobj=='0' &&
        $category->canpres=='0' && $category->pres=='0' && $category->imppres=='0')

        <tr class="{{$arr_class_tr[$category->tipo_content ?? 'descrip']}}"
          data-tipo="{{$category->tipo_content ?? 'item'}}">
          <td colspan="2"></td>
          <td colspan="8" class=" antialiased small">{!! nl2br($category->resumen) !!}</td>
          <td colspan="1"></td>
        </tr>
        @else

        @if(
        $category->tipo_content != 'capitulo' &&
        $category->tipo_content != 'subcapitulo'
        )
        <tr class=" {{$arr_class_tr[$category->tipo_content] ?? 'otros'}} "
          data-tipo="{{$category->tipo_content ?? 'item'}}">
          @if ($category->tipo_content == 'capitulo' || $category->tipo_content == 'subcapitulo')
          <td width="100" colspan="2">{{$category->codeproyect}}</td>
          @else
          <td width="20"></td>
          <td width="80">{{$category->codeproyect}}</td>
          @endif

          <td width="120" class=" ">
            <h5
              class="antialiased font-thin text-uppercase badge {{$arr_class_badge[$category->tipo_content]}}  w-100 text-left">
              {{$category->tipo_content}}

            </h5>
          </td>

          {{-- <td width="40">{{$category->nat}}</td> --}}
          <td class=" antialiased">{{$category->resumen}}</td>
          


        </tr>
        @php
        foreach ($partidas_childs as $key =>$partida_child){
        foreach ($partida_child as $child){
        @endphp
        @if($category->id ==$key && $child->tipo_content !='material' && $child->tipo_content !='totales' && $child->tipo_content !='mano-obra' && $child->tipo_content !='altres'&& $child->tipo_content !='maquinaria')
        <tr class=" {{$arr_class_tr[$child->tipo_content] ?? 'otros'}} " data-tipo="{{$child->tipo_content ?? 'item'}}">
          @if ($child->tipo_content == 'capitulo' || $child->tipo_content == 'subcapitulo')
          <td width="100" colspan="2">{{$child->codeproyect}}</td>
          @else
          <td width="20"></td>
          <td width="80">{{$child->codeproyect}}</td>
          @endif

          <td width="120" class=" ">
            <h5
              class="antialiased font-thin text-uppercase badge {{$arr_class_badge[$child->tipo_content]}}  w-100 text-left">
              {{$child->tipo_content}}

            </h5>
          </td>

          {{-- <td width="40">{{$child->nat}}</td> --}}
          <td class=" antialiased">{{$child->resumen}}</td>
          


        </tr>
        @endif
        @php
        }

        }

        foreach ($proposals as $proposal ){


        @endphp
        @if ($category->id ==$proposal->partida_id)
        {{ Form::open(['route' => 'proposal.store','files'=>true]) }}


        <tr style="border-bottom: none !important">
          <td style="border-right: none !important;border-bottom: none !important" width="380" colspan="3"><input
              type="file" class="form-control" data-id="id" name="file_url"></td>
          <td style="border-left: none !important;text-align: right;border-bottom: none !important" colspan="8"><label
              for="total">Total
              Partida:</label>
            <input type="text" name="total" data-id="id" placeholder="€"></td>
        </tr>

        <tr style="border-top: none !important;border-bottom: none !important">
          <td colspan="11"><label class="form-label" for="coment">Comentario</label>
            <textarea class="form-control" name="comment"></textarea></td>
          <input type="hidden" name="proposal_code" value="{{$proposal->proposal_code}}">
          <input type="hidden" name="id" value="{{$proposal->id}}">
        </tr>
        <tr style="border-top: none !important;text-align: right">
          <td colspan="11">
            {{ Form::submit('Guardar',['class'=>'btn btn-success save_proposal_id']) }}</td>
        </tr>
        {{ Form::close() }}






        @endif
        @php
        }

        @endphp
        @endif
        @endif
        @php
        $traverse($category->children, $prefix.'<td></td>');


        }
        };
        $traverse($contenido_proyecto);
        @endphp
      </table>
    </div>
  </div>
</div>

 
</html>

{{-- 
 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script type="text/javascript">
 
  @foreach ($tipos as $tipo) 
if(!localStorage.getItem("SEL_{{$tipo}}") ) { localStorage.setItem( 'SEL_{{$tipo}}', 'on'); }
check_tipo_sel('{{$tipo}}');
 @endforeach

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
--}}