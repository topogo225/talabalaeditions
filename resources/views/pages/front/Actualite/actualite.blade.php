@extends('layouts.masters_front')

@section('content')
    <div class="page-wraper">

        <div class="page-content">
            <!-- inner page banner -->
            <div class="dz-bnr-inr overlay-secondary-dark dz-bnr-inr-sm" style="background-image:url({{ asset('assets/images/biblio.jpg') }});">
                <div class="container">
                    <div class="dz-bnr-inr-entry">
                        <h1>Actualités</h1>
                        <nav aria-label="breadcrumb" class="breadcrumb-row">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('front') }}"> Accueil</a></li>
                                <li class="breadcrumb-item">Actualités</li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
            <!-- inner page banner End-->
            <!-- Services -->
            <section class="content-inner bg-white">
                <div class="container">
                    <div class="row">
                        @foreach ($list as $item )
                            <div class="col-lg-4 col-md-6">
                                <div class="content-box style-1 m-b30">
                                    <div class="dz-info">
                                        <h4 class="title">{{ $item->titre_actualite }}</h4>
                                        <p>{!! $item->description !!}</p>
                                    </div>
                                    <div class="dz-banner-media1.jpg m-b30">
                                        <img src="{{ $item->image_actualite }}" alt="">
                                    </div>
                                    <div class="dz-bottom">
                                        <a href="{{ route('actualite_ready') }}" class="btn-link btnhover3">LIRE LA SUITE<i class="fas fa-arrow-right m-l10"></i></a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>


        </div>
    </div>
@endsection
