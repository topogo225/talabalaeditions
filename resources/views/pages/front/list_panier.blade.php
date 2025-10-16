@extends('layouts.masters_front')

@section('content')
    <div class="page-wraper">
        <div class="page-content">
            <!-- inner page banner -->
                <div class="dz-bnr-inr overlay-secondary-dark dz-bnr-inr-sm" style="background-image:url({{ asset('assets/images/biblio.jpg') }});">
                    <div class="container">
                        <div class="dz-bnr-inr-entry">
                            <h1> Chariot</h1>
                            <nav aria-label="breadcrumb" class="breadcrumb-row">
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('front') }}"> Accueil</a></li>
                                    <li class="breadcrumb-item">Chariot</li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
                <!-- inner page banner End-->

            <!-- contact area -->
            <section class="content-inner shop-account">
                <!-- Product -->
                <div class="container">
                    <div class="row mb-5">
                        <div class="col-lg-12">
                            <div class="table-responsive">
                                <table class="table check-tbl">
                                    <thead>
                                        <tr>
                                            <th>Images</th>
                                            <th>Titre de l'oeuvre </th>
                                            <th>Prix ​unitaire</th>
                                            <th>Quantité</th>
                                            <th>Total</th>
                                            <th class="text-end">Retirer</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ( $cartItems as $item )
                                            <tr>
                                                <td class="product-item-img"><img src=" {{ $item->couverture1}}" alt=""></td>
                                                <td class="product-item-name"> {{ $item->titre}}</td>
                                                <td class="product-item-price"> {{ $item->prixbas}}</td>
                                                <td class="product-item-quantity">
                                                    <div class="quantity btn-quantity style-1 me-3">
                                                        <input id="demo_vertical2" type="text" value="1" name="demo_vertical2"/>
                                                    </div>
                                                </td>
                                                <td class="product-item-totle"> {{ $item->prixbas}}</td>
                                                <td class="product-item-close">
                                                    <span class="item-close">&times;</span>
                                                </td>
                                            </tr>

                                        @endforeach

                                    </tbody>
                                </table>

                                <div>
                                    <form action="{{ route('cart_clear') }}" method="POST">
                                      @csrf
                                      <button class="px-6 py-2 text-red-800 bg-red-300 btn btn-danger">Retirer tout</button>
                                    </form>
                                  </div>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="widget">
                                <form class="shop-form">
                                    <h4 class="widget-title">Calculer Frais de port</h4>
                                    <div class="form-group">
                                        <select class="default-select">
                                            <option selected>type de carte de crédit</option>
                                            <option value="1">Une autre option</option>
                                            <option value="2">Une option</option>
                                        </select>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-lg-6">
                                            <input type="text" class="form-control" placeholder="Titulaire de la carte">
                                        </div>
                                        <div class="form-group col-lg-6">
                                            <input type="text" class="form-control" placeholder="Numéro de Carte de Crédit">
                                        </div>
                                        <div class="form-group col-lg-6">
                                            <input type="" class="form-control" placeholder="07">
                                        </div>
                                        <div class="form-group col-lg-6">
                                            <input type="year" class="form-control" placeholder="07">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" placeholder="Code promo">
                                    </div>
                                    <div class="form-group">
                                        <a href="shop-cart.html" class="btn btn-primary btnhover" type="button">Apply Coupon</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="widget">
                                <h4 class="widget-title">Payer par:</h4>
                                    <img src="{{ asset('assets/images/orange.png') }}" class="w-100" alt="">
                                    <br>
                                    <br>
                                <div class="form-group  m-b25">
                                    <a href="shop-checkout.html" class="btn btn-primary btnhover w-100" type="button">PAYER</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product END -->
            </section>
            <!-- contact area End-->

        </div>
    </div>
@endsection
