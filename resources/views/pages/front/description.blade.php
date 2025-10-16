@extends('layouts.masters_front')

@section('content')
<div class="page-content bg-white">
    <!--banner-->
    <div class="dz-bnr-inr overlay-secondary-dark dz-bnr-inr-sm" style="background-image:url({{ asset('assets/images/biblio.jpg') }});">
        <div class="container">
            <div class="dz-bnr-inr-entry">
                <h1>Qui nous sommes-nous?</h1>
                <nav aria-label="breadcrumb" class="breadcrumb-row">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html"> Accueil</a></li>
                        <li class="breadcrumb-item">Qui nous sommes-nous?</li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <!--Our Mission Section-->
    <section class="content-inner overlay-white-middle">
        <div class="container">
            <div class="row about-style1 align-items-center">
                <div class="col-lg-6 m-b30">
                    <div class="row sp10 about-thumb">
                        <div class="col-sm-6 aos-item" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                            <div class="split-box">
                                <div>
                                    <img class="m-b30" src="{{ asset('assets/images/about/about1.jpg') }}" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="split-box ">
                                <div>
                                    <img class="m-b20 aos-item" src="{{ asset('assets/images/about/about2.jpg') }}" alt="" data-aos="fade-up" data-aos-duration="800" data-aos-delay="500">
                                </div>
                            </div>
                            <div class="exp-bx aos-item"  data-aos="fade-up" data-aos-duration="800" data-aos-delay="500">
                                <div class="exp-head">
                                    <div class="counter-num">
                                        <h2><span class="counter">50</span><small>+</small></h2>
                                    </div>
                                    <h6 class="title">Années d'experience</h6>
                                </div>
                                <div class="exp-info">
                                    <ul class="list-check primary">
                                        <li>impression</li>
                                        <li>Editions</li>
                                        <li>Conception</li>
                                        <li>Publication</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 m-b30 aos-item" data-aos="fade-up" data-aos-duration="800" data-aos-delay="500">
                    <div class="about-content px-lg-4">
                        <div class="section-head style-1">
                            <h2 class="title">A propos de nous</h2>
                            <p>Maison d'éditons spécialisée dans : L'impression sur tout support L' éditions d'œuvres et d'ouvrages La conception de Livres, Manuels scolaires et universitaires La publication de Livres, Manuels scolaires et universitaires</p>
                        </div>
                        <a href="{{ route('contact') }}" class="btn btn-primary btnhover shadow-primary">Contactez-nous</a>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <!-- Testimonial -->
    <section class="content-inner-1 testimonial-wrapper">
        <div class="container">
            <div class="testimonial">
                <div class="section-head book-align">
                    <div>
                        <h2 class="title mb-0">Les membres de l'entreprise</h2>
                        <p class="m-b0">Maison d'éditons spécialisée dans : L'impression sur tout support L' éditions d'œuvres et d'ouvrages La conception de Livres, Manuels scolaires et universitaires La publication de Livres, Manuels scolaires et universitaires</p>
                    </div>
                    <div class="pagination-align style-1">
                        <div class="testimonial-button-prev swiper-button-prev"><i class="fa-solid fa-angle-left"></i></div>
                        <div class="testimonial-button-next swiper-button-next"><i class="fa-solid fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="swiper-container testimonial-swiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="testimonial-1">
                        <div class="testimonial-info">

                            <div class="testimonial-text">
                                <p>Maison d'éditons spécialisée dans : L'impression sur tout support L' éditions d'œuvres et d'ouvrages La conception de Livres, Manuels scolaires et universitaires La publication de Livres, Manuels scolaires et universitaires</p>
                            </div>
                            <div class="testimonial-detail">
                                <div class="testimonial-pic">
                                    <img src="{{ asset('assets/images/testimonial/testimonial2.jpg') }}" alt="">
                                </div>
                                <div class="info-right">
                                    <h6 class="testimonial-name">Jason Huang</h6>
                                    <span class="testimonial-position">Book Lovers</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="testimonial-1">
                        <div class="testimonial-info">

                            <div class="testimonial-text">
                                <p>Maison d'éditons spécialisée dans : L'impression sur tout support L' éditions d'œuvres et d'ouvrages La conception de Livres, Manuels scolaires et universitaires La publication de Livres, Manuels scolaires et universitaires</p>
                            </div>
                            <div class="testimonial-detail">
                                <div class="testimonial-pic radius">
                                    <img src="{{ asset('assets/images/testimonial/testimonial2.jpg') }}" alt="">
                                </div>
                                <div>
                                    <h6 class="testimonial-name">Miranda Lee</h6>
                                    <span class="testimonial-position">Book Lovers</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="testimonial-1">
                        <div class="testimonial-info">

                            <div class="testimonial-text">
                                <p>Maison d'éditons spécialisée dans : L'impression sur tout support L' éditions d'œuvres et d'ouvrages La conception de Livres, Manuels scolaires et universitaires La publication de Livres, Manuels scolaires et universitaires</p>
                            </div>
                            <div class="testimonial-detail">
                                <div class="testimonial-pic radius">
                                    <img src="{{ asset('assets/images/testimonial/testimonial2.jpg') }}" alt="">
                                </div>
                                <div>
                                    <h6 class="testimonial-name">DAVID YOUANT</h6>
                                    <span class="testimonial-position">DG</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="testimonial-1">
                        <div class="testimonial-info">

                            <div class="testimonial-text">
                                <p>Maison d'éditons spécialisée dans : L'impression sur tout support L' éditions d'œuvres et d'ouvrages La conception de Livres, Manuels scolaires et universitaires La publication de Livres, Manuels scolaires et universitaires</p>
                            </div>
                            <div class="testimonial-detail">
                                <div class="testimonial-pic radius">
                                    <img src="{{ asset('assets/images/testimonial/testimonial2.jpg') }}" alt="">
                                </div>
                                <div>
                                    <h6 class="testimonial-name">DAVID YOUANT</h6>
                                    <span class="testimonial-position">DG</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="testimonial-1">
                        <div class="testimonial-info">

                            <div class="testimonial-text">
                                <p>Maison d'éditons spécialisée dans : L'impression sur tout support L' éditions d'œuvres et d'ouvrages La conception de Livres, Manuels scolaires et universitaires La publication de Livres, Manuels scolaires et universitaires</p>
                            </div>
                            <div class="testimonial-detail">
                                <div class="testimonial-pic radius">
                                    <img src="{{ asset('assets/images/testimonial/testimonial2.jpg') }}" alt="">
                                </div>
                                <div>
                                    <h6 class="testimonial-name">DAVID YOUANT</h6>
                                    <span class="testimonial-position">DG</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="testimonial-1">
                        <div class="testimonial-info">

                            <div class="testimonial-text">
                                <p>Maison d'éditons spécialisée dans : L'impression sur tout support L' éditions d'œuvres et d'ouvrages La conception de Livres, Manuels scolaires et universitaires La publication de Livres, Manuels scolaires et universitaires</p>
                            </div>
                            <div class="testimonial-detail">
                                <div class="testimonial-pic">
                                    <img src="{{ asset('assets/images/testimonial/testimonial1.jpg') }}" alt="">
                                </div>
                                <div class="info-right">
                                    <h6 class="testimonial-name">DAVID YOUANT</h6>
                                    <span class="testimonial-position">DG</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Testimonial End -->


    <!-- Newsletter -->
    <section class="py-5 newsletter-wrapper" style="background-image:url({{ asset('assets/images/biblio.jpg') }}); background-size: cover;">
        <div class="container">
            <div class="subscride-inner">
                <div class="row style-1 justify-content-xl-between justify-content-lg-center align-items-center text-xl-start text-center">
                    <div class="col-xl-7 col-lg-12">
                        <div class="section-head mb-0">
                            <h2 class="title text-white my-lg-3 mt-0">Abonnez-vous à notre newsletter pour les dernières mises à jour de livres</h2>
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-6">
                        <form class="dzSubscribe style-1" action="{{ route('add_abonne') }}"method="post">
                            <div class="dzSubscribeMsg"></div>
                            <div class="form-group">
                                <div class="input-group mb-0">
                                    <input name="dzEmail" required="required" type="email" class="form-control bg-transparent text-white" placeholder="Votre adresse e-mail">
                                    <div class="input-group-addon">
                                        <button name="submit" value="Submit" type="submit" class="btn btn-primary btnhover">
                                            <span>S'ABONNER</span>
                                            <div wire:loading wire:target="update" class="spinner-border text-danger " role="status">
                                                <span class="sr-only">Loading...</span>
                                            </div>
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

</div>

@endsection
