    <header class="header_section fixed-top bg-dark">
        <div class="container">
            <nav class="navbar navbar-expand-lg custom_nav-container">
                <a class="navbar-brand" href="#">
                    <span>
                        <img src="{{ asset('img/qmam-logo.png') }}" alt="Logo-qmam" class="img-fluid" style="width: 150px;">
                    </span>
                </a>

                <button class="navbar-toggler" type="button" data-toggle="collapse"
                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class=""> </span>
                </button>

                <div class="collapse navbar-collapse fixed" id="navbarSupportedContent">
                    <ul class="navbar-nav  mx-auto ">
                        <li class="nav-item {{ request()->is('home') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('home') }}">Home <span
                                    class="sr-only">(current)</span></a>
                        </li>
                        @if (!empty(session('table') && session('table') != null))
                            <li class="nav-item {{ request()->is('menu') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('menu') }}">Menu</a>
                            </li>
                        @endif
                        {{-- <li class="nav-item {{ request()->is('cart') ? 'active' : '' }}">
                            <a class="nav-link" href="about.html">About</a>
                        </li> --}}

                    </ul>
                    <div class="user_option">
                        @if (!empty(session('table')) && session('table') != null)
                            <ul class="navbar-nav mx-auto">
                                <li class="nav-item {{ request()->is('cart') ? 'active' : '' }}">
                                    <a class="cart_link position-relative {{ request()->is('cart') ? 'active' : '' }}"
                                        href="{{ route('cart') }}">

                                        <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                            viewBox="0 0 456.029 456.029"
                                            style="enable-background:new 0 0 456.029 456.029;" xml:space="preserve">

                                            <g>
                                                <path d="M345.6,338.862c-29.184,0-53.248,23.552-53.248,53.248c0,29.184,23.552,53.248,53.248,53.248
                c29.184,0,53.248-23.552,53.248-53.248C398.336,362.926,374.784,338.862,345.6,338.862z" />
                                            </g>

                                            <g>
                                                <path d="M439.296,84.91c-1.024,0-2.56-0.512-4.096-0.512H112.64l-5.12-34.304C104.448,27.566,84.992,10.67,61.952,10.67H20.48
                C9.216,10.67,0,19.886,0,31.15c0,11.264,9.216,20.48,20.48,20.48h41.472c2.56,0,4.608,2.048,5.12,4.608l31.744,216.064
                c4.096,27.136,27.648,47.616,55.296,47.616h212.992c26.624,0,49.664-18.944,55.296-45.056l33.28-166.4
                C457.728,97.71,450.56,86.958,439.296,84.91z" />
                                            </g>

                                            <g>
                                                <path d="M215.04,389.55c-1.024-28.16-24.576-50.688-52.736-50.688c-29.696,1.536-52.224,26.112-51.2,55.296
                c1.024,28.16,24.064,50.688,52.224,50.688h1.024C193.536,443.31,216.576,418.734,215.04,389.55z" />
                                            </g>

                                        </svg>

                                        <span id="cart-count" class="badge badge-danger position-absolute"
                                            style="top:-8px; right:-10px; font-size:10px;">
                                            {{ collect(session('cart', []))->sum('qty') }}
                                        </span>

                                    </a>
                                </li>
                            </ul>
                        @endif


                    </div>
                </div>
            </nav>
        </div>
    </header>
