
@extends('layouts.masters_front')

@yield('modal')

@section('content')
    <div class="page-wraper">
        <div class="page-content">
            <!-- inner page banner -->
            <div class="dz-bnr-inr overlay-secondary-dark dz-bnr-inr-sm" style="background-image:url({{ asset('assets/images/biblio.jpg') }});">
                <div class="container">
                    <div class="dz-bnr-inr-entry">
                        <h1>Création de compte</h1>
                        <nav aria-label="breadcrumb" class="breadcrumb-row">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('front') }}"> Accueil </a></li>
                                <li class="breadcrumb-item">Création de compte</li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
            <!-- inner page banner End-->

            <!-- contact area -->
            <section class="content-inner shop-account">
                <!-- Product -->
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-6 col-md-6 mb-4">
                            <div class="login-area">
                                <form action="{{ route('inscription_user') }}" method="post">
                                    @if (Session::has('success'))
                                        <div class="alerte alerte-success">{{ Session::get('seccuss') }}</div>
                                    @endif
                                    @if (Session::has('fail'))
                                        <div class="alerte alerte-danger">{{ Session::get('fail') }}</div>
                                    @endif
                                    @csrf

                                    <h4 class="text-secondary text-center">Inscription</h4>
                                    <p class="font-weight-600">Si vous n'avez pas de compte chez nous, veuillez vous inscrire.</p>
                                    <div class="mb-4">
                                        <label class="label-title">Nom et Prénoms*</label>
                                        <input name="name" required="" class="form-control" placeholder="Votre nom et prénoms " type="text">
                                        <span class="text-danger">
                                            @error('name') {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="mb-4">
                                        <label class="label-title">Email *</label>
                                        <input name="email" required="" class="form-control" placeholder="Votre adresse e-mail" type="email">
                                        <span class="text-danger">
                                            @error('email') {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="mb-4">
                                        <label class="label-title">Mot de passe*</label>
                                        <input name="password" required="" class="form-control " placeholder="Mot de passe" type="password">
                                        <span class="text-danger">
                                            @error('password') {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="mb-4">
                                        <label class="label-title">Confirme ton mot de passe*</label>
                                        <input name="password" required="" class="form-control " placeholder="Confirme ton mot de passe" type="password">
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
                                            <a class="text-lowercase  fs-4"   href="{{ route('connexion_client') }}" role="button">J'ai déja un compte</a>
                                        </div>
                                    </div>
                                   </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product END -->
            </section>
            <!-- contact area End-->
        </div>
    </div>
@endsection


@section('modal')
<!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h1 class="modal-title fs-5" id="exampleModalLabel">Connexion</h1>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="exampleFormControlInput1" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
                </div>
                <div class="mb-3">
                    <label for="exampleFormControlInput1" class="form-label">Mot de passe</label>
                    <input type="password" class="form-control" id="exampleFormControlInput1" placeholder="XXXXXXXXXX">
                </div>
            </div>
            <div class="modal-footer">
            <a href="">Mot de passe oublier?</a>
            <button type="button" class="btn btn-secondary">Connexion</button>
            </div>
        </div>
        </div>
    </div>
@endsection
