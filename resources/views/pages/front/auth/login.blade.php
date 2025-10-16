
@extends('layouts.masters_front')

@yield('modal')

@section('content')
    <div class="page-wraper">
        <div class="page-content">
            <!-- inner page banner -->
            <div class="dz-bnr-inr overlay-secondary-dark dz-bnr-inr-sm" style="background-image:url({{ asset('assets/images/biblio.jpg') }});">
                <div class="container">
                    <div class="dz-bnr-inr-entry">
                        <h1>Connexion</h1>
                        <nav aria-label="breadcrumb" class="breadcrumb-row">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('front') }}"> Accueil </a></li>
                                <li class="breadcrumb-item">Conexion</li>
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
                                <form action="{{ route('login_user') }}" method="post">
                                    @if (Session::has('success'))
                                        <div class="alerte alerte-success">{{ Session::get('seccuss') }}</div>
                                    @endif
                                    @if (Session::has('fail'))
                                        <div class="alerte alerte-danger">{{ Session::get('fail') }}</div>
                                    @endif
                                    @csrf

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
        <form action="{{ route('login_user') }}" method="post">
            @csrf
            <div class="modal-body">
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Address email </label>
                        <input type="email" name="email" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control" id="exampleFormControlInput1" placeholder="XXXXXXXXXX">
                    </div>
            </div>
            <div class="modal-footer">
            <a href="">Mot de passe oublier?</a>
            <button type="submit" class="btn btn-secondary">Connexion</button>
            </div>
        </form>
    </div>
    </div>
    </div>
@endsection
