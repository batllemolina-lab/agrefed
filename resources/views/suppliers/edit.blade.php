@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-1"></div>
    <div class="col-10">
        <div class="card">
            <div class="card-header mb-3 bg-lime-lt">
                <h3 class="col-10 card-title">Modificar Proveedor</h3>
            </div>
            <div class="card-body">
                {!!Form::model($supplier,['route'=>['suppliers.update',$supplier->id],
                'method'=> 'PUT']) !!}

                @include('suppliers.partials.form')

                {!!Form::close()!!}
            </div>
        </div>
    </div>
</div>
@endsection

@push('css_scripts')
<link href="{{ asset('assets/css/select2.min.css')}}" rel="stylesheet" />
@endpush

@push('js_scripts')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="{{ asset('assets/js/select2.min.js')}}"></script>
<script type="text/javascript">
    $(document).ready(function () {
        $('#typology_id').select2();
    });
</script>