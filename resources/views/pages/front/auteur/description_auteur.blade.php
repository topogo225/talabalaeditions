@extends('layouts.masters_front')

@section('content')
    <div class="container">
        <div class="row">

                <div class="list-group">
                    <div class="card-body">
                        <h5 class="card-title fs-1"> {{ $description_auteur->name_auteur}}</h5>
                         <p class="card-text fs-4"> {!! $description_auteur->bioauteur !!}</p>
                        <a href="{{ route('front') }}" class="btn btn-secondary btnhover btnhover2"> Retour a la page d'accueil</a>
                    </div>
                </div>


        </div>
    </div>

@endsection

