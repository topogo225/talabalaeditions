@extends('layouts.masters_front')

@section('content')

<div class="page-content">
    <!-- inner page banner -->
    <div class="dz-bnr-inr overlay-secondary-dark dz-bnr-inr-sm" style="background-image:url({{ asset('assets/images/biblio.jpg') }});">
        <div class="container">
            <div class="dz-bnr-inr-entry">
                <h1>Contacts</h1>
                <nav aria-label="breadcrumb" class="breadcrumb-row">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('front') }}"> Accueil</a></li>
                        <li class="breadcrumb-item">Contacts</li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    {{-- <div class="content-inner-2 pt-0">
        <div class="map-iframe">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d227748.3825624477!2d75.65046970649679!3d26.88544791796718!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396c4adf4c57e281%3A0xce1c63a0cf22e09!2sJaipur%2C+Rajasthan!5e0!3m2!1sen!2sin!4v1500819483219" style="border:0; width:100%; min-height:100%; margin-bottom: -8px;" allowfullscreen></iframe>
        </div>
    </div> --}}

    <section class="contact-wraper1 m-3" style="background-image: url(images/background/bg2.jpg);">
        <div class="container mt-4">
            <div class="row">
                <div class="col-lg-5">
                    <div class="contact-info">
                        <div class="section-head text-white style-1">
                            <h3 class="title text-white">Entrer en contact</h3>
                            <p>Si vous êtes intéressé à travailler avec nous, veuillez nous contacter.
                            </p>
                        </div>
                        <ul class="no-margin">
                            <li class="icon-bx-wraper text-white left m-b30">
                                <div class="icon-md">
                                    <span class="icon-cell text-primary">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-map-pin"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                    </span>
                                </div>
                                <div class="icon-content">
                                    <h5 class=" dz-tilte text-white">Notre adresse
                                    </h5>
                                    <p> rue des Oscars, 01 BP 228, Angré, 01, Abidjan</p>
                                </div>
                            </li>
                            <li class="icon-bx-wraper text-white left m-b30">
                                <div class="icon-md">
                                    <span class="icon-cell text-primary">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-mail">
                                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                            <polyline points="22,6 12,13 2,6"></polyline>
                                        </svg>
                                    </span>
                                </div>
                                <div class="icon-content">
                                    <h5 class="dz-tilte text-white">Notre Email</h5>
                                    <p>editionstabala@gmail.com</p>
                                    <h5 class="dz-title text-white">Numéro</h5>
                                    <p> 07 78 15 22 97</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-7 m-t100">
                    <div class="contact-area1 m-r20 m-md-r0">
                        <div class="section-head style-1">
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
                            <h3 class="title m-b20">Prenez contact avec nous</h3>
                        </div>
                        <form  action="{{ route('add_contact') }}" method="post" enctype="multipart/form-data" >

                            @csrf

                            <div class="input-group">
                                <input required type="text" class="form-control" name="lname" placeholder="Nom">
                            </div>
                            <div class="input-group">
                                <input required type="text" class="form-control" name="fname" placeholder="Prénoms">
                            </div>
                            <div class="input-group">
                                <input required type="text" class="form-control" name="abonne" placeholder="Adresse e-mail">
                            </div>
                            <div class="input-group">
                                <input required type="text" class="form-control" name="phone" placeholder="Téléphone">
                            </div>
                            <div class="input-group">
                                <textarea required name="message"  rows="5" class="form-control w-100" placeholder="Message"></textarea>
                            </div>
                            <div>
                                <button type="submit" class="btn w-100 btn-primary btnhover">ENVOYER</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
