@extends('layouts.app')
@section('content')
<div class="container">
  <!-- Page title -->
  <div class="page-header d-print-none">
    <div class="row align-items-center">
      <div class="col">
        <h1>
          Contenido del Proyecto: <u>{{$proyecto->project_name}}</u>
        </h1>
      </div>
      <div class="col-auto ms-auto d-print-none">
        <div class="btn-list">

        </div>
      </div>
    </div>
  </div>
</div>





<div class="container">
  <div class="col-12 mt-2">
    <div class="card ">
      <div class="card-body p-1">

        <div class="accordion" id="accordion-example">

        <table class="table table-sm">
 @foreach ($proyecto->capitulos as $capitulo)
  
           <tr class=" @if($capitulo->tipo_content=='capitulo') bg-blue  @endif  @if($capitulo->tipo_content=='subcapitulo') bg-azure-lt @endif">
                    <td>{{$capitulo->id}} </td>
                    <td> {{$capitulo->parent_id}}</td>
                    <td>{{$capitulo->codeproyect}}</td>
                    <td>{{$capitulo->tipo_content}} </td>
                    <td>{{$capitulo->nat}}</td>
                    <td>{{$capitulo->unidad_type}}</td>
                    <td>{{$capitulo->resumen}}</td>
                    <td>{{$capitulo->canobj}}</td>
                    <td>{{$capitulo->obj}}</td>
                    <td>{{$capitulo->impobj}}</td>
                    <td>{{$capitulo->canpres}}</td>
                    <td>{{$capitulo->pres}}</td>
                    <td>{{$capitulo->imppres}}</td>
                  </tr>

  
  
          @foreach ($capitulo->parents as $subcapitulo)
          @if($subcapitulo->tipo_content=='subcapitulo')
          <tr class=" bg-azure-lt ">
            <td>{{$subcapitulo->id}} </td>
            <td> {{$subcapitulo->parent_id}}</td>
            <td>{{$subcapitulo->codeproyect}}</td>
            <td>{{$subcapitulo->tipo_content}} </td>
            <td>{{$subcapitulo->nat}}</td>
            <td>{{$subcapitulo->unidad_type}}</td>
            <td>{{$subcapitulo->resumen}}</td>
            <td>{{$subcapitulo->canobj}}</td>
            <td>{{$subcapitulo->obj}}</td>
            <td>{{$subcapitulo->impobj}}</td>
            <td>{{$subcapitulo->canpres}}</td>
            <td>{{$subcapitulo->pres}}</td>
            <td>{{$subcapitulo->imppres}}</td>
          </tr>
          @endif
       {{--     @foreach ($subcapitulo->parents as $partida)
          <tr>
            <td>{{$partida->id}} </td>
            <td> {{$partida->parent_id}}</td>
            <td>{{$partida->codeproyect}}</td>
            <td>{{$partida->tipo_content}}</td>
            <td> {{$partida->nat}}</td>
            <td>{{$partida->unidad_type}}</td>
            <td>{{$partida->resumen}}</td>
            <td>{{$partida->canobj}}</td>
            <td>{{$partida->obj}}</td>
            <td>{{$partida->impobj}}</td>
            <td>{{$partida->canpres}}</td>
            <td>{{$partida->pres}}</td>
            <td>{{$partida->imppres}}</td>
          </tr>
         @foreach ($partida->parents as $subpartida)
          <tr>
            <td>{{$subpartida->id}} </td>
            <td> {{$subpartida->parent_id}}</td>
            <td>{{$subpartida->codeproyect}}</td>
            <td>{{$subpartida->tipo_content}}</td>
            <td> {{$subpartida->nat}}</td>
            <td>{{$subpartida->unidad_type}}</td>
            <td>{{$subpartida->resumen}}</td>
            <td>{{$subpartida->canobj}}</td>
            <td>{{$subpartida->obj}}</td>
            <td>{{$subpartida->impobj}}</td>
            <td>{{$subpartida->canpres}}</td>
            <td>{{$subpartida->pres}}</td>
            <td>{{$subpartida->imppres}}</td>
          </tr>
          @foreach ($subpartida->parents as $items)
          <tr>
            <td>{{$items->id}} </td>
            <td> {{$items->parent_id}}</td>
            <td>{{$items->codeproyect}}</td>
            <td>{{$items->tipo_content}} </td>
            <td>{{$items->nat}}</td>
            <td>{{$items->unidad_type}}</td>
            <td>{{$items->resumen}}</td>
            <td>{{$items->canobj}}</td>
            <td>{{$items->obj}}</td>
            <td>{{$items->impobj}}</td>
            <td>{{$items->canpres}}</td>
            <td>{{$items->pres}}</td>
            <td>{{$items->imppres}}</td>
          </tr>
          @endforeach


@endforeach
          @endforeach --}}

          @endforeach
        @endforeach


      </table>
      </div>
    </div>
  </div>

  @endsection