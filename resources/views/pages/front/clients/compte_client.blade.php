

@extends('layouts.masters_front')


@section('content')
    <div class="page-content bg-grey">
        <section class="content-inner-1 border-bottom">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="title">Mes livres</h4>
                </div>
                {{-- <div class="filter-area m-b30">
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
                                <option>Newest</option>
                                <option>1 Day</option>
                                <option>1 Week</option>
                                <option>3 Weeks</option>
                                <option>1 Month</option>
                                <option>3 Months</option>
                            </select>
                        </div>
                    </div>
                </div> --}}
                {{-- <div class="acod-content collapse " id="collapseExample">
                    <div class="widget widget_services">
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox1">
                            <label class="form-check-label" for="productCheckBox1">
                                Architecture
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox2">
                            <label class="form-check-label" for="productCheckBox2">
                                Art
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox3">
                            <label class="form-check-label" for="productCheckBox3">
                                Action
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox4">
                            <label class="form-check-label" for="productCheckBox4">
                                Biography & Autobiography
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox5">
                            <label class="form-check-label" for="productCheckBox5">
                                Body, Mind & Spirit
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox6">
                            <label class="form-check-label" for="productCheckBox6">
                                Business & Economics
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox7">
                            <label class="form-check-label" for="productCheckBox7">
                                Children Fiction
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox8">
                            <label class="form-check-label" for="productCheckBox8">
                                Children Non-Fiction
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox9">
                            <label class="form-check-label" for="productCheckBox9">
                                Comics & Graphic Novels
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox10">
                            <label class="form-check-label" for="productCheckBox10">
                                Cooking
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox11">
                            <label class="form-check-label" for="productCheckBox11">
                                Crafts & Hobbies
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox12">
                            <label class="form-check-label" for="productCheckBox12">
                                Design
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox13">
                            <label class="form-check-label" for="productCheckBox13">
                                Drama
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox14">
                            <label class="form-check-label" for="productCheckBox14">
                                Education
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox15">
                            <label class="form-check-label" for="productCheckBox15">
                                Family & Relationships
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox16">
                            <label class="form-check-label" for="productCheckBox16">
                                Fiction
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox17">
                            <label class="form-check-label" for="productCheckBox17">
                                Foreign Language Study
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox18">
                            <label class="form-check-label" for="productCheckBox18">
                                Games
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox19">
                            <label class="form-check-label" for="productCheckBox19">
                                Gardening
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox20">
                            <label class="form-check-label" for="productCheckBox20">
                                Health & Fitness
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox21">
                            <label class="form-check-label" for="productCheckBox21">
                                History
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox22">
                            <label class="form-check-label" for="productCheckBox22">
                                House & Home
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox23">
                            <label class="form-check-label" for="productCheckBox23">
                                Humor
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox24">
                            <label class="form-check-label" for="productCheckBox24">
                                Literary Collections
                            </label>
                        </div>
                        <div class="form-check search-content">
                            <input class="form-check-input" type="checkbox" value="" id="productCheckBox25">
                            <label class="form-check-label" for="productCheckBox25">
                                Mathematics
                            </label>
                        </div>
                    </div>
                </div> --}}

                <div class="row book-grid-row">

                    @if (Auth::check())
                            @foreach ($mon_ouvrage as $item )
                                <div class="col-book style-1">
                                    <div class="dz-shop-card style-1">
                                        <div class="dz-media">
                                            <img src=" {{ $item->couverture1}}" width="100" alt="book">
                                        </div>
                                        <div class="dz-content">
                                            <h5 class="title"><a href="{{ route('view', $item->rfk) }}">{{ $item->titre}}</a></h5>
                                            <ul class="dz-tags">
                                                {{-- <li><a href="books-grid-view.html">{{ $item->category}}</a></li> --}}
                                            </ul>
                                            <div class="book-footer">
                                                <a href="{{ route('view', $item->rfk) }}" target="_blanc" class="btn btn-secondary box-btn btnhover btnhover2"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-book" viewBox="0 0 16 16">
                                                    <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811V2.828zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.687zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783z"/>
                                                </svg>Lire</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if(count($mon_ouvrage) == 0)
                        <div class="alert alert-danger" role="alert">
                            <h3 class="text-center">
                                Aucun ouvrage n'est disponible pour vous! 🤣
                            </h3>
                          </div>
                        @endif

                    @else
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-6 col-md-6 mb-4">
                                    <div class="login-area">
                                        <form action="{{ route('login_user') }}" method="post">

                                            @if (Session::has('success'))
                                                <div class="alerte alerte-success">{{ Session::get('seccuss') }}</div>
                                            @endif
                                            @if (Session::has('fail'))
                                                <div class="alerte alerte-danger">{{ Session::get('fail') }}</div>
                                            @endif

                                            @csrf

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
                    @endif
                </div>
            </div>
        </section>
        <!-- Client End-->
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
                            <form class="dzSubscribe style-1" action="{{ route('add_abonne') }}" method="post">
                                <div class="dzSubscribeMsg"></div>
                                <div class="form-group">
                                    <div class="input-group mb-0">
                                        <input name="abonne" required="required" type="abonne" class="form-control bg-transparent text-white" placeholder="Your Email Address">
                                        <div class="input-group-addon">
                                            <button name="submit" value="Submit" type="submit" class="btn btn-primary btnhover">
                                                <span>S'abonné</span>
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

{{-- @section('modal')


    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h1 class="modal-title fs-5" id="exampleModalLabel">Connexion</h1>
            </div>
            <div class="modal-body">
                <form action="{{ route('login_user') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Address email </label>
                        <input type="email" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" id="exampleFormControlInput1" placeholder="XXXXXXXXXX">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
            <a href="">Mot de passe oublier?</a>
            <button type="submit" class="btn btn-secondary">Connexion</button>
            </div>
        </div>
        </div>
    </div>


@endsection --}}
