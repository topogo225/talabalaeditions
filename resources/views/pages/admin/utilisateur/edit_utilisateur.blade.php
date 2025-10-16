

@extends('layouts.masters_admin')

@section('content')
    <div class="nk-block-head">
        <div class="nk-block-head-between flex-wrap gap g-2">
            <div class="nk-block-head-content">
                <h2 class="nk-block-title">Ajout des utilisateur</h1>
                <nav>
                    <ol class="breadcrumb breadcrumb-arrow mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('utilisateur_liste') }}">Gestion des utilisateur</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Liste des utilisateurs
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="nk-block-head-content">
                <ul class="d-flex">

                       <a href="{{ route('utilisateur_liste') }}" class="btn btn-primary d-none d-md-inline-flex">
                            <em class="icon ni ni-plus"></em>
                            <span>Voir les utilisateurs</span>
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
                    <h3 class="m-0 nowrap text-center fs-2 m-3">Ajouter un utilisateur</h3>
                </div>
            </div>

            <form action="{{ route('update_utilisateur',$user->id) }}" method="post" class="mb-4" >

                    @csrf

                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Nom et prénoms</label>
                        <input type="text" class="form-control" name="name" id="name" value="{{ old('name') ?? $user->fullname }}" placeholder="françois dupont">
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Address email</label>
                        <input type="email" class="form-control" name="email" value="{{ old('name') ?? $user->email }}" id="email" placeholder="name@example.com">
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" name="password" value="{{ old('name') ?? $user->password }}" id="password" placeholder="Mot de passe">
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Rôle</label>
                        <select class="form-select" name="rôle" value="{{ old('name') ?? $user->rôle }}" aria-label="Default select example">
                            <option selected>Sélectionner un rôle</option>
                            @foreach ($role as $item )
                              <option value="{{ $item->id }}">{{ $item->role }}</option>
                            @endforeach
                          </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit"  class="btn  btn-lg btn-primary active">Enregistrer</button>
                        <a href="{{ route('utilisateur_liste') }}"  class="btn btn-warning btn-lg">Retour à la liste</a>
                    </div>
            </form>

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
        </div>
    </div>

@endsection
