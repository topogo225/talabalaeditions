
@extends('layouts.masters_admin')

@section('content')
    <div class="nk-block-head">
        <div class="nk-block-head-between flex-wrap gap g-2">
            <div class="nk-block-head-content">
                <h2 class="nk-block-title">Ajout des abonnés</h1>
                <nav>
                    <ol class="breadcrumb breadcrumb-arrow mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin') }}">Accueil</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Liste des abonnés
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="nk-block-head-content">
                <ul class="d-flex">
                       <a href="{{ route('form_abonne') }}" class="btn btn-primary d-none d-md-inline-flex">
                            <em class="icon ni ni-plus"></em>
                            <span>Ajouter</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="titre-table">Listes des abonne</h4>
            <div class="table-responsive">
              <table class="table table-striped">
                    <thead>
                    <tr>
                        <th> #id </th>
                        <th> E-mail </th>
                        <th> Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                        @foreach ($abonne as $abon )
                            <tr>
                                <td class="tb-col tb-col-end">
                                    {{ $abon->id }}
                                </td>
                                <td class=" td-img py-1">
                                     {{ $abon->abonne }}
                                </td>
                                <td class="tb-col tb-col-end">
                                    <div class="dropdown">
                                        <a href="#" class="btn btn-sm btn-icon modiffe btn-zoom me-n1"  data-bs-toggle="dropdown">
                                        <em class="icon ni ni-more-v"></em>
                                        </a>
                                        <div   class="dropdown-menu dropdown-menu-sm dropdown-menu-end">
                                            <div class="dropdown-content py-1">
                                                <ul
                                                    class="link-list link-list-hover-bg-primary link-list-md">
                                                    <li>
                                                        <a href="{{ route('abonne_delete',$abon->id) }}">
                                                            <em class="icon ni ni-trash"></em>
                                                            <span>Supprimer</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
          </div>
        </div>
    </div>

@endsection
