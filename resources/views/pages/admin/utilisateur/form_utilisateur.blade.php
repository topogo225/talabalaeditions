

@extends('layouts.masters_admin')

@section('content')
    <div class="nk-block-head">
        <div class="nk-block-head-between flex-wrap gap g-2">
            <div class="nk-block-head-content">
                <h2 class="nk-block-title">Ajout des administrateurs</h1>
                <nav>
                    <ol class="breadcrumb breadcrumb-arrow mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href=""{{ route('utilisateur_liste') }}>Gestion des utilisateur</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Liste des administrateurs
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="nk-block-head-content">
                <ul class="d-flex">

                       <a href="{{ route('utilisateur_liste') }}" class="btn btn-primary d-none d-md-inline-flex">
                            <em class="icon ni ni-plus"></em>
                            <span>Voir les administrateurs</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="row justify-content-center m-4">
        <div class="col-lg-6 col-xl-6 card">
            <div class="white_box_tittle list_header m-0align-items-center">
                <div class="main-title mb-sm-15 mb-4">
                    <h3 class="m-0 nowrap text-center fs-2 m-3">Ajouter un administrateur</h3>
                </div>
            </div>
            @if ($msg = Session::get('error'))
                <div class="alert alert-danger" role="alert">
                    {{$msg}}
                </div>
            @endif

            @if ($msg = Session::get('success'))
                <div class="alert alert-success" role="alert">
                    {{$msg}}
                </div>
            @endif
            <form action="{{ route('register_admin') }}" method="post" class="mb-4" >

                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Nom</label>
                        <input type="text" class="form-control" name="name" id="name" placeholder="françois dupont">
                    </div>
                    <div class="mb-3">
                        <label for="fname" class="form-label">Prénoms</label>
                        <input type="text" class="form-control" name="fname" id="fname" placeholder="françois dupont">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Address email</label>
                        <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" name="password" id="password" placeholder="Mot de passe">
                    </div>
                    <div class="mb-3">
                        <label for="role_id" class="form-label">Rôle</label>
                        <select class="form-select" name="role_id" id="role_id" aria-label="Default select example">
                            <option selected>Sélectionner un rôle</option>
                                @foreach ($role as $item )
                                  <option  value="{{ $item->id}}">{{ $item->role}}</option>
                                @endforeach
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit"  class="btn  btn-lg btn-primary active">Enregistrer</button>
                        <a href="{{ route('utilisateur_liste') }}"  class="btn btn-warning btn-lg">Retour à la liste</a>
                    </div>
            </form>


        </div>
    </div>

@endsection
