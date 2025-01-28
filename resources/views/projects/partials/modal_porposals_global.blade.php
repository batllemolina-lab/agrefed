<div class="row p-3">

    <div class="col-8">
        <p class="h4">Propuestas globales enviadas por los proveedores</p>
    </div>

    <div class="col">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

    </div>

    <hr>


    <table class="table table-sm">

        <thead>
            <th>Fecha Enviado</th>
            <th>Proveedor</th>
            <th>Documento</th>
            <th>Comentarios</th>
            <th></td>
        </thead>


@foreach ($gproposals as $gproposal)

        <tr>
            <td>{{\Carbon\Carbon::parse($gproposal->filled_at)->format('dMy H:i')}}</td>
            <td>{{$gproposal->supplier->name}}</td>
            <td><a href="{{route('download_file',$gproposal->file_url)}}" target="_blank"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-paperclip small" width="15"
                height="15" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h14v14H0z" fill="none"></path>
                <path d="M15 7l-6.5 6.5a1.5 1.5 0 0 0 3 3l6.5 -6.5a3 3 0 0 0 -6 -6l-6.5 6.5a4.5 4.5 0 0 0 9 9l6.5 -6.5">
                </path>
              </svg> Documento</a></td>
            <td class="small text-muted">{{$gproposal->comment}}</td>
            <td><label class="form-check form-switch">
                <input class="form-check-input check_revisado" data-id ="{{$gproposal->id}}" type="checkbox" name="completed" @if($gproposal->completed_by !== null) checked @endif>
                <span class="form-check-label"> Revisado</span>
              </label></td>
        </tr>

        @endforeach

    </table>
</div>



<script type="text/javascript">

$('.check_revisado').on('click', function() {

var id_prop= $(this).attr('data-id');
$.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}});
$.ajax({
    url:'{{route('projects.view_proposal_global_action')}}',
    type:'POST',
    data:{ 'id_prop':id_prop, 'prjSel':'{{$proyecto->codigo}}',
  '_token':  $('#token').val()
},beforeSend: function() {
},
  success:function(response){

        },
  error: function (request, status, error) {
          console.log(request.responseText);
        }
});

});



</script>