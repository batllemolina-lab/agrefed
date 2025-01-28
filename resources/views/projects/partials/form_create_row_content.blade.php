<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> 


{!!Form::open(['route'=>'projects.create_row_contenido_action' , 
'method'=> 'PUT']) !!}
{!! Form::hidden('proyectocontent', $proyecto->codigo ) !!} 
<div class="modal-body text-center py-4">
              
              <h3>Nueva línea: </h3> 
 
              <div class="row pb-3">
 
                <div class="col-lg-6 pb-3 text-start">
                {{Form::label('codigo','Código',['class'=>'form-label'])}}
                {{Form::text('codigo', null,['class'=>'form-control','required'=>'required'])}}
                </div>

                <div class="col-lg-6 pb-3 text-start">
                {{Form::label('tipo_contenido_sel','Tipo de contenido',['class'=>'form-label'])}}
                {!! Form::select('tipo_contenido_sel',$arr_class_tipos,  null, ['class'=>'form-select']) !!}
                </div>
 

 
                <div class="col-lg-12 pb-3 text-start">
                    {{Form::label('resumen','Contenido',['class'=>'form-label'])}}
                    {{Form::textarea('resumen', null,['class'=>'form-control','required'=>'required'])}}
                    </div>

 
                    <div class="col-lg-12 pb-3 text-start">
                        {{Form::label('unidades','unidades',['class'=>'form-label'])}}
                        {{Form::text('unidades', null,['class'=>'form-control','required'=>'required'])}}
                    </div>



                    <div class="col-lg-6 pb-3 text-start">
                        {{Form::label('canobj','canobj',['class'=>'form-label'])}}
                        {{Form::text('canobj', null,['class'=>'form-control','required'=>'required'])}}
                    </div>

                    <div class="col-lg-6 pb-3 text-start">
                        {{Form::label('obj','obj',['class'=>'form-label'])}}
                        {{Form::text('obj', null,['class'=>'form-control','required'=>'required'])}}
                    </div>
    





                    <div class="col-lg-6 pb-3 text-start">
                        {{Form::label('impobj','impobj',['class'=>'form-label'])}}
                        {{Form::text('impobj', null,['class'=>'form-control','required'=>'required'])}}
                    </div>

                    <div class="col-lg-6 pb-3 text-start">
                        {{Form::label('canpres','canpres',['class'=>'form-label'])}}
                        {{Form::text('canpres', null,['class'=>'form-control','required'=>'required'])}}
                    </div>
    

 
                    <div class="col-lg-6 pb-3 text-start">
                        {{Form::label('pres','pres',['class'=>'form-label'])}}
                        {{Form::text('pres', null,['class'=>'form-control','required'=>'required'])}}
                    </div>

                    <div class="col-lg-6 pb-3 text-start">
                        {{Form::label('imppres','imppres',['class'=>'form-label'])}}
                        {{Form::text('imppres', null,['class'=>'form-control','required'=>'required'])}}
                    </div>
    


                <div class="col-lg-12 pb-3 text-start">
                    {{Form::label('tipologies','Tipo de contenido',['class'=>'form-label'])}}
                    {!! Form::select('tipologies',$tipologies,  null, ['class'=>'form-select']) !!}
                    </div>
     

                    


            </div>

          </div>
          <div class="modal-footer">
              <div class="w-100">
                  <div class="row">
                      <div class="col">
                          
                        <a href="#" class="btn btn-white w-100" data-bs-dismiss="modal">
                              Cancelar
                          </a></div>
                      <div class="col">
                          <button type="submit" href="" id="" class="btn btn-success w-100" >
                              Crear
                          </button>
                        </div>
                  </div>
              </div>
          </div>

      {{-- {!! Form::close() !!} --}}