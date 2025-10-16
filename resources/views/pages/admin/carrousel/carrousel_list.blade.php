

@extends('layouts.masters_admin')

@section('content')
    <div class="nk-block-head">
        <div class="nk-block-head-between flex-wrap gap g-2">
            <div class="nk-block-head-content">
                <h2 class="nk-block-title">Ajout des visuels du carrousel</h1>
                <nav>
                    <ol class="breadcrumb breadcrumb-arrow mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin') }}">Accueil</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Liste des administrateurs
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="nk-block-head-content">
                <ul class="d-flex">
                       <a href="{{ route('carrousel_list') }}" class="btn btn-primary d-none d-md-inline-flex">
                            <em class="icon ni ni-plus"></em>
                            <span>Voir les visuels</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="titre-table">Listes des visuels</h4>
            <div class="table-responsive">
              <table class="table table-striped">
                    <thead>
                    <tr>
                        <th> #id </th>
                        <th> Photos </th>
                        <th> Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                        @foreach ($slide as $carrou )
                            <tr>
                                <td class="tb-col tb-col-end">
                                    {{ $carrou->id }}
                                </td>
                                <td class=" td-img py-1">
                                    <img src="{{ $carrou->carrousel }}" class="carrousel" alt="image"/>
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
                                                        <a href="{{ route('delete_carrousel',$carrou->id) }}">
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
