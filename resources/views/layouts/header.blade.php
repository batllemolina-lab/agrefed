
<div class="mb-1">
    <header class="navbar navbar-expand-md navbar-light d-print-none shadow-sm" style="background: #ffffff">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="navbar-nav flex-row order-md-last">
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown"
                        aria-label="Open user menu"> 
                        <div class="d-none d-xl-block ps-2">
                            <div class="text-muted-lt"> {{ Auth::user()->name }} 
                                 <svg xmlns="http://www.w3.org/2000/svg" class="pt-1 icon icon-tabler icon-tabler-arrow-down-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <circle cx="12" cy="12" r="9"></circle>
                                <line x1="8" y1="12" x2="12" y2="16"></line>
                                <line x1="12" y1="8" x2="12" y2="16"></line>
                                <line x1="16" y1="12" x2="12" y2="16"></line>
                             </svg>
                            </div>

                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">

                        <a class="dropdown-item text-red" href="{{ route('logout') }}" onclick="event.preventDefault();
                                   document.getElementById('logout-form').submit();">
                                   <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-logout" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2"></path>
                                    <path d="M7 12h14l-3 -3m0 6l3 -3"></path>
                                 </svg>


                            Cerrar sesión
                        </a>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
            <div class="collapse navbar-collapse" id="navbar-menu">
                <div class="d-flex flex-column flex-md-row flex-fill align-items-stretch align-items-md-center">
                    <ul class="navbar-nav">
                      
                    <li class="navbar-nav pt-2">
                    <a href="{{ route('home') }}"> <img src="{{asset('images/logo_agefred.png')}}" height="35" class="" alt="Agefred"></a> 
                    </li>
                      
                        <li class="nav-item {{(request()->is('dashboard*')) ? 'active':''}}   mr-5">
                            <a class="nav-link" href="{{ route('home') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <!-- Download SVG icon from http://tabler-icons.io/i/home -->
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <polyline points="5 12 3 12 12 3 21 12 19 12" />
                                        <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" />
                                        <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
                                    </svg>
                                </span>
                                <span class="nav-link-title">
                                     
                                </span>
                            </a>
                        </li>
                        <li class="nav-item  {{(request()->is('projects*')) ? 'active':''}}">
                            <a class="nav-link" href="{{ route('projects.index',['estado'=>1])}}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-box-margin" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                        <path d="M8 8h8v8h-8z"></path>
                                        <path d="M4 4v.01"></path>
                                        <path d="M8 4v.01"></path>
                                        <path d="M12 4v.01"></path>
                                        <path d="M16 4v.01"></path>
                                        <path d="M20 4v.01"></path>
                                        <path d="M4 20v.01"></path>
                                        <path d="M8 20v.01"></path>
                                        <path d="M12 20v.01"></path>
                                        <path d="M16 20v.01"></path>
                                        <path d="M20 20v.01"></path>
                                        <path d="M20 16v.01"></path>
                                        <path d="M20 12v.01"></path>
                                        <path d="M20 8v.01"></path>
                                        <path d="M4 16v.01"></path>
                                        <path d="M4 12v.01"></path>
                                        <path d="M4 8v.01"></path>
                                     </svg>
                                </span>
                                <span class="nav-link-title">
                                    Proyectos
                                </span>
                            </a> 
                        </li> 
                        <li class="nav-item {{(request()->is('suppliers*')) ? 'active':''}}">
                            <a class="nav-link" href="{{ route('suppliers.index')}}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block"> 
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path
                                            d="M6 4h11a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-11a1 1 0 0 1 -1 -1v-14a1 1 0 0 1 1 -1m3 0v18" />
                                        <line x1="13" y1="8" x2="15" y2="8" />
                                        <line x1="13" y1="12" x2="15" y2="12" />
                                    </svg>
                                </span>
                                <span class="nav-link-title">
                                    Proveedores
                                </span>
                            </a>
                        </li>
                        <li class="nav-item {{(request()->is('technicians*')) ? 'active':''}}">
                      
                        </li>
                        <li class="nav-item dropdown {{(request()->is('divisions*')) ? 'active':''}}">
                            <a class="nav-link dropdown-toggle" href="#Projects" data-bs-toggle="dropdown" role="button"
                                aria-expanded="false">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <!-- Download SVG icon from http://tabler-icons.io/i/star -->
                                    <!-- Download SVG icon from http://tabler-icons.io/i/tools -->
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M3 21h4l13 -13a1.5 1.5 0 0 0 -4 -4l-13 13v4" />
                                        <line x1="14.5" y1="5.5" x2="18.5" y2="9.5" />
                                        <polyline points="12 8 7 3 3 7 8 12" />
                                        <line x1="7" y1="8" x2="5.5" y2="9.5" />
                                        <polyline points="16 12 21 17 17 21 12 16" />
                                        <line x1="16" y1="17" x2="14.5" y2="18.5" />
                                    </svg>
                                </span>
                                <span class="nav-link-title">
                                    Configuración
                                </span>
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('typologies.index')}}">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <!-- Download SVG icon from http://tabler-icons.io/i/star -->
                                        <!-- Download SVG icon from http://tabler-icons.io/i/tools -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M3 21h4l13 -13a1.5 1.5 0 0 0 -4 -4l-13 13v4" />
                                            <line x1="14.5" y1="5.5" x2="18.5" y2="9.5" />
                                            <polyline points="12 8 7 3 3 7 8 12" />
                                            <line x1="7" y1="8" x2="5.5" y2="9.5" />
                                            <polyline points="16 12 21 17 17 21 12 16" />
                                            <line x1="16" y1="17" x2="14.5" y2="18.5" />
                                        </svg>
                                    </span>
                                    <span class="nav-link-title">
                                        Tipologías
                                    </span>
                                </a>
                               
                               
                               
                                <a class="dropdown-item" href="{{ route('divisions.index')}}">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <!-- Download SVG icon from http://tabler-icons.io/i/star -->
                                        <!-- Download SVG icon from http://tabler-icons.io/i/tool -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M7 10h3v-3l-3.5 -3.5a6 6 0 0 1 8 8l6 6a2 2 0 0 1 -3 3l-6 -6a6 6 0 0 1 -8 -8l3.5 3.5" />
                                        </svg>
                                    </span>
                                    <span> Divisiones</span> 
                                </a>
                                <a class="dropdown-item" href="{{ route('technicals.index')}}">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <!-- Download SVG icon from http://tabler-icons.io/i/star -->
                                        <!-- Download SVG icon from http://tabler-icons.io/i/tool -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M7 10h3v-3l-3.5 -3.5a6 6 0 0 1 8 8l6 6a2 2 0 0 1 -3 3l-6 -6a6 6 0 0 1 -8 -8l3.5 3.5" />
                                        </svg>
                                    </span>
                                    <span class="nav-link-title">
                                        Técnicos
                                    </span>
                                </a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>
</div>
 