<!-- Header -->
<header class="site-header mo-left header style-1">
    <!-- Main Header -->
    <div class="header-info-bar">
        <div class="container clearfix">
            <!-- Website Logo -->
            <div class="logo-header logo-dark">
                <a href="{{ route('front') }}"><img src="{{ asset('assets/images/logo_tabala.png') }}" alt="logo"></a>
            </div>
            {{-- Accueil --}}

            <!-- EXTRA NAV -->
            <div class="extra-nav">
                <div class="extra-cell">
                    <ul class="navbar-nav header-right">
                        <li class="nav-item">
                            @if (Auth::check())
                                <li class="nav-item dropdown profile-dropdown  ms-4">
                                    <a class="nav-link" href="javascript:void(0);" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <div class="profile-info">
                                            {{ Auth::user()->name }}
                                        </div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                                            <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                                            <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                                        </svg>
                                    </a>
                                    <div class="dropdown-menu py-0 dropdown-menu-end">
                                        <div class="dropdown-header">
                                            <h6 class="m-0">{{ Auth::user()->name }}</h6>
                                            <span>{{ Auth::user()->email }}</span>
                                        </div>
                                        <div class="dropdown-body">
                                            <a href="{{ route('logout_front')}}" class="dropdown-item d-flex justify-content-between align-items-center ai-icon">
                                                <div>
                                                    <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 0 24 24" width="20px" fill="#000000"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M12 6c1.1 0 2 .9 2 2s-.9 2-2 2-2-.9-2-2 .9-2 2-2m0 10c2.7 0 5.8 1.29 6 2H6c.23-.72 3.31-2 6-2m0-12C9.79 4 8 5.79 8 8s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm0 10c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                                    <span class="ms-2">Deconnexion</span>
                                                </div>
                                            </a>
                                        </div>

                                    </div>
                                </li>
                                @else
                                <li class="nav-item dropdown profile-dropdown  ms-4">
                                    <a class="nav-link" href="javascript:void(0);" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                                            <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                                            <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                                        </svg>
                                    </a>
                                    <div class="dropdown-menu py-0 dropdown-menu-end">
                                        <div class="dropdown-body">
                                            <a data-bs-toggle="modal" data-bs-target="#login" class="dropdown-item d-flex justify-content-between align-items-center ai-icon">
                                                Connexion
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            @endif
                        </li>

                        {{-- <li class="nav-item">
                           <a href="nav-link" href="wishlist.html">
                                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                                    <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                                    <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                                </svg>

                            </a>

                        </li> --}}
                    </ul>
                </div>
            </div>

            <!-- header search nav -->
            <div class="header-search-nav">

                <form class="header-item-search" method="GET" action="" >
                    @csrf
                    <div class="input-group search-input">
                        <input type="text" value="{{ request()->input('search') }}" class="form-control" aria-label="Text input with dropdown button" placeholder="Recherche par titre , auteur, collection, éditeur...">
                        <button class="btn bg-blue" type="submit"><i class="flaticon-loupe"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Main Header End -->

    <!-- Main Header -->
    <div class="sticky-header main-bar-wraper navbar-expand-lg">
        <div class="main-bar clearfix">
            <div class="container clearfix">
                <!-- Website Logo -->
                <div class="logo-header logo-dark">
                    <a href="{{ route('front') }}"><img src="{{ asset('assets/images/logo_tabala.png') }}" alt="logo"></a>
                </div>

                <!-- Nav Toggle Button -->
                <button class="navbar-toggler collapsed navicon justify-content-end" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>


                <!-- Main Nav -->
                <div class="header-nav navbar-collapse collapse justify-content-start" id="navbarNavDropdown">
                    <div class="logo-header logo-dark">
                        <a href="{{ route('front') }}">
                            <img src="images/logo tabala.tif" alt="">
                        </a>
                    </div>
                    <form class="search-input">
                        <div class="input-group">
                            <input type="text" class="form-control" aria-label="Text input with dropdown button" placeholder="Recherche par titre , auteur, collection, éditeur...">
                            <button class="btn" type="button"><i class="flaticon-loupe"></i></button>
                        </div>
                    </form>
                    <ul class="nav navbar-nav corenav">
                        <li class="sub-menu-down"><a href="{{ route('front') }}">
                            <span><img src="https://cdn-icons-png.flaticon.com/128/7968/7968777.png" data-src="https://cdn-icons-png.flaticon.com/128/7968/7968777.png" alt="maison " title="maison " width="30" height="30" class="lzy lazyload--done" ></span></a>
                        </li>
                        <li><a href="{{ route('description') }}" ><span> Qui sommes-nous?</span></a></li>

                        {{-- <li><a href="#">Pages</a>
                            <div class="megamenu">
                              <ul class="single-mega cn-col-4">
                                <li><a href="apland-barisal.html">Apland - Barisal</a></li>
                                <li><a href="apland-chattagram.html">Apland - Chattagram</a></li>
                                <li><a href="apland-dhaka.html">Apland - Dhaka</a></li>
                                <li><a href="apland-khulna.html">Apland - Khulna</a></li>
                                <li><a href="apland-mymensingh.html">Apland - Mymensingh</a></li>
                                <li><a href="apland-rajshahi.html">Apland - Rajshahi</a></li>
                                <li><a href="apland-rangpur.html">Apland - Rangpur</a></li>
                                <li><a href="apland-sylhet.html">Apland - Sylhet</a></li>
                              </ul>
                              <ul class="single-mega cn-col-4">
                                <li><a href="about-us.html">About Us</a></li>
                                <li><a href="pricing-plan.html">Pricing Plan</a></li>
                                <li><a href="client-reviews.html">Client Reviews</a></li>
                                <li><a href="faq.html">FAQ</a></li>
                                <li><a href="contact.html">Contact</a></li>
                                <li><a href="register.html">Register</a></li>
                                <li><a href="login.html">Login</a></li>
                                <li><a href="coming-soon.html">Coming Soon</a></li>
                              </ul>
                              <ul class="single-mega cn-col-4">
                                <li><a href="forget-password.html">Forget Password</a></li>
                                <li><a href="newsletter.html">Newsletter</a></li>
                                <li><a href="download.html">Download</a></li>
                                <li><a href="maintenance.html">Maintenance</a></li>
                                <li><a href="404.html">Error 404</a></li>
                                <li><a href="thank-you.html">Thank You</a></li>
                                <li><a href="subscribe-confirmation.html">Subscribe Confirmation</a></li>
                                <li><a href="#">More Coming Soon</a></li>
                              </ul>
                              <ul class="single-mega cn-col-4">
                                <li><a href="blog-card.html">Blog Card</a></li>
                                <li><a href="blog-card-sidebar.html">Blog Card Sidebar</a></li>
                                <li><a href="blog-full.html">Blog Full</a></li>
                                <li><a href="blog-left-sidebar.html">Blog Left Sidebar</a></li>
                                <li><a href="blog-right-sidebar.html">Blog Right Sidebar</a></li>
                                <li><a href="blog-details-full.html">Blog Details Full</a></li>
                                <li><a href="blog-details-left-sidebar.html">Blog Details Left Sidebar</a></li>
                                <li><a href="blog-details-right-sidebar.html">Blog Details Right Sidebar</a></li>
                              </ul>
                            </div>
                        </li> --}}
                        <li><a href="{{ route('nouvelle_edition') }}"><span>Collections</span></a></li>
                        <li><a href="{{ route('actualite') }}"><span>Actualités</span></a></li>
                        <li>
                            @if (Auth::check())
                                <a href="{{ route('compte_client') }}" class="text-lowercase"><span>Mon compte</span></a>
                            @else
                                <a  data-bs-toggle="modal" data-bs-target="#compte" class="text-lowercase"><span>Mon compte</span></a>
                            @endif
                        </li>
                        <li><a href="{{ route('contact') }}"><span>Contact</span></a></li>
                    </ul>

                    <div class="extra-nav">
                        <div class="extra-cell">
                            <ul class="navbar-nav header-right">

                                <li class="nav-item">
                                    <button type="button" data-toggle="dropdown" class="nav-link box cart-btn">
                                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 0 24 24" width="24px" fill="#000000"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M15.55 13c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.37-.66-.11-1.48-.87-1.48H5.21l-.94-2H1v2h2l3.6 7.59-1.35 2.44C4.52 15.37 5.48 17 7 17h12v-2H7l1.1-2h7.45zM6.16 6h12.15l-2.76 5H8.53L6.16 6zM7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
                                        <span aria-hidden="true" class="badge">{{ count((array) session('cart')) }}</span>
                                    </button>
                                    <ul class="dropdown-menu cart-list">

                                        @php $total = 0 @endphp
                                        @if (session('cart'))
                                            @foreach ((array) session('cart') as $id => $details)
                                                @php $total += $details['prix'] * $details['quantity'] @endphp;
                                            @endforeach
                                        @endif
                                        @if (session('cart'))
                                            @foreach (session('cart') as $id => $details)
                                                <li class="cart-item">
                                                    <div class="media">
                                                        <div class="media-left">
                                                            <a href="books-detail.html">
                                                                <img alt="" class="media-object" src="{{ $details['couverture1'] }}">
                                                            </a>
                                                        </div>
                                                        <div class="media-body">
                                                            <h6 class="dz-title"><a href="books-detail.html" class="media-heading">{{ $details['titre'] }}</a></h6>
                                                            <span class="dz-price"> {{ $details['prix'] }} Fcfa</span>
                                                            <span class="quantity">Quantité:{{ $details['quantity'] }}<span>
                                                            <span  class="item-close">
                                                                <a href="{{ route('delete_in_cart',$details['id']) }}"><i class="fa fa-trash"></i></a>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </li>
                                            @endforeach
                                        @endif

                                        <li class="cart-item text-center">
                                            <h6 class="text-secondary">Total = <span class="text-info"> {{ $total }} Fcfa</span></h6>
                                        </li>
                                        <li class="text-center d-flex">
                                            @if (Auth::check())
                                                <a class="btn btn-sm btn-primary me-2 btnhover w-100"   href="{{ route('list_panier',auth::user()->rfk) }}">Voir le contenu du panier</a>
                                            @else
                                                <button class="btn btn-sm btn-primary me-2 btnhover w-100" data-bs-toggle="modal"  href="#exampleModalToggle">Voir le contenu du panier</button>
                                            @endif
                                        </li>
                                    </ul>
                                </li>

                            </ul>


                            @yield('scripts')
                        </div>
                    </div>
                    <div class="dz-social-icon">
                        <ul>
                            <li><a class="fab fa-facebook-f" target="_blank" href="https://www.facebook.com/profile.php?id=100086343290685"></a></li>
                            <li><a class="fab fa-twitter" target="_blank" href="#"></a></li>
                            <li><a class="fab fa-linkedin-in" target="_blank" href="#"></a></li>
                            <li><a class="fab fa-instagram" target="_blank" href="#"></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Main Header End -->


</header>
<!-- Header End -->

@section('modal')

    <div class="modal fade" id="exampleModalToggle" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="1">
        <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
            <h1 class="modal-title fs-5 text-center" id="exampleModalToggleLabel">Information</h1>
            <button type="button" class="btn-close text-lowercase" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="container">
                    <div class="row justify-content-between">
                        <div class="col-md-6">
                            <a class="btn btn-primary text-lowercase" data-bs-toggle="modal"  href="#login" >J'ai déjà un compte</a>
                        </div>
                        <div class="col-md-6">
                            <a class="btn btn-primary text-lowercase" data-bs-toggle="modal"  href="#register">je n'ai pas de compte</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>

    {{-- gotoPanier --}}
     <div class="modal fade" id="login" tabindex="-1" aria-labelledby="login" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">

            </div>
            <div class="modal-body">
                <form action="{{ route('goto_panier') }}" method="post">

                    @csrf

                    @if (Session::has('success'))
                        <div class="alerte alerte-success">{{ Session::get('seccuss') }}</div>
                    @endif
                    @if (Session::has('fail'))
                        <div class="alerte alerte-danger">{{ Session::get('fail') }}</div>
                    @endif


                    <h4 class="text-secondary text-center">Connexion</h4>
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control" id="exampleFormControlInput1" placeholder="nom@example.com">
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control" id="exampleFormControlInput1" placeholder="XXXXXXXXXX">
                    </div>
                    <a href="#">Mot de passe oublier?</a>
                    <button type="submit" class="btn btn-secondary">Connexion</button>
                </form>
            </div>

        </div>
        </div>
    </div>

    {{-- Compte --}}
    <div class="modal fade" id="compte" tabindex="-1" aria-labelledby="compte" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">

            </div>
            <div class="modal-body">
                <form action="{{ route('login_user') }}" method="post">

                    @csrf

                    @if (Session::has('success'))
                        <div class="alerte alerte-success">{{ Session::get('seccuss') }}</div>
                    @endif
                    @if (Session::has('fail'))
                        <div class="alerte alerte-danger">{{ Session::get('fail') }}</div>
                    @endif


                    <h4 class="text-secondary text-center">Connexion</h4>
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control" id="exampleFormControlInput1" placeholder="nom@example.com">
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control" id="exampleFormControlInput1" placeholder="XXXXXXXXXX">
                    </div>
                    <a href="#">Mot de passe oublier?</a>
                    <button type="submit" class="btn btn-secondary">Connexion</button>
                </form>
            </div>

        </div>
        </div>
    </div>
    {{-- resgister --}}
    <div class="modal fade" id="register" tabindex="-1" aria-labelledby="register" aria-hidden="true">
        <div class="modal-dialog">


        <div class="modal-content">
            <div class="modal-header">
            <h1 class="modal-title fs-5 text-center" id="register">Inscription</h1>
            </div>
            <div class="modal-body">
                <form action="{{ route('register_user') }}" method="post">

                    @csrf

                    <p class="font-weight-600">Si vous n'avez pas de compte chez nous, veuillez vous inscrire.</p>
                    <div class="mb-4">
                        <label class="label-title">Nom et Prénoms*</label>
                        <input name="name" required="" class="form-control" placeholder="Votre nom et prénoms " type="text" value="{{ old('name') }}">
                        <span class="text-danger">
                            @error('name') {{ $message }}
                            @enderror
                        </span>
                    </div>
                    <div class="mb-4">
                        <label class="label-title">Email *</label>
                        <input name="email" required="" class="form-control" placeholder="Votre adresse e-mail" type="email" value="{{ old('email') }}">
                        <span class="text-danger">
                            @error('email') {{ $message }}
                            @enderror
                        </span>
                    </div>
                    <div class="mb-4">
                        <label class="label-title">Mot de passe*</label>
                        <input name="password" required="" class="form-control " placeholder="Mot de passe" type="password" value="{{ old('password') }}">
                        <span class="text-danger">
                            @error('password') {{ $message }}
                            @enderror
                        </span>
                    </div>

                    <div class="mb-5">
                        <small>Vos données personnelles seront utilisées pour soutenir votre expérience sur ce site Web, pour gérer l'accès à votre compte et à d'autres fins décrites dans notre . <a href="privacy-policy.html">politique de confidentialité</a>.</small>
                    </div>
                   <div class="row">
                        <div class="text-left row">
                            <div class="col-md-6">
                                <button class="btn btn-primary btnhover w-100 me-2">Inscription</button>
                            </div>
                            <div class="col-md-6">
                                <a class="text-lowercase" data-bs-toggle="modal"  href="#login" role="button">J'ai déja un compte</a>
                            </div>
                        </div>
                   </div>

                </form>

            </div>

        </div>
        </div>
    </div>

@endsection
