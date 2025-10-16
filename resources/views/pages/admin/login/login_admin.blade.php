@extends('layouts.master_login')

@section('content')

    <div class="bg order-1 order-md-2" style="background-image: url({{ asset('login/images/Bibliophile-rafiki.png') }});"></div>
    <div class="contents order-2 order-md-1">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-md-7">
                    <img src="{{ asset('login/images/logo_tabala.png') }}" class="w-50" alt="">
                    <h3> <strong>Se connecter</strong></h3>

                    <form action="{{ route('conect_user') }}" method="post">
                        @csrf
                        <div class="form-group first">
                            <label for="email">E-mail</label>
                            <input type="text" name="email" class="form-control" placeholder="ton-email@gmail.com" id="username">
                        </div>
                        <div class="form-group last mb-3">
                            <label for="password">Mot de passe</label>
                            <input type="password" name="password" class="form-control" placeholder="Ton mot de passe" id="password">
                        </div>
                        <div class="d-flex mb-5 align-items-center">
                            <label class="control control--checkbox mb-0"><span class="caption">Souviens-toi de moi</span>
                            <input type="checkbox" checked="checked" />
                            <div class="control__indicator"></div>
                            </label>
                            <span class="ml-auto"><a href="#" class="forgot-pass">Mot de passe oublié?</a></span>
                        </div>
                        <button type="submit"  class="btn btn-block btn-primary">
                            Connexion
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
