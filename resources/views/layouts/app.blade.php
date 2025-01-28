<!doctype html>
<html lang="es">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @csrf
    <title>{{ config('app.name', 'Laravel') }}</title>

    <link href="{{ asset('assets/css/tabler.min.css') }}" rel="stylesheet" />
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <link href="{{ asset('assets/css/custom.css') }}" rel="stylesheet">
    @stack('css_scripts')

</head>

<body>
    <div id="app">


        @auth
            @include('layouts.header')
        @endauth

        <main class=" ">

            @if (session('success'))
                <div class="alert alert-important alert-success alert-dismissible" role="alert">
                    <div class="d-flex">
                        <div>
                        </div>
                        <div>
                            <div class="text-white">{!! session('success') !!}</div>
                        </div>
                    </div>
                    <a class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="close"></a>

                </div>
            @endif
            @if (session('warning'))
                <div class="alert alert-important alert-warning alert-dismissible" role="alert">
                    <div class="d-flex">
                        <div>
                        </div>
                        <div>
                            <div class="text-white">{!! session('warning') !!}</div>
                        </div>
                    </div>
                    <a class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="close"></a>

                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-important alert-danger alert-dismissible" role="alert">
                    <div class="d-flex">
                        <div>
                        </div>
                        <div>
                            <div class="text-white">{!! session('error') !!}</div>
                        </div>
                    </div>
                    <a class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="close"></a>
                </div>
            @endif


            @yield('content')
        </main>
    </div>
    <script src="{{ asset('assets/js/tabler.min.js') }}" defer></script>
    {{-- <script src="{{ asset('assets/js/vendor.js') }}" defer></script> --}}
    <script src="{{ asset('assets/js/jquery.doubleScroll.js') }}" defer></script>




    @stack('js_scripts')


</body>

</html>
