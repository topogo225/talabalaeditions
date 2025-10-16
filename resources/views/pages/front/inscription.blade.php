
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
                                <li class="breadcrumb-item"><a href="index.html"> Home</a></li>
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
                                <form>
                                    <h4 class="text-secondary text-center">Inscription</h4>
                                    <p class="font-weight-600">Si vous n'avez pas de compte chez nous, veuillez vous inscrire.</p>
                                    <div class="mb-4">
                                        <label class="label-title">Nom et Prénoms*</label>
                                        <input name="dzName" required="" class="form-control" placeholder="Votre nom et prénoms " type="text">
                                    </div>
                                    <div class="mb-4">
                                        <label class="label-title">Email *</label>
                                        <input name="dzName" required="" class="form-control" placeholder="Your Email address" type="email">
                                    </div>
                                    <div class="mb-4">
                                        <label class="label-title">Mot de passe*</label>
                                        <input name="dzName" required="" class="form-control " placeholder="Mot de passe" type="password">
                                    </div>
                                    <div class="mb-4">
                                        <label class="label-title">Confirme ton mot de passe*</label>
                                        <input name="dzName" required="" class="form-control " placeholder="Confirme ton mot de passe" type="password">
                                    </div>
                                    <div class="mb-5">
                                        <small>Vos données personnelles seront utilisées pour soutenir votre expérience sur ce site Web, pour gérer l'accès à votre compte et à d'autres fins décrites dans notre . <a href="privacy-policy.html">politique de confidentialité</a>.</small>
                                    </div>
                                    <div class="text-left">
                                        <button class="btn btn-primary btnhover w-100 me-2">Inscription</button>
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
