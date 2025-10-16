@extends('layouts.masters_admin')

@section('content')
<div class="card">
    <div class="card-body">
        <ul class="list-group">
            <li class="list-group-item detaiile" aria-disabled="false">Detaille auteur</li>
            <li class="list-group-item">Nom: <strong>{{ $edit->name_editeur }}</strong></li>
            <li class="list-group-item">Prénoms: <strong>{{ $edit->prenoms_editeur }}</strong></li>
            <li class="list-group-item">E-mail: <strong>{{ $edit->email }}</strong></li>
            <li class="list-group-item">Numéro: <strong>{{ $edit->phone }}</strong></li>
            <li class="list-group-item">Titre de l'oeuvre: <strong>{{ $edit->titre_ouvrage }}</strong></li>
            <li class="list-group-item">Nature: <strong>{{ $edit->nature }}</strong></li>
            <li class="list-group-item">Manuscrit: <strong><a href="" value="{{ $edit->manuscrit }}" >Télécharger</a></strong></li>
            <li class="list-group-item">Résumé: <strong><a href="" value="{{ $edit->resume }}">Télécharger</a></strong></li>
            <li class="list-group-item">Présentation: <strong><a href=""value="{{ $edit->presentation }}">Télécharger</a></strong></li>
        </ul>
    </div>
    <br>
    <a href="{{ route('auteur_edite') }}" class="btn btn-primary">Retour</a>
  </div>
@endsection
