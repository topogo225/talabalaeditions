@extends('layouts.masters_front')

@section('content')
    <div class="page-wraper">
        <div id="loading-area" class="preloader-wrapper-1">
            <div class="preloader-inner">
                <div class="preloader-shade"></div>
                <div class="preloader-wrap"></div>
                <div class="preloader-wrap wrap2"></div>
                <div class="preloader-wrap wrap3"></div>
                <div class="preloader-wrap wrap4"></div>
                <div class="preloader-wrap wrap5"></div>
            </div>
        </div>
        <!-- Header End -->

        <div class="page-content bg-grey">
            <section class="content-inner-1 border-bottom">
                <div class="container">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="title">Oeuvre</h4>
                    </div>
                    <div class="filter-area m-b30">
                        <div class="grid-area">
                            <div class="shop-tab">
                                <ul class="nav text-center product-filter justify-content-end" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link" href="books-list.html" >
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 5H21C21.2652 5 21.5196 4.89464 21.7071 4.7071C21.8946 4.51957 22 4.26521 22 4C22 3.73478 21.8946 3.48043 21.7071 3.29289C21.5196 3.10536 21.2652 3 21 3H3C2.73478 3 2.48043 3.10536 2.29289 3.29289C2.10536 3.48043 2 3.73478 2 4C2 4.26521 2.10536 4.51957 2.29289 4.7071C2.48043 4.89464 2.73478 5 3 5Z" fill="#AAAAAA"></path>
                                            <path d="M3 13H21C21.2652 13 21.5196 12.8947 21.7071 12.7071C21.8946 12.5196 22 12.2652 22 12C22 11.7348 21.8946 11.4804 21.7071 11.2929C21.5196 11.1054 21.2652 11 21 11H3C2.73478 11 2.48043 11.1054 2.29289 11.2929C2.10536 11.4804 2 11.7348 2 12C2 12.2652 2.10536 12.5196 2.29289 12.7071C2.48043 12.8947 2.73478 13 3 13Z" fill="#AAAAAA"></path>
                                            <path d="M3 21H21C21.2652 21 21.5196 20.8947 21.7071 20.7071C21.8946 20.5196 22 20.2652 22 20C22 19.7348 21.8946 19.4804 21.7071 19.2929C21.5196 19.1054 21.2652 19 21 19H3C2.73478 19 2.48043 19.1054 2.29289 19.2929C2.10536 19.4804 2 19.7348 2 20C2 20.2652 2.10536 20.5196 2.29289 20.7071C2.48043 20.8947 2.73478 21 3 21Z" fill="#AAAAAA"></path>
                                            </svg>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="books-grid-view.html">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 11H10C10.2652 11 10.5196 10.8946 10.7071 10.7071C10.8946 10.5196 11 10.2652 11 10V3C11 2.73478 10.8946 2.48043 10.7071 2.29289C10.5196 2.10536 10.2652 2 10 2H3C2.73478 2 2.48043 2.10536 2.29289 2.29289C2.10536 2.48043 2 2.73478 2 3V10C2 10.2652 2.10536 10.5196 2.29289 10.7071C2.48043 10.8946 2.73478 11 3 11ZM4 4H9V9H4V4Z" fill="#AAAAAA"></path>
                                            <path d="M14 11H21C21.2652 11 21.5196 10.8946 21.7071 10.7071C21.8946 10.5196 22 10.2652 22 10V3C22 2.73478 21.8946 2.48043 21.7071 2.29289C21.5196 2.10536 21.2652 2 21 2H14C13.7348 2 13.4804 2.10536 13.2929 2.29289C13.1054 2.48043 13 2.73478 13 3V10C13 10.2652 13.1054 10.5196 13.2929 10.7071C13.4804 10.8946 13.7348 11 14 11ZM15 4H20V9H15V4Z" fill="#AAAAAA"></path>
                                            <path d="M3 22H10C10.2652 22 10.5196 21.8946 10.7071 21.7071C10.8946 21.5196 11 21.2652 11 21V14C11 13.7348 10.8946 13.4804 10.7071 13.2929C10.5196 13.1054 10.2652 13 10 13H3C2.73478 13 2.48043 13.1054 2.29289 13.2929C2.10536 13.4804 2 13.7348 2 14V21C2 21.2652 2.10536 21.5196 2.29289 21.7071C2.48043 21.8946 2.73478 22 3 22ZM4 15H9V20H4V15Z" fill="#AAAAAA"></path>
                                            <path d="M14 22H21C21.2652 22 21.5196 21.8946 21.7071 21.7071C21.8946 21.5196 22 21.2652 22 21V14C22 13.7348 21.8946 13.4804 21.7071 13.2929C21.5196 13.1054 21.2652 13 21 13H14C13.7348 13 13.4804 13.1054 13.2929 13.2929C13.1054 13.4804 13 13.7348 13 14V21C13 21.2652 13.1054 21.5196 13.2929 21.7071C13.4804 21.8946 13.7348 22 14 22ZM15 15H20V20H15V15Z" fill="#AAAAAA"></path>
                                            </svg>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="books-grid-view-sidebar.html">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 22H21C21.2652 22 21.5196 21.8946 21.7071 21.7071C21.8946 21.5196 22 21.2652 22 21V3C22 2.73478 21.8946 2.48043 21.7071 2.29289C21.5196 2.10536 21.2652 2 21 2H3C2.73478 2 2.48043 2.10536 2.29289 2.29289C2.10536 2.48043 2 2.73478 2 3V21C2 21.2652 2.10536 21.5196 2.29289 21.7071C2.48043 21.8946 2.73478 22 3 22ZM13 4H20V11H13V4ZM13 13H20V20H13V13ZM4 4H11V20H4V4Z" fill="#AAAAAA"></path>
                                            </svg>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="category">
                            <div class="filter-category">
                                <a data-bs-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
                                    <i class="fas fa-list me-2"></i>
                                    Categories
                                </a>
                            </div>
                            <div class="form-group">
                                <i class="fas fa-sort-amount-down me-2 text-secondary"></i>
                                <select class="default-select">
                                    <option>le plus récent</option>
                                    <option>1 Jour</option>
                                    <option>1 semaine</option>
                                    <option>3 semaines</option>
                                    <option>1 mois</option>
                                    <option>3 mois</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="acod-content collapse " id="collapseExample">
                        <div class="widget widget_services">
                            <div class="form-check search-content">
                                @foreach ($category as $items )
                                <div class="footer-col-book">
                                    <ul>
                                        <li>
                                            <a href="{{ route('category',$items->rfk)}}">{{ $items->category }}</a>
                                        </li>
                                    </ul>
                                </div>
                                @endforeach

                            </div>
                        </div>
                    </div>

                    <div class="row book-grid-row">
                        @foreach ($list as $item )
                          <div class="col-book style-1">
                                <div class="dz-shop-card style-1">
                                    <div class="dz-media">
                                        <a href="{{ route('detaille_ouvrage', $item->rfk) }}">
                                            <img src=" {{ $item->couverture1}}" width="100" alt="book">
                                        </a>
                                    </div>
                                    <div class="bookmark-btn style-2">
                                        <input class="form-check-input" type="checkbox" id="flexCheckDefault2">
                                        <label class="form-check-label" for="flexCheckDefault2">
                                            <i class="flaticon-heart"></i>
                                        </label>
                                    </div>
                                    <div class="dz-content">
                                        <h5 class="title"><a href="books-grid-view.html">{{ $item->titre}}</a></h5>
                                        <ul class="dz-tags">
                                            <li><a href="books-grid-view.html">{{ $item->category}}</a></li>
                                        </ul>
                                        <ul class="dz-rating">
                                            <li><i class="flaticon-star text-yellow"></i></li>
                                            <li><i class="flaticon-star text-yellow"></i></li>
                                            <li><i class="flaticon-star text-yellow"></i></li>
                                            <li><i class="flaticon-star text-yellow"></i></li>
                                            <li><i class="flaticon-star text-yellow"></i></li>
                                        </ul>
                                        <div class="book-footer">
                                            <div class="price">
                                                <span class="price-num">{{ $item->prixbas}} Fcfa</span>
                                                <del>{{ $item->prixbase}} Fcfa</del>
                                            </div>
                                            <a href="{{ route('collection_add_panier',$item->id) }}" class="btn btn-secondary add-to-cart-btn btnhover btnhover2 " role="button"><i class="flaticon-shopping-cart-1 m-r10"></i> Ajouter au panier</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                       @endforeach
                    </div>
                    <div class="row page mt-0">
                        <div class="col-md-6">
                        {{ $list->links() }}
                        </div>
                    </div>
                </div>
            </section>

            <!-- Client Start-->
            <div class="bg-white py-5">
                <div class="container">
                <!--Client Swiper -->
                    {{-- <div class="swiper client-swiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide"><img src=" {{ asset('assets/images/client/client1.sv') }}g" alt="client"></div>
                            <div class="swiper-slide"><img src=" {{ asset('assets/images/client/client2.svg') }}" alt="client"></div>
                            <div class="swiper-slide"><img src="{{ asset('assets/images/client/client3.svg') }}" alt="client"></div>
                            <div class="swiper-slide"><img src="{{ asset('assets/images/client/client4.svg') }}" alt="client"></div>
                            <div class="swiper-slide"><img src="{{ asset('assets/images/client/client5.svg') }}" alt="client"></div>
                        </div>
                    </div> --}}
                </div>
            </div>
            <!-- Client End-->

            <!-- Newsletter -->
            <section class="py-5 newsletter-wrapper" style="background-image: url('{{ asset('assets/images/background/bg1.jpg') }}'); background-size: cover;">
                <div class="container">
                    <div class="subscride-inner">
                        <div class="row style-1 justify-content-xl-between justify-content-lg-center align-items-center text-xl-start text-center">
                            <div class="col-xl-7 col-lg-12">
                                <div class="section-head mb-0">
                                    <h2 class="title text-white my-lg-3 mt-0">Abonnez-vous à notre newsletter pour les dernières mises à jour de livres</h2>
                                </div>
                            </div>
                            <div class="col-xl-5 col-lg-6">
                                <form class="dzSubscribe style-1" action="https://makaanlelo.com/tf_products_007/bookland/xhtml/script/mailchamp.php" method="post">
                                    <div class="dzSubscribeMsg"></div>
                                    <div class="form-group">
                                        <div class="input-group mb-0">
                                            <input name="dzEmail" required="required" type="email" class="form-control bg-transparent text-white" placeholder="Votre adresse e-mail">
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

        </div>

        <!-- Footer -->
        <footer class="site-footer style-1">
            <!-- Footer Category -->
            <div class="footer-category">
                <div class="container">
                    <div class="category-toggle">
                        <a href="javascript:void(0);" class="toggle-btn">Catégories de livres</a>
                        <div class="toggle-items row book-grid-row">
                            <div class="footer-col-book">
                                @foreach ($list as $items)
                                    <ul>
                                        <li>
                                            <a href="books-grid-view.html">{{ $items->category }}</a>
                                        </li>
                                    </ul>
                                @endforeach

                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Footer Bottom -->
            {{-- <div class="footer-bottom">
                <div class="container">
                    <div class="row fb-inner">
                        <div class="col-lg-6 col-md-12 text-start">
                            <p class="copyright-text">Bookland Book Store Ecommerce Website - © 2022 All Rights Reserved</p>
                        </div>
                        <div class="col-lg-6 col-md-12 text-end">
                            <p>Made with <span class="heart"></span> by <a href="https://dexignzone.com/">DexignZone</a></p>
                        </div>
                    </div>
                </div>
            </div> --}}
            <!-- Footer Bottom End -->

        </footer>
        <!-- Footer End -->

        <button class="scroltop" type="button"><i class="fas fa-arrow-up"></i></button>
    </div>
@endsection
