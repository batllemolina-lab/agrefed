<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> 


{!! Form::model($proyecto_contenido,['route'=>['projects.attach_file_action'], 'method'=> 'PUT','files'=>'true']) !!}
{!! Form::hidden('proyectocontent', $proyecto_contenido->id ) !!}
{!! Form::hidden('proyectocontentcode', $proyecto_contenido->proyecto->codigo)!!}
<div class="modal-body text-center py-4">
              
    <h3>Adjuntar archivo para las propuestas de:</h3> 
    <h5>{{$proyecto_contenido->project_code}}</h5>
    <p> {{$proyecto_contenido->resumen}}</p> 
 
    <input type="file" class="form-control"  class="form-control" data-id="id" name="file_url_attach"> 
</div>
          <div class="modal-footer">
              <div class="w-100">
                  <div class="row">
                        <div class="col"> 
                        <a href="#" class="btn btn-white w-100" data-bs-dismiss="modal">
                              Cancelar
                          </a>
                        </div>
                        <div class="col">
                          <button type="submit" href="" id="" class="btn btn-success w-100" >
                              Adjuntar
                          </button>
                        </div>
                  </div>
              </div>
          </div>

      {!! Form::close() !!}