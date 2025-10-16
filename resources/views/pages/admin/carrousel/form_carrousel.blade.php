

@extends('layouts.masters_admin')

@section('content')
    <div class="nk-block-head">
        <div class="nk-block-head-between flex-wrap gap g-2">
            <div class="nk-block-head-content">
                <h2 class="nk-block-title">Ajout des visuels du carrousel</h1>
                <nav>
                    <ol class="breadcrumb breadcrumb-arrow mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin') }}">Accueil</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Liste des administrateurs
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="nk-block-head-content">
                <ul class="d-flex">
                       <a href="{{ route('carrousel_list') }}" class="btn btn-primary d-none d-md-inline-flex">
                            <em class="icon ni ni-plus"></em>
                            <span>Voir les visuels</span>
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
                    <h3 class="m-0 nowrap text-center fs-2 m-3">Ajouter de visuel</h3>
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
            <form action="{{ route('add_carrousel') }}" method="post" class="mb-4"  enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="carrousel" class="form-label">Ajouter un visuel</label>
                        <input type="file" class="form-control" name="carrousel" id="carrousel" >
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit"  class="btn  btn-lg btn-primary active">Enregistrer</button>
                        <a href="{{ route('carrousel_list') }}"  class="btn btn-warning btn-lg">Retour à la liste</a>
                    </div>
            </form>


        </div>
    </div>

@endsection
