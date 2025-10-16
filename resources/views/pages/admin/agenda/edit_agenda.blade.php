
@extends('layouts.masters_admin')

@section('content')

    <div class="container">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head">
                    <div class="nk-block-head-between flex-wrap gap g-2">
                        <div class="nk-block-head-content">
                            <h2 class="nk-block-title">Ajout d'un agenda</h1>
                                <nav>
                                    <ol class="breadcrumb breadcrumb-arrow mb-0">
                                        <li class="breadcrumb-item"><a href="#">Acceuil</a></li>
                                        <li class="breadcrumb-item"><a href="#">ecommerce</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Agenda et événement des auteur</li>
                                    </ol>
                                </nav>
                        </div>
                        <div class="nk-block-head-content">
                            <ul class="d-flex">
                                <li>
                                    <a href="{{ route('agenda_liste') }}" class="btn btn-primary d-none d-md-inline-flex">
                                       <em class="icon ni ni-eye"></em>
                                       <span>Voir La liste</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="nk-block">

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


                    <form action="{{ route('update_agenda', $item->id) }}" method="post" class="mb-4" enctype="multipart/form-data">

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
                                                            <label for="productname"  class="form-label">Titre de l'événement</label>
                                                            <div class="form-control-wrap">
                                                                <input type="text" class="form-control" id="productname" name="titre_event" value="{{ old('name') ?? $item->titre_event}}"  aria-describedby="inputGroup-sizing-sm" aria-label="small" placeholder="Titre de l'événement">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="baseprice" class="form-label">Date de l'événement</label>
                                                            <div class="form-control-wrap">
                                                                <input type="text" class="form-control"id="baseprice" name="date_event" value="{{ old('name') ?? $item->date_event}}"  aria-describedby="inputGroup-sizing-sm" aria-label="small"  placeholder=" date de l'événement">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="discount-price" class="form-label">
                                                               Lieu
                                                            </label>
                                                            <div class="form-control-wrap">
                                                                <input type="text" class="form-control" name="lieu_event" value="{{ old('name') ?? $item->lieu_event}}"  aria-describedby="inputGroup-sizing-sm" aria-label="small" id="discount-price" placeholder="Lieu de l'événement">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="discount-price" class="form-label">
                                                               Télécharger le visuel
                                                            </label>
                                                            <div class="form-control-wrap">
                                                                <input type="file" class="form-control" name="visuel_event"  aria-describedby="inputGroup-sizing-sm" aria-label="small" id="discount-price" placeholder="Télécharger l'image de couverture">
                                                            </div>
                                                            <div>
                                                                <img src="{{ $item->visuel_event }}" width="100" alt="">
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
                                                <a href="{{ route('agenda_liste') }}" class="btn border-0">Retour</a>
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
