 
<div class="row d-flex justify-content-center mt-5 border-top py-3">
    
    <div class="col-lg-6">
<div class="form-label">Archivo XLSX MODIFICADO</div>
<input type="file" class="form-control"  name="excel_modificado"/>
{{-- <input type="file" class="form-control"  name="excelpresto"/> --}}
    </div>
</div>
 
<div class=" border-top   pt-2 mt-5 d-flex justify-content-between">
        <a href="{{ route('projects.index',['estado'=>1])}}" class="btn btn-outline-danger">Cancelar</a>
        {{ Form::submit('Continuar',['class'=>'btn btn-md btn-success']) }}
</div>

    
</div>