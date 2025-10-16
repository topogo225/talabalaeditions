
    <div class="nk-header nk-header-fixed">
        <div class="container-fluid">
            <div class="nk-header-wrap">
                <div class="nk-header-logo ms-n1">
                    <div class="nk-sidebar-toggle"><button
                            class="btn btn-sm btn-icon btn-zoom sidebar-toggle d-sm-none"><em
                                class="icon ni ni-menu"></em></button><button
                            class="btn btn-md btn-icon btn-zoom sidebar-toggle d-none d-sm-inline-flex"><em
                                class="icon ni ni-menu"></em></button></div>
                    <div class="nk-navbar-toggle me-2"><button
                            class="btn btn-sm btn-icon btn-zoom navbar-toggle d-sm-none"><em
                                class="icon ni ni-menu-right"></em></button><button
                            class="btn btn-md btn-icon btn-zoom navbar-toggle d-none d-sm-inline-flex"><em
                                class="icon ni ni-menu-right"></em></button></div><a href="index.html"
                        class="logo-link">
                        <div class="logo-wrap"><svg class="logo-svg" viewBox="0 0 174 34" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                            </svg>
                        </div>
                    </a>
                </div>
                <nav class="nk-header-menu nk-navbar">

                </nav>
                <div class="nk-header-tools">
                    <ul class="nk-quick-nav ms-2">
                        @if (Auth::check())
                            <li class="dropdown">
                                    <a href="#" data-bs-toggle="dropdown">
                                        <div class="d-none d-sm-block ">
                                            <div class="dropdown-header">
                                                <h6 class="m-0"></h6>
                                                <span></span>
                                            </div>
                                            <div class="media media-circle">
                                                <img src="{{ asset('assets1/images/avatar/user.png') }}" alt=""
                                                    class="img-thumbnail">
                                            </div>
                                        </div>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-md">
                                        <div class="dropdown-content dropdown-content-x-lg py-3 border-bottom border-light">
                                        <div class="media-group">
                                            <div class="media media-xl media-middle media-circle"><img
                                                src="{{ asset('assets1/images/avatar/user.png') }}" alt="" class="img-thumbnail">
                                            </div>
                                            <div class="media-text">
                                                <div class="lead-text">{{ Auth::user()->name }}</div><span
                                                    class="sub-text">{{ Auth::user()->email }}</span>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="dropdown-content dropdown-content-x-lg py-3 border-bottom border-light">
                                            <div class="dropdown-content dropdown-content-x-lg py-3 border-bottom border-light">
                                                <ul class="link-list">
                                                    <li>
                                                        <a href="{{ route('logout_admin')}}" class="dropdown-item d-flex justify-content-between align-items-center ai-icon">
                                                            <div>
                                                                <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 0 24 24" width="20px" fill="#000000"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M12 6c1.1 0 2 .9 2 2s-.9 2-2 2-2-.9-2-2 .9-2 2-2m0 10c2.7 0 5.8 1.29 6 2H6c.23-.72 3.31-2 6-2m0-12C9.79 4 8 5.79 8 8s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm0 10c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                                                <span class="ms-2">Deconnexion</span>
                                                            </div>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                {{-- @endif --}}
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>

