@extends('layouts.master_login')

@section('content')

    <div class="bg order-1 order-md-2" style="background-image: url({{ asset('login/images/Library-amico.png') }});"></div>
    <div class="contents order-2 order-md-1">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-md-7">
                    <h3> <strong>Se connecter</strong></h3>
                    <form action="#" method="post">
                        <div class="form-group first">
                            <label for="email">Nom d'utilisateur</label>
                            <input type="text" name="usersname" class="form-control" placeholder="ton-email@gmail.com" id="username">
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
                        <input type="submit" value="Log In" class="btn btn-block btn-primary">
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
