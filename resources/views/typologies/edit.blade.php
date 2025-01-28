@extends('layouts.app')

@section('content')
    <div class="row justify-content-center mt-5">
        <div class="col-1"></div>
        <div class="col-6">
            <div class="card">
                <div class="card-header mb-3 bg-lime-lt">
                    <h3 class="col-10 card-title">Modificar Tipología</h3>
                </div>
                <div class="card-body">
                    {!! Form::model($typology, ['route' => ['typologies.update', $typology->id], 'method' => 'PUT']) !!}

                    @include('typologies.partials.form')

                    {!! Form::close() !!}

                </div>
            </div>
        </div>
    </div>
@endsection

@push('js_scripts')
    <script src="{{ asset('assets/js/jquery-ui.js') }}"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('#formTable #sortThis').sortable({

                handle: '.handle',
                placeholder: " bg-lime-lt text-white",
                update: function(event, ui) {
                    $(this).children().each(function(index) {
                        if ($(this).attr('data-position') != (index + 1)) {
                            $(this).attr('data-position', (index + 1)).addClass('updated');
                        }
                    });

                    saveNewPositions();
                }

            });
        });


        function saveNewPositions() {
            var positions = [];
            $('.updated').each(function() {
                positions.push([$(this).attr('data-index'), $(this).attr('data-position'), $(this).attr(
                    'data-typology'), $(this).attr('data-supplier')]);
                $(this).removeClass('updated');
            });
            console.log(positions);

            $.ajax({
                url: '{{ route('typologies.order_supplier') }}',
                method: 'POST',
                dataType: 'json',
                data: {
                    updated: 1,
                    positions: positions,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    // window.location.reload();
                    console.log(response);

                },
                error: function(data, textStatus, errorThrown) {
                    console.log(data);
                },
            });
        }
    </script>
@endpush
