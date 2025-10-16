@extends('layouts.masters_front')

@section('content')
    <div class="container">
        <div class="row list">
            <h1>Liste des auteurs</h1>
            @foreach ($auteur as $items)

                <div class="list-group">
                    <a href="{{ route('description_auteur',$items->name_auteur) }}" class="list-group-item list-group-item-action list-group-item-light">
                        {{ $items->name_auteur}}
                    </a>
                </div>

            @endforeach
        </div>
    </div>
@endsection

