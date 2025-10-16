@extends('layouts.masters_front')

@section('content')
	<div class="page-content bg-white">

		<!--Swiper Banner Start -->
		<div class="swiper-wrapper">
            <div class="swiper-slide">
                <div class="container">
                    <div class="banner-content">
                        <div class="row">
                            <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12">
                                <div class="swiper-content">
                                    <div class="content-info">
                                            <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                                                <div class="carousel-inner">
                                                    @foreach ($slide as $carrou )
                                                        <div class="{{ $carrou->id ==1? "carousel-item active": "carousel-item " }}">
                                                            <img src="{{ $carrou->carrousel}}" class="d-block w-100" alt="...">
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div >
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 hidden-sm col-xs-12">
                                <div class="banner-static">
                                    <div class="banner-img">
                                        <a href="#">
                                          <img src="{{ asset('assets/images/banner/auteurs.jpg') }}" class="card-img" alt="...">
                                        </a>
                                    </div>
                                    <div class="banner-area">
                                        <div class="single-banner mt-16">
                                            <div class="single-icon">
                                                <a href="{{ route('auteur_liste') }}">
                                                  <i class="fa fa-user-lock  fa-2x" aria-hidden="true"></i>
                                                </a>
                                            </div>
                                            <div class="single-text">
                                              <a href="{{ route('auteur_liste') }}">
                                                    <h2>Auteur</h2>
                                                    <p>Voir la liste des auteurs</p>
                                              </a>
                                            </div>
                                        </div>
                                        <br>
                                        <div class="single-banner mt-16">
                                            <div class="single-icon">
                                                <a href="envoi_manuscrits">
                                                  <i class="fa fa-pen-nib  fa-2x" aria-hidden="true"></i>
                                                </a>
                                            </div>
                                            <div class="single-text">
                                              <a href="{{ route('etre_edite') }}">
                                                    <h2>Être édité</h2>
                                                    <p>Soumettre un manuscrit</p>
                                              </a>
                                            </div>
                                        </div><br>
                                        <div class="single-banner mt-16">
                                            <div class="single-icon">
                                                <a href="index.asp?navig=actualite&amp;sr=1">
                                                <i class="fa fa-calendar-alt  fa-2x" aria-hidden="true"></i>
                                                </a>
                                            </div>
                                            <div class="single-text">
                                            <a href="{{ route('agenda') }}">
                                                <h2>Agenda de nos auteurs</h2>
                                                <p>Rencontres &amp; signatures</p>
                                            </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

		<!--Recommend Section Start-->
		<section class="content-inner-1 bg-grey reccomend">
			<div class="container">
				<!-- Swiper -->
				<div class="swiper-container swiper-two">
                    <h1>COUP DE COEUR </h1>
					<div class="swiper-wrapper">

                        @foreach ($list as $item)
                            <div class="swiper-slide">
                                <div class="books-card style-1 wow fadeInUp" data-wow-delay="0.1s">
                                    <div class="dz-media">
                                        <a href="{{ route('detaille_ouvrage',$item->rfk) }}"><img src=" {{ $item->couverture1}}" width="100px" alt="book"></a>
                                    </div>
                                    <div class="dz-content">
                                        <h4 class="title"> {{ $item->category}}</h4>
                                        <span class="price"> {{ $item->prixbas}}Fcfa</span>
                                            @csrf
                                                <input type="hidden" name="quantity" value="1">
                                                <input type="hidden" name="id" value="{{ $item->id }}">
                                          <a href="{{ route('add_panier',$item->id) }}" class="btn btn-secondary add-to-cart-btn btnhover btnhover2 " role="button"><i class="flaticon-shopping-cart-1 m-r10"></i> Ajouter au panier</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
					</div>
				</div>
			</div>
		</section>
        <!--Recommend section end-->

        <!-- Book Sale -->
		<section class="content-inner-1">
			<div class="container">
				<div class="section-head book-align">
					<h2 class="title mb-0">COLLECTIONS</h2>
					<div class="pagination-align style-1">
						<div class="swiper-button-prev"><i class=" decrement-btn fa-solid fa-angle-left"></i></div>
						<div  class="swiper-pagination-two"></div>
						<div class="swiper-button-next"><i class="increment-btn fa-solid fa-angle-right"></i></div>
					</div>
				</div>
				<div class="swiper-container swiper-two swiper-container-initialized swiper-container-horizontal swiper-container-pointer-events">
					<div class="swiper-wrapper">
                        @foreach ($collection as $items )
						    <div class="swiper-slide">
                                <div class="books-card style-3 wow fadeInUp" data-wow-delay="0.1s">
                                    <div class="dz-media">
                                       <a href="{{ route('nouvelle_edition',$item->rfk) }}"> <img src="{{ $items->couverture1}}" class="w-100" alt="book"></a>
                                    </div>
                                    <div class="dz-content">
                                        <h5 class="title"><a href="{{ route('nouvelle_edition',$item->rfk) }}">{{ $items->titre}}</a></h5>
                                        <ul class="dz-tags">
                                            <li><a href="books-grid-view.html">{{ $items->category}}</a></li>

                                        </ul>
                                        <div class="book-footer">
                                            <div class="price">
                                                <span class="price-num">{{ $items->prixbas}} Fcfa</span>
                                                <del>{{ $items->prixbase}} Fcfa</del>
                                            </div>
                                        </div>
                                    </div>
                                </div>

						    </div>
                        @endforeach
					</div>
				</div>
			</div>
		</section>
		<!-- Book Sale End -->

        <!-- Newsletter -->
            <section class=" container py-5 newsletter-wrapper" style="background-image: url('{{ asset('assets/images/biblio.jpg') }}'); background-size: cover;">
                <div class="container">
                    <div class="subscride-inner">
                        <div class="row style-1 justify-content-xl-between justify-content-lg-center align-items-center text-xl-start text-center">
                            <div class="col-xl-7 col-lg-12 wow fadeInUp" data-wow-delay="0.1s">
                                <div class="section-head mb-0">
                                    <h2 class="title text-white my-lg-3 mt-0">Abonnez-vous à notre newsletter pour les dernières mises à jour de livres</h2>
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
                            <div class="col-xl-5 col-lg-6 wow fadeInUp" data-wow-delay="0.2s">


                                <form class="dzSubscribe style-1" action="{{ route('add_abonne') }}" method="post">
                                    @csrf

                                    <div class="dzSubscribeMsg"></div>
                                    <div class="form-group">
                                        <div class="input-group mb-0">
                                            <input name="abonne" required="required" type="email" class="form-control bg-transparent text-white" placeholder="Votre adresse e-mail">
                                            <div class="input-group-addon">
                                                <button name="submit" value="Submit" type="submit" class="btn btn-primary btnhover">
                                                    <span>S'ABONNER</span>
                                                    <i class="fa-solid fa-paper-plane"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>


                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <!-- Newsletter End -->

        <!-- actualités -->
		<section class="content-inner-2">
			<div class="container">
				<div class="section-head">
					<h2 class="title">Actualités</h2>

				</div>
				<div class="swiper-container blog-swiper">
					<div class="swiper-wrapper">
                        @foreach ($img as $item )
                            <div class="swiper-slide">
                                <div class="dz-blog style-1 bg-white m-b30 wow fadeInUp" data-wow-delay="0.1s" >
                                    <div class="dz-media-actua">
                                        <a href="{{ route('detaille_actualite',$item->rfk) }}"><img src="{{ $item->image_actualite }}" class="w-100" alt="/"></a>
                                    </div>
                                    <div class="dz-info p-3">
                                        <h6 class="dz-title">
                                            <a href="{{ route('detaille_actualite',$item->rfk) }}">{{ $item->titre_actualite }}</a>
                                        </h6>
                                        <p class="m-b0">{!! $item->description !!}</p>
                                        <div class="dz-meta meta-bottom mt-3 pt-3">
                                            <ul class="">
                                                <li class="post-date"><i class="far fa-calendar fa-fw m-r10"></i></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
					</div>
				</div>
			</div>
		</section>
		<!-- Latest News End -->

	</div>
@endsection

@section('modal')

    <div class="modal fade" id="exampleModalToggle" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="1">
        <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
            <h1 class="modal-title fs-5 text-center" id="exampleModalToggleLabel">Information</h1>
            <button type="button" class="btn-close text-lowercase" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="container">
                    <div class="row justify-content-between">
                        <div class="col-md-6">
                            <a class="btn btn-primary text-lowercase" data-bs-toggle="modal"  href="#login" >J'ai déjà un compte</a>
                        </div>
                        <div class="col-md-6">
                            <a class="btn btn-primary text-lowercase" data-bs-toggle="modal"  href="#register">je n'ai pas de compte</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>

    {{-- login --}}
     <div class="modal fade" id="login" tabindex="-1" aria-labelledby="login" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">

            </div>
            <div class="modal-body">
                <form action="{{ route('goto_panier') }}" method="post">

                    @csrf

                    @if (Session::has('success'))
                        <div class="alerte alerte-success">{{ Session::get('seccuss') }}</div>
                    @endif
                    @if (Session::has('fail'))
                        <div class="alerte alerte-danger">{{ Session::get('fail') }}</div>
                    @endif


                    <h4 class="text-secondary text-center">Connexion</h4>
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control" id="exampleFormControlInput1" placeholder="nom@example.com">
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control" id="exampleFormControlInput1" placeholder="XXXXXXXXXX">
                    </div>
                    <a href="#">Mot de passe oublier?</a>
                    <button type="submit" class="btn btn-secondary">Connexion</button>
                </form>
            </div>

        </div>
        </div>
    </div>
    {{-- compte--}}
    <div class="modal fade" id="compte" tabindex="-1" aria-labelledby="compte" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">

            </div>
            <div class="modal-body">
                <form action="{{ route('login_user') }}" method="post">
                     @csrf
                    @if (Session::has('success'))
                        <div class="alerte alerte-success">{{ Session::get('seccuss') }}</div>
                    @endif
                    @if (Session::has('fail'))
                        <div class="alerte alerte-danger">{{ Session::get('fail') }}</div>
                    @endif


                    <h4 class="text-secondary text-center">Connexion</h4>
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control" id="exampleFormControlInput1" placeholder="nom@example.com">
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control" id="exampleFormControlInput1" placeholder="XXXXXXXXXX">
                    </div>
                    <a href="#">Mot de passe oublier?</a>
                    <button type="submit" class="btn btn-secondary">Connexion</button>
                </form>
            </div>

        </div>
        </div>
    </div>

    {{-- resgister --}}
    <div class="modal fade" id="register" tabindex="-1" aria-labelledby="register" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
             @include('sweetalert::alert')
            <div class="modal-header">
            <h1 class="modal-title fs-5 text-center" id="register">Inscription</h1>
            </div>
            <div class="modal-body">
                <form action="{{ route('register_user') }}" method="post">
                    @csrf

                    <p class="font-weight-600">Si vous n'avez pas de compte chez nous, veuillez vous inscrire.</p>
                    <div class="mb-4">
                        <label class="label-title">Nom*</label>
                        <input name="name" required="" class="form-control" placeholder="Votre nom et prénoms " type="text" value="{{ old('name') }}">
                        <span class="text-danger">
                            @error('name') {{ $message }}
                            @enderror
                        </span>
                    </div>
                    <div class="mb-4">
                        <label class="label-title">Prénoms*</label>
                        <input name="fname" required="" class="form-control" placeholder="Prénoms " type="text" value="{{ old('fname') }}">
                        <span class="text-danger">
                            @error('name') {{ $message }}
                            @enderror
                        </span>
                    </div>
                    <div class="mb-4">
                        <label class="label-title">Email *</label>
                        <input name="email" required="" class="form-control" placeholder="Votre adresse e-mail" type="email" value="{{ old('email') }}">
                        <span class="text-danger">
                            @error('email') {{ $message }}
                            @enderror
                        </span>
                    </div>
                    <div class="mb-4">
                        <label class="label-title">Mot de passe*</label>
                        <input name="password" required="" class="form-control " placeholder="Mot de passe" type="password" value="{{ old('password') }}">
                        <span class="text-danger">
                            @error('password') {{ $message }}
                            @enderror
                        </span>
                    </div>

                    <div class="mb-5">
                        <small>Vos données personnelles seront utilisées pour soutenir votre expérience sur ce site Web, pour gérer l'accès à votre compte et à d'autres fins décrites dans notre . <a href="privacy-policy.html">politique de confidentialité</a>.</small>
                    </div>
                   <div class="row">
                        <div class="text-left row">
                            <div class="col-md-6">
                                <button class="btn btn-primary btnhover w-100 me-2">Inscription</button>
                            </div>
                            <div class="col-md-6">
                                <a class="text-lowercase" data-bs-toggle="modal"  href="#login" role="button">J'ai déja un compte</a>
                            </div>
                        </div>
                   </div>

                </form>

            </div>

        </div>
        </div>
    </div>

@endsection


