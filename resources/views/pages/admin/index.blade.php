@extends('layouts.masters_admin')

@section('content')
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="row g-gs">
                    <div class=" col-md-3 border-right col-xxl-3">
                        <div class="card h-100">
                            <div class="d-flex d-lg-flex d-md-block align-items-center">
                                <div>
                                    <div class="d-inline-flex align-items-center">
                                        <h2 class="text-dark mb-1 font-weight-medium">{{ $nombre_abonne }}</h2>
                                        </div>
                                    <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Abonnés</h6>
                                </div>
                                <div class="ml-auto mt-md-3 mt-lg-0">
                                    <span class="opacity-7 text-muted"><i data-feather="users"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class=" col-md-3 border-right col-xxl-3">
                        <div class="card h-100">
                            <div class="d-flex d-lg-flex d-md-block align-items-center">
                                    <div>
                                        <div class="d-inline-flex align-items-center">
                                            <h2 class="text-dark mb-1 font-weight-medium">{{ $nombre_ouvrage }}</h2>
                                            </div>
                                        <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Ouvrage</h6>
                                    </div>
                                    <div class="ml-auto mt-md-3 mt-lg-0">
                                        <span class="opacity-7 text-muted"><i data-feather="users"></i></span>
                                    </div>
                            </div>
                        </div>
                    </div>
                    <div class=" col-md-3 border-right   col-xxl-3">
                        <div class="card h-100">
                            <div class="d-flex d-lg-flex d-md-block align-items-center">
                                <div>
                                    <div class="d-inline-flex align-items-center">
                                        <h2 class="text-dark mb-1 font-weight-medium">0</h2>
                                        </div>
                                    <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Ouvrages vendus</h6>
                                </div>
                                <div class="ml-auto mt-md-3 mt-lg-0">
                                    <span class="opacity-7 text-muted"><i data-feather="users"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class=" col-md-3 border-right  col-xxl-3">
                        <div class="card h-100">
                            <div class="d-flex d-lg-flex d-md-block align-items-center">
                                <div>
                                    <div class="d-inline-flex align-items-center">
                                        <h2 class=" text-center text-dark mb-1 font-weight-medium">0</h2>
                                        </div>
                                    <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Soldes</h6>
                                </div>
                                <div class="ml-auto mt-md-3 mt-lg-0">
                                    <span class="opacity-7 text-muted"><i data-feather="users"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xxl-6">
                        <div class="card h-100">
                            <div class="card-title-group card-header align-items-start">
                                <div class="card-title">
                                    <h4 class="title">Vue d'ensemble des catégories dominante</h4>
                                </div>
                                <div
                                    class="media media-middle media-circle media-sm text-bg-primary-soft">
                                    <em class="icon icon-md ni ni-user-alt-fill"></em>
                                </div>
                            </div>
                            <div class="card-body">

                                <div class="nk-chart-analytics-session-device mt-4"><canvas
                                        data-nk-chart="doughnut" id="sessionsDevice"></canvas></div>
                                <div
                                    class="chart-legend-group justify-content-around pt-4 flex-wrap gap g-2">
                                    <div class="chart-legend"><span class="dot bg-info"></span>
                                        <div class="chart-legend-text">
                                            <div class="title">Educations</div>
                                        </div>
                                    </div>
                                    <div class="chart-legend"><span class="dot bg-warning"></span>
                                        <div class="chart-legend-text">
                                            <div class="title">Arts</div>
                                        </div>
                                    </div>
                                    <div class="chart-legend"><span class="dot bg-success"></span>
                                        <div class="chart-legend-text">
                                            <div class="title">Poème</div>
                                        </div>
                                    </div>
                                    <div class="chart-legend"><span class="dot bg-purple"></span>
                                        <div class="chart-legend-text">
                                            <div class="title">Les autres</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xxl-6">
                        <div class="card h-100">
                            <div class="card-title-group card-header align-items-start">
                                <div class="card-title">
                                    <h4 class="title fs-3">Les commandes</h4>
                                </div>
                                <div
                                    class="media media-middle media-circle media-sm text-bg-primary-soft">
                                    <em class="icon icon-md ni ni-user-alt-fill"></em>
                                </div>
                            </div>
                            <div class="card-body">

                                <div class="nk-timeline nk-timeline-center mt-4">
                                    <div class="nk-timeline-group">
                                        <div class="nk-timeline-heading">
                                            <h6 class="overline-title">aujourd'hui</h6>
                                        </div>
                                        <ul class="nk-timeline-list">
                                            <li class="nk-timeline-item">
                                                <div class="nk-timeline-item-inner">
                                                    <div class="nk-timeline-symbol">
                                                        <div
                                                            class="media media-md media-middle media-circle text-bg-info">
                                                            <em class="icon ni ni-user"></em></div>
                                                    </div>
                                                    <div class="nk-timeline-content">
                                                        <p class="small"><strong></strong>
                                                             <strong></strong>
                                                            </p>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="nk-timeline-item">
                                                <div class="nk-timeline-item-inner">
                                                    <div class="nk-timeline-symbol">
                                                        <div
                                                            class="media media-md media-middle media-circle text-bg-warning">
                                                            <em class="icon ni ni-signout"></em></div>
                                                    </div>
                                                    <div class="nk-timeline-content">
                                                        <p class="small"> <strong>
                                                           </strong>
                                                            <strong></strong></p>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="nk-timeline-item">
                                                <div class="nk-timeline-item-inner">
                                                    <div class="nk-timeline-symbol">
                                                        <div
                                                            class="media media-md media-middle media-circle text-bg-success">
                                                            <em class="icon ni ni-file-text"></em></div>
                                                    </div>
                                                    <div class="nk-timeline-content">
                                                        <p class="small">
                                                            <strong></strong>

                                                            <strong></strong> </p>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="nk-timeline-group">
                                        <div class="nk-timeline-heading">
                                            <h6 class="overline-title">hier</h6>
                                        </div>
                                        <ul class="nk-timeline-list">
                                            <li class="nk-timeline-item">
                                                <div class="nk-timeline-item-inner">
                                                    <div class="nk-timeline-symbol">
                                                        <div
                                                            class="media media-md media-middle media-circle text-bg-info">
                                                            <em class="icon ni ni-shuffle"></em></div>
                                                    </div>
                                                    <div class="nk-timeline-content">
                                                        <p class="small"><strong></strong> </p>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="nk-timeline-item">
                                                <div class="nk-timeline-item-inner">
                                                    <div class="nk-timeline-symbol">
                                                        <div
                                                            class="media media-md media-middle media-circle text-bg-success">
                                                            <em class="icon ni ni-signout"></em></div>
                                                    </div>
                                                    <div class="nk-timeline-content">
                                                        <p class="small"> <strong>
                                                              </strong>
                                                            <strong></strong> </p>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12 grid-margin stretch-card">
                        <div class="card">
                          <div class="card-body">
                            <h4 class="titre-table">Listes des ouvrages</h4>
                            <a class="btn btn-primary " href="{{ route('form_ouvrage') }}">
                                Ajouter
                            </a>

                            <div class="table-responsive">
                              <table class="table table-striped">
                                    <thead>
                                    <tr>
                                        <th > #id </th>
                                        <th> Photo </th>
                                        <th> Nom de l'oeuvre </th>
                                        <th> Prix </th>
                                        <th> Date d'ajout </th>
                                        <th> Action </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($oeuvre as $item )
                                        <tr>
                                            <td >{{ $item->id }} </td>
                                            <td class="py-1">
                                            <img src="{{ $item->couverture1 }}" alt="image" />
                                            </td>
                                            <td > {{ $item->titre }} </td>
                                            <td >{{ $item->prixbas }} </td>
                                            <td >{{ $item->created_at }}  </td>
                                            <td class="text-center">
                                                <div class="dropdown">
                                                    <a href="#" class="btn btn-sm btn-icon btn-zoom me-n1"  data-bs-toggle="dropdown">
                                                    <em class="icon ni ni-more-v"></em>
                                                    </a>
                                                    <div   class="dropdown-menu dropdown-menu-sm dropdown-menu-end">

                                                        <div class="dropdown-content py-1">
                                                            <ul
                                                                class="link-list link-list-hover-bg-primary link-list-md">
                                                                <li>
                                                                    <a href="{{ route('edit_ouvrage',$item->id) }}">
                                                                        <em class="icon ni ni-edit"></em>
                                                                        <span>Modifier</span>
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="{{ route('delete_ouvrage',$item->id) }}">
                                                                        <em class="icon ni ni-trash"></em>
                                                                        <span>Supprimer</span>
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="{{ route('ouvrage_ready',$item->id) }}">
                                                                        <em class="icon ni ni-eye"></em>
                                                                        <span>Voir le detaille</span>
                                                                    </a>

                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                          </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('modal')

    <!-- SignIn modal3 content -->
    <div id="login-modal1" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">

                    @include('sweetalert::alert')

                    <form action="{{ route('add_ouvrage') }}" method="post" class="mb-4" enctype="multipart/form-data">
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
                                                                <input type="text" class="form-control" id="productname" name="name_auteur"  aria-describedby="inputGroup-sizing-sm" aria-label="small" placeholder="Nom de l'auteur">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="discount-price" class="form-label">
                                                               Fiche technique
                                                            </label>
                                                            <div class="form-control-wrap">
                                                                <input type="text" class="form-control" name="ftechnique" aria-describedby="inputGroup-sizing-sm" aria-label="small" id="discount-price" placeholder="Fiche technique">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="baseprice" class="form-label">Prix de base </label>
                                                            <div class="form-control-wrap">
                                                                <input type="text" class="form-control"id="baseprice" name="prixbase" aria-describedby="inputGroup-sizing-sm" aria-label="small"  placeholder="Prix de base">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="discount-price" class="form-label">
                                                               Prix bas
                                                            </label>
                                                            <div class="form-control-wrap">
                                                                <input type="text" class="form-control" name="prixbas" aria-describedby="inputGroup-sizing-sm" aria-label="small" id="discount-price" placeholder="Prix bas">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="discount-price" class="form-label">
                                                             Categorie / genre
                                                            </label>
                                                            <select class="form-select" name="category_id" id="category_id" aria-label="Default select example">
                                                                <option selected>Sélectionner une catégorie</option>

                                                                    @foreach ($oeuvre as $item )
                                                                      <option  value="{{ $item->id}}">{{ $item->category}}</option>
                                                                    @endforeach

                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="discount-price" class="form-label">
                                                               Titre de l'oeuvre
                                                            </label>
                                                            <div class="form-control-wrap">
                                                                <input type="text" class="form-control" name="titre" aria-describedby="inputGroup-sizing-sm" aria-label="small" id="discount-price" placeholder="Titre de l'oeuvre">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="vat-amount" class="form-label">Résumé</label>
                                                                <textarea class="form-control" name="resume" aria-describedby="inputGroup-sizing-sm" aria-label="small" placeholder="Résumé de l'oeuvre" id="exampleFormControlTextarea1" rows="3"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="sku" class="form-label">BIOGRAPHIE DE L'AUTEUR</label>
                                                                <textarea class="form-control" name="bioauteur" aria-describedby="inputGroup-sizing-sm" aria-label="small" placeholder="Biographie de l'auteur" id="exampleFormControlTextarea1" rows="3"></textarea>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="discount-price" class="form-label">
                                                              Télécharger l'oeuvre en PDF
                                                            </label>
                                                            <div class="form-control-wrap">
                                                                <input type="file" class="form-control" name="oeuvre_pdf"  aria-describedby="inputGroup-sizing-sm" aria-label="small" id="discount-price" placeholder="Télécharger l'oeuvre en pdf">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="discount-price" class="form-label">
                                                               Télécharger la première image de couverture
                                                            </label>
                                                            <div class="form-control-wrap">
                                                                <input type="file" class="form-control" name="couverture1"  aria-describedby="inputGroup-sizing-sm" aria-label="small" id="discount-price" placeholder="Télécharger l'image de couverture">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="discount-price" class="form-label">
                                                            Télécharger la deuxiéme image de couverture
                                                            </label>
                                                            <div class="form-control-wrap">
                                                                <input type="file" class="form-control" name="couverture2"  aria-describedby="inputGroup-sizing-sm" aria-label="small" id="discount-price" placeholder="Télecharger la deuxièmes image">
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
                                                <a href="{{ route('ouvrage_liste') }}" class="btn border-0">Retour</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
@endsection
