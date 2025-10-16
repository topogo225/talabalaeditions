@extends('layouts.masters_admin')

@section('content')
    <div class="card mb-3 justify-content-center" style="max-width: 1040px;">
        <div class="row g-0">
            <div class="col-md-4">
            <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                    <img src="{{ $item->couverture1 }}" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                    <img src="{{ $item->couverture2 }}" class="d-block w-100" alt="...">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
                </div>
            </div>
            <div class="col-md-8">
            <div class="card-body">
                <p class="card-title text-center" style="font-size: 40px">{{ $item->titre}}</p>
                <p class="card-text fs-1">{{ $item->resume}}</p>
                <p class="card-text fs-1"><strong>{{ $item->name_auteur}}</strong></p>
                <h1 class="card-text">Prix: <span class="text-danger">{{ $item->prixbas}} Fcfa</span></h1><br>
                <div class="d-grid gap-2 d-md-block">
                <button class="btn btn-primary" type="button">Modifier</button>
                <button class="btn btn-warning" type="button">Publier</button>
            </div>
            </div>
            </div>
        </div>
    </div>
    <div>
        <a href="{{ route('collection_liste') }}" class="btn btn-warning">Retour</a>
    </div>
@endsection
