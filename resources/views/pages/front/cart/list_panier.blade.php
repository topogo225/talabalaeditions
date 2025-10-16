@extends('layouts.masters_front')

@yield('modal')


@section('content')
    <div class="page-wraper">
        <div class="page-content">
            <!-- inner page banner -->
                <div class="dz-bnr-inr overlay-secondary-dark dz-bnr-inr-sm" style="background-image:url({{ asset('assets/images/biblio.jpg') }});">
                    <div class="container">
                        <div class="dz-bnr-inr-entry">
                            <h1> Panier</h1>
                            <nav aria-label="breadcrumb" class="breadcrumb-row">
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('front') }}"><i class="fa fa-arrow-left"></i>Continuer a ajouter</a></li>
                                    <li class="breadcrumb-item">Panier</li>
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
                            @if ($message = Session::get('success'))
                                <div class="p-4 mb-3 bg-green-400 rounded">
                                    <p class="text-green-800">{{ $message }}</p>
                                </div>
                            @endif
                            <div class="table-responsive">

                                <table class="table check-tbl">
                                    <thead>
                                        <tr>
                                            <th style="width:100%">Produit</th>
                                            <th style="width:100%">Prix unitaire</th>
                                            <th style="width:100%">Quantité</th>
                                            <th style="width:100%">Prix par quantité</th>
                                            <th style="width:100%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $total = 0 @endphp
                                        @if(session('cart'))
                                            @foreach ( session('cart') as $id => $details)
                                            @php $total += $details['prix'] * $details['quantity'] @endphp
                                                <tr data-id="{{ $id }}">
                                                    <td class="product-item-img">
                                                        <div class="row">
                                                            <div class="col-sm-3">
                                                                 <img src="{{ $details['couverture1'] }}" width="100" height="100" alt="">
                                                            </div>
                                                            <div class="col-sm-5">
                                                                <h4 class="normagin">
                                                                    {{ $details['titre']}}
                                                                </h4>
                                                            </div>
                                                        </div>
                                                    </td>

                                                    <td class="product-item-price"> {{ $details['prix']}}F</td>
                                                    <td  data-th="quantity">
                                                            <input type="number" value="{{ $details['quantity'] }}" class="form-control quantity update_cart" min="1"/>
                                                    </td>
                                                    <td data-th="Subtotal">
                                                        {{ $details['prix'] * $details['quantity'] }} F
                                                    </td>
                                                    <td class="actions" >
                                                        <span  class="item-close">
                                                            <a href="{{ route('delete_in_cart',$details['id']) }}" onclick="return confirm('voulez-vous supprimer le produit')"><i class="fa fa-trash fa-2x"></i></a>
                                                        </span>
                                                    </td>

                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="5" class="text-right">
                                                <h3><strong>Total: {{ $total }} Fcfa</strong></h3>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="5">
                                                <form action="{{ route('commande',Route::current()->parameters('rfk')) }}" method="post">
                                                    @csrf


                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="statut_commande" id="lnumerique" value="livre numérique">
                                                        <label class="form-check-label" for="lnumerique"><strong>Cocher ce bouton avant de valider la commande</strong></label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <button  type="sutmit" class="btn btn-success">Valider ma commande</button>
                                                    </div>

                                                </form>

                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>

                                {{-- <div>
                                    <form action="{{ route('cart_clear') }}" method="POST">
                                     @csrf
                                       <button class="px-6 py-2 text-red-800 bg-red-300 btn btn-danger">Retirer</button>
                                    </form>
                                </div> --}}
                            </div>
                        </div>

                    </div>
                    <div class="row">

                        <div class="col-lg-6">
                            <div class="widget">
                                <h4 class="widget-title">Moyen de paiement</h4>
                                    <img src="{{ asset('assets/images/money.png') }}" class="w-100" alt="">
                                    <br>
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


{{-- @section('scripts')

    const formulaire = document.querySelector('#sectionForm');
    formulaire.onsubmit
@endsection --}}




