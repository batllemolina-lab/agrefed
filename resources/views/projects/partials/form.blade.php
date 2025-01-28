<div class="row">
    <div class="col-lg-3 ">
        {{ Form::label('project_code', 'Código', ['class' => 'form-label']) }}
        {{ Form::text('project_code', $project->project_code ?? '', ['class' => 'form-control  ', 'required' => 'required', 'placeholder' => 'XX000000']) }}
        <br />
        <div class=" bg-yellow-lt border p-1 mt-2">
            {{ Form::label('kvalue', '% K obj =', ['class' => 'form-label']) }}
            {{ Form::number('kvalue', $project->kvalue ?? 0, ['class' => 'form-control text-dark', 'required' => 'required', 'min' => 0, 'max' => 100]) }}
        </div>
        <div class="p-1 mt-2">
            {{ Form::label('division_id', 'División', ['class' => 'form-label']) }}
            {{ Form::select('division_id', $divisions, $project->division_id ?? '', ['class' => 'form-control text-dark', 'required' => 'required', 'placeholder' => 'Selecciona una division']) }}
        </div>
    </div>

    <div class="col-lg-1"></div>

    <div class="col-lg-8">
        <div class="row pb-3">
            <div class="col-lg-12 pb-3">
                {{ Form::label('project_name', 'Nombre', ['class' => 'form-label']) }}
                {{ Form::text('project_name', $project->project_name ?? '', ['class' => 'form-control', 'required' => 'required']) }}
            </div>
            <div class="col-lg-8">
                {{ Form::label('company_name', 'Cliente', ['class' => 'form-label']) }}
                {{ Form::text('company_name', $project->company_name ?? ' ', ['class' => 'form-control', 'required' => 'required']) }}
            </div>
            <div class="col-lg-4 ">
                {{ Form::label('budget', 'Presupuesto total s/ IVA', ['class' => 'form-label']) }}
                {{ Form::text('budget', $project->budget ?? 0, ['class' => 'form-control', 'required' => 'required']) }}
            </div>
        </div>

        <div class="row pb-3">
            <div class=" col-lg-4">
                {{ Form::label('project_starts', 'Fecha inicio', ['class' => 'form-label']) }}
                {{ Form::date('project_starts', Carbon\Carbon::parse($project->project_starts ?? '')->format('Y-m-d') ?? '', ['class' => 'form-control', 'required' => 'required']) }}
            </div>
            <div class=" col-lg-4">
                {{ Form::label('project_ends', 'Fecha final', ['class' => 'form-label']) }}
                {{ Form::date('project_ends', Carbon\Carbon::parse($project->project_ends ?? '')->format('Y-m-d') ?? '', ['class' => 'form-control', 'required' => 'required']) }}
            </div>
            <div class=" col-lg-4">
                {{ Form::label('offer_expiration_date', 'Fecha límite de la oferta', ['class' => 'form-label']) }}
                {{ Form::date('offer_expiration_date', Carbon\Carbon::parse($project->offer_expiration_date ?? '')->format('Y-m-d') ?? '', ['class' => 'form-control', 'required' => 'required']) }}
            </div>
        </div>
    </div>
</div>

<div class="row py-3">
    <div class="col-lg-4">
        <h4 class="bg-lime-lt p-2 border-bottom text-center border-top">Tipo de contrato</h4>


        <div class="row py-3">
            <div class="col-lg-6">
                <label class="form-check">
                    <input class="form-check-input" type="checkbox" value="A medición" name="tipo_contrato[]"
                        @isset($project) @if ($project->attributes_slug()->contains('a-medicion'))  checked @endif @endisset>
                    <span class="form-check-label">A medición</span>
                </label>
                <label class="form-check">
                    <input class="form-check-input" type="checkbox" value="Precio cerrado" name="tipo_contrato[]"
                        @isset($project) @if ($project->attributes_slug()->contains('proyecto-y-construccion'))  checked @endif @endisset>
                    <span class="form-check-label">Precio cerrado</span>
                </label>
            </div>
            <div class="col-lg-6">

                <label class="form-check">
                    <input class="form-check-input" type="checkbox" value="Proyecto y construcción"
                        name="tipo_contrato[]"
                        @isset($project) @if ($project->attributes_slug()->contains('a-medicion'))  checked @endif @endisset>
                    <span class="form-check-label">Proyecto y construcción</span>
                </label>
                <label class="form-check">
                    <input class="form-check-input" type="checkbox" value="Administración" name="tipo_contrato[]"
                        @isset($project) @if ($project->attributes_slug()->contains('administracion'))  checked @endif @endisset>
                    <span class="form-check-label">Administración</span>
                </label>
            </div>
        </div>
    </div>



    <div class="col-lg-2">
        <h4 class="bg-lime-lt p-2 border-bottom text-center border-top">Tipo obra</h4>
        <label class="form-check">
            <input class="form-check-input" type="checkbox" value="Pública" name="tipo_obra[]"
                @isset($project) @if ($project->attributes_slug()->contains('publica'))  checked @endif @endisset>
            <span class="form-check-label">Pública</span>
        </label>
        <label class="form-check">
            <input class="form-check-input" type="checkbox" value="Privada" name="tipo_obra[]"
                @isset($project) @if ($project->attributes_slug()->contains('privada'))  checked @endif @endisset>
            <span class="form-check-label">Privada</span>
        </label>
        <label class="form-check">
            <input class="form-check-input" type="checkbox" value="UTE" name="tipo_obra[]"
                @isset($project) @if ($project->attributes_slug()->contains('ute'))  checked @endif @endisset>
            <span class="form-check-label">UTE</span>
        </label>
    </div>




    <div class="col-lg-6">
        <h4 class="bg-lime-lt p-2 border-bottom text-center border-top">Características</h4>
        <div class="row">

            <div class="col">
                <label class="form-check">
                    <input class="form-check-input" type="checkbox" value="Obra nueva" name="caracteristicas[]"
                        @isset($project) @if ($project->attributes_slug()->contains('obra-nueva'))  checked @endif
@endisset>
                    <span class="form-check-label">Obra nueva</span>
                </label>
                <label class="form-check">
                    <input class="form-check-input" type="checkbox" value="Reforma" name="caracteristicas[]"
                        @isset($project) @if ($project->attributes_slug()->contains('reforma'))  checked @endif
@endisset>
                    <span class="form-check-label">Reforma</span>
                </label>
                <label class="form-check">
                    <input class="form-check-input" type="checkbox" value="Mantenimiento" name="caracteristicas[]"
                        @isset($project) @if ($project->attributes_slug()->contains('mantenimiento'))  checked @endif
@endisset>
                    <span class="form-check-label">Mantenimiento</span>
                </label>

            </div>


            <div class="col">
                <label class="form-check">
                    <input class="form-check-input" type="checkbox" value="Integral" name="caracteristicas[]"
                        @isset($project) @if ($project->attributes_slug()->contains('integral'))  checked @endif
@endisset>
                    <span class="form-check-label">Integral</span>
                </label>
                <label class="form-check">
                    <input class="form-check-input" type="checkbox" value="Eléctrica" name="caracteristicas[]"
                        @isset($project) @if ($project->attributes_slug()->contains('electrica'))  checked @endif
@endisset>
                    <span class="form-check-label">Eléctrica</span>
                </label>
                <label class="form-check">
                    <input class="form-check-input" type="checkbox" value="Mecánica" name="caracteristicas[]"
                        @isset($project) @if ($project->attributes_slug()->contains('mecanica'))  checked @endif
@endisset>
                    <span class="form-check-label">Mecánica</span>
                </label>
            </div>

            <div class="col">
                <label class="form-check">
                    <input class="form-check-input" type="checkbox" value="Contratista principal"
                        name="caracteristicas[]"
                        @isset($project) @if ($project->attributes_slug()->contains('contratista-principal'))  checked @endif
@endisset>
                    <span class="form-check-label">Contratista principal</span>
                </label>
                <label class="form-check">
                    <input class="form-check-input" type="checkbox" value="Subcontratista" name="caracteristicas[]"
                        @isset($project) @if ($project->attributes_slug()->contains('subcontratista'))  checked @endif
@endisset>
                    <span class="form-check-label">Subcontratista</span>
                </label>
            </div>

        </div>

    </div>

</div>

<div class="row py-3">
    <div class="col-lg-3">
        <h4 class="bg-lime-lt p-2 border-bottom text-center border-top">Emails</h4>
        
        <div class="d-flex justify-content-center flex-column align-items-left">
                {{ Form::label('copy_emails', 'Emails para copia', ['class' => 'form-label']) }}
                {{ Form::text('copy_emails', $project->copy_emails ?? ' ', ['class' => 'form-control']) }}
        </div>
    </div>
</div>

{{-- <div class="row py-3">
    <div class="col-lg-4">
        {{Form::label('technical_id','Técnico asignado al proyecto',['class'=>'form-label'])}}
{{Form::select('technical_id',$technical,$project->technical_id ??  '',['placeholder'=>'Seleccionar un
        Técnico','class'=>'form-control','required'=>'required'])}}
<!-- TODO posar tecnics reals-->
</div>
<div class="col-lg-4">
    {{Form::label('division_id','División',['class'=>'form-label']) }}
    {{Form::select('division_id',$divisions,$project->division_id ??  '',['placeholder'=>'Seleccionar una División','class'=>'form-control',
        'required'=>'required'])}}
    <!--TODO posar divisions reals-->
</div>

</div> --}}


{{-- <div class="row py-3"> 
    <div class="col-lg-2  ">
        {{Form::label('contact_person','Nombre del responsable',['class'=>'form-label'])}}
{{Form::text('contact_person',$project->contact_person ??  '',['class'=>'form-control','required'=>'required'])}}
</div>
<div class="col-lg-4  ">
    {{Form::label('contact_email','E-mail de contacto',['class'=>'form-label'])}}
    {{Form::email('contact_email',$project->contact_email ??  '',['class'=>'form-control','required'=>'required'])}}
</div>
</div> --}}


{{-- <div class="row d-flex justify-content-center mt-2 border-top py-3">

    <div class="col-lg-3">
        {{Form::label('project_starts','Fecha inicio',['class'=>'form-label'])}}
        {{Form::date('project_starts',Carbon\Carbon::parse($project->project_starts ??  '')->format('Y-m-d') ??  '',['class'=>'form-control'])}}
    </div>


    <div class="col-lg-3">
        {{Form::label('project_ends','Fecha final',['class'=>'form-label'])}}
        {{Form::date('project_ends',Carbon\Carbon::parse($project->project_ends ??  '')->format('Y-m-d') ??  '',['class'=>'form-control'])}}
    </div>
 
    <div class="col-lg-3">
        {{Form::label('offer_expiration_date','Fecha límite de la oferta',['class'=>'form-label'])}}
        {{Form::date('offer_expiration_date',Carbon\Carbon::parse($project->offer_expiration_date ??  '')->format('Y-m-d') ??  '',['class'=>'form-control'])}}
    </div>

</div> --}}



<div class="row d-flex justify-content-center  border-top py-3">

    <h4 class="bg-lime-lt p-2 border-bottom text-center border-top">Archivos Importación</h4>
    <div class="col-lg-6">
        <h3 class="text-success">Contenido</h3>
        @if (isset($project) and $project->fecha_upload_excel() !== null)
            <div class="row d-flex justify-content-center  py-3">

                <div class="col-lg-12">

                    Contenido subido el {{ $project->fecha_upload_excel() }}
                    <br>
                    Se han subido {{ $project->capitulos->count() }} Capítulos con {{ $project->partidas->count() }}
                    Partidas.
                    <br><br>
                    {{-- <a href="{{route('projects.gestion_proyecto_tree',$project->codigo)}}" class="btn border-primary text-primary btn-icon mx-2 "> Ver contenido</a> --}}
                    {{-- <a href="{{route('projects.revision.contenido',$project->codigo)}}" class="btn border-warning text-warning  mx-2 mt-2 ">  <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-refresh" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="orange" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4"></path>
                <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4"></path>
            </svg> Volcar datos excel subido</a> --}}

                </div>


            </div>
        @else
            <div class="col-lg-12">
                <h2>Importar contenido <small class="font-weight-normal">(.xlsx modificado)</small></h2>
                <label class="form-label text-primary" for="excelpresto">Archivo .xlsx modificado</label>
                <input type="file" class="form-control" name="excelpresto" id="excelpresto" />
            </div>
        @endif

    </div>



    <div class="col-lg-6">

        <h3 class="text-success">Descripciones</h3>
        @if (isset($project) and $project->historico_descrip() !== null)
            <p> Descripciones subidas el {{ $project->fecha_upload_excel_descrip() }}</p>

            <h4>Importar más descripciones <small class="font-weight-normal">(.xlsx completo)</small></h4>
            <label class="form-label text-primary" for="excelcompleto">Archivo .xlsx completo</label>
            <input type="file" class="form-control" name="excelcompleto" id="excelcompleto" />
        @else
            <h2>Importar descripciones <small class="font-weight-normal">(.xlsx completo)</small></h2>
            <label class="form-label text-primary" for="excelcompleto">Archivo .xlsx completo</label>
            <input type="file" class="form-control" name="excelcompleto" id="excelcompleto" />
        @endif



    </div>


</div>




<div class=" border-top p-2 d-flex justify-content-between">
    <a href="{{ route('projects.index', ['estado' => 1]) }}" class="btn btn-outline-danger">Cancelar</a>
    {{ Form::submit('Confirmar', ['class' => 'btn btn-md btn-success']) }}
</div>

</div>
