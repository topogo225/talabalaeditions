@extends('layouts.masters_front')

@section('content')
    <div class="container agenda">
        <div class="row">
            <div class="col-md-3">
                <h4>Agena des auteurs</h4>
                <hr style="color: blue; width:230px; heigth:100;">
                <p>L'agenda des auteurs et des événements</p>
                <br>
                <br>
                <p>Retrouvez ici les différents événements auxquels nous participons ainsi que les manifestations organisées par nos auteurs (ou auxquelles ils participent).</p>
            </div>
            <div class="col-md-9">
                    <div class="row">
                        @foreach ($list as $item)
                            <div class='col-md-3'>
                                <img src="{{ $item->visuel_event }}" alt="">
                            </div>
                            <div class="col-md-9">
                                <h4 class="spectacle">
                                    {{ $item->titre_event }}
                                </h4>
                                <em class="date">
                                    {{ $item->date_event }}
                                </em>
                                <hr>
                                <p class="lieu">
                                    {{ $item->lieu_event }}
                                </p>
                            </div>

                        @endforeach
                    </div>
                    <br>
                    <a href="{{ route('front') }}" class="btn btn-secondary btnhover btnhover2"> Retour a la page d'accueil</a>

            </div>
        </div>
    </div>
@endsection

