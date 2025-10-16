@extends('layouts.masters_admin')

@section('content')
    <div class="container">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head">
                    <div class="nk-block-head-between flex-wrap gap g-2">
                        <div class="nk-block-head-content">
                            <h2 class="nk-block-title">Ajout d'un ouvrage</h1>
                                <nav>
                                    <ol class="breadcrumb breadcrumb-arrow mb-0">
                                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                                        <li class="breadcrumb-item"><a href="#">ecommerce</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Ajout d'un ouvrage</li>
                                    </ol>
                                </nav>
                        </div>
                        <div class="nk-block-head-content">
                            <ul class="d-flex">
                                <li>
                                    <a href="{{ route('collection_liste') }}" class="btn btn-primary d-none d-md-inline-flex">
                                    <em class="icon ni ni-eye"></em>
                                    <span>Voir La liste</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                   

                    <form action="{{ route('update_collection',$item->rfk) }}" method="post" class="mb-4" enctype="multipart/form-data ">

                        @csrf

                        <div class="row g-gs">
                            <div class="col-xxl-100">
                                <div class="gap gy-4">
                                    <div class="gap-col">
                                        <div class="card card-gutter-md">
                                            <div class="card-body">
                                                <div class="row g-gs">
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="productname"  class="form-label">Nom de l'auteur</label>
                                                            <div class="form-control-wrap">
                                                                <input type="text" class="form-control" value="{{ old('name') ?? $item->name_auteur}}" id="productname" name="name_auteur"  aria-describedby="inputGroup-sizing-sm" aria-label="small" placeholder="Nom de l'auteur">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="discount-price" class="form-label">
                                                            Fiche technique
                                                            </label>
                                                            <div class="form-control-wrap">
                                                                <input type="text" class="form-control" name="ftechnique" value="{{ old('name') ?? $item->ftechnique }}" aria-describedby="inputGroup-sizing-sm" aria-label="small" id="discount-price" placeholder="Fiche technique">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="baseprice" class="form-label">Prix </label>
                                                            <div class="form-control-wrap">
                                                                <input type="text" class="form-control"id="baseprice" name="prixbase" value="{{ old('name') ?? $item->prixbase }}" aria-describedby="inputGroup-sizing-sm" aria-label="small"  placeholder="Prix de base">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="discount-price" class="form-label">
                                                            Prix promo
                                                            </label>
                                                            <div class="form-control-wrap">
                                                                <input type="text" class="form-control" name="prixbas" value="{{ old('name') ?? $item->prixbas }}" aria-describedby="inputGroup-sizing-sm" aria-label="small" id="discount-price" placeholder="Prix bas">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    {{-- <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="discount-price" class="form-label">
                                                            Categorie / genre
                                                            </label>
                                                            <div class="form-control-wrap">
                                                                <input type="text" class="form-control" name="categorie" value="{{ old('name') ?? $item->categorie }}" aria-describedby="inputGroup-sizing-sm" aria-label="small" id="discount-price" placeholder="Categorie / genre">
                                                            </div>
                                                        </div>
                                                    </div> --}}
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="discount-price" class="form-label">
                                                            Titre de l'oeuvre
                                                            </label>
                                                            <div class="form-control-wrap">
                                                                <input type="text" class="form-control" name="titre"  value="{{ old('name') ?? $item->titre }}" aria-describedby="inputGroup-sizing-sm" aria-label="small" id="discount-price" placeholder="Titre de l'oeuvre">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="vat-amount" class="form-label">Résumé</label>
                                                                <textarea class="form-control" name="resume"  aria-describedby="inputGroup-sizing-sm" aria-label="small" placeholder="Résumé de l'oeuvre" id="exampleFormControlTextarea1" rows="3">
                                                                    {{ $item->resume }}
                                                                </textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="sku" class="form-label">BIOGRAPHIE DE L'AUTEUR</label>
                                                                <textarea class="form-control" name="bioauteur"  aria-describedby="inputGroup-sizing-sm" aria-label="small" placeholder="Biographie de l'auteur" id="exampleFormControlTextarea1" rows="3">

                                                                    {{ old('name') ?? $item->bioauteur }}
                                                                </textarea>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="discount-price" class="form-label">
                                                            Télécharger l'oeuvre en pdf
                                                            </label>
                                                            <div class="form-control-wrap">
                                                                <input type="file" class="form-control" name="ouvrage_pdf"  aria-describedby="inputGroup-sizing-sm" aria-label="small" id="discount-price" placeholder="Titre de l'oeuvre">
                                                            </div>
                                                            <div>
                                                                <a target="_blank" href="{{ $item->oeuvre_pdf}}">Télécharger l'oeuvre en pdf ici</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="discount-price" class="form-label">
                                                            Télécharger la première image de couverture
                                                            </label>
                                                            <div class="form-control-wrap">
                                                                <input type="file" class="form-control" name="couverture1"  aria-describedby="inputGroup-sizing-sm" aria-label="small" id="discount-price" placeholder="Titre de l'oeuvre">
                                                            </div>
                                                            <div>
                                                                <img src="{{ $item->couverture1 }}" width="100" alt="">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="discount-price" class="form-label">
                                                            Télécharger la deuxiéme image de couverture
                                                            </label>
                                                            <div class="form-control-wrap">
                                                                <input type="file" class="form-control" name="couverture2"   placeholder="Titre de l'oeuvre">
                                                            </div>
                                                            <div>
                                                                <img src="{{ $item->couverture2 }}"  width="100" alt="">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                       </div>
                                    </div>
                                    <div class="gap-col">
                                        <ul class="d-flex align-items-center gap g-3">
                                            <li>
                                                <button  type="submit"  class="btn  btn-lg btn-primary active">Enregistrer</button>
                                            </li>
                                            <li>
                                                <a href="{{ route('collection_liste') }}" class="btn border-0">Retour</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
