

@extends('layouts.masters_admin')

@section('content')
    <div class="nk-block-head">
        <div class="nk-block-head-between flex-wrap gap g-2">
            <div class="nk-block-head-content">
                <h2 class="nk-block-title">Ajout de catalogue</h1>
                <nav>
                    <ol class="breadcrumb breadcrumb-arrow mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href=""{{ route('category_liste') }}>Gestion des catalogues</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Liste des catalogues
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="nk-block-head-content">
                <ul class="d-flex">
                       <a href="{{ route('category_liste') }}" class="btn btn-primary d-none d-md-inline-flex" >
                            <em class="icon ni ni-plus"></em>
                            <span>Voir le catalogues</span>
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
                    <h3 class="m-0 nowrap text-center m-3">Ajouter un catalogue</h3>
                </div>
            </div>

            <form action="{{ route('add_category') }}" method="post" class="mb-4" >
                    @csrf
                    <div class="input-group input-group-lg mb-4">
                        <div class="input-group-text">
                            <span class=""id="inputGroup-sizing-sm">
                                Le catalogue
                            </span>
                        </div>
                        <input type="text"  name="category"   class="form-control" aria-label="small"  aria-describedby="inputGroup-sizing-sm">
                    </div>
                    <br>
                    <div class="d-grid gap-2">
                        <button type="submit"  class="btn  btn-lg btn-primary active">Enregistrer</button>
                        <a href="{{ route('category_liste') }}"  class="btn btn-warning btn-lg">Retour à la liste</a>
                    </div>
            </form>
        </div>
    </div>

@endsection
