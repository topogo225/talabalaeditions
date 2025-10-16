
@extends('layouts.masters_admin')

@section('content')

    <div class="container">

        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head">
                    <div class="nk-block-head-between flex-wrap gap g-2">
                        <div class="nk-block-head-content">
                            <h2 class="nk-block-title">Liste des actualités</h1>
                                <nav>
                                    <ol class="breadcrumb breadcrumb-arrow mb-0">
                                        <li class="breadcrumb-item"><a href="{{ route('admin') }}">Accueil</a></li>
                                        <li class="breadcrumb-item"><a href=""{{ route('actualite_liste') }}>Gestion des actualités</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Liste des actualités
                                        </li>
                                    </ol>
                                </nav>
                        </div>
                        <div class="nk-block-head-content">
                            <ul class="d-flex">

                                <li>
                                    <a href="{{ route('form_category') }}" class="btn btn-primary d-none d-md-inline-flex"
                                        >
                                        <em class="icon ni ni-plus"></em>

                                        <span>Ajouter une actualités</span>

                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="dataTable-top">
                    <div class="dataTable-dropdown">
                        <h5>Filtrer</h5>
                            <select class="dataTable-selector">
                                @for ($i = 5; $i <= 25; $i += 5)
                                  <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="dataTable-search">
                            <h5>Rechercher</h5>
                            <div class="input-group mb-3">
                                <input type="text" wire:model="filter_category" class="form-control" aria-label="Recipient's username" aria-describedby="button-addon2">
                                <button class="btn btn-outline-secondary" wire:click="search" type="button" id="button-addon2">Recherche</button>
                            </div>
                         </div>
                </div>
                <div class="nk-block">
                    <div class="card">
                        <table class="datatable-init table table-bordered  fs-1" data-nk-container="table-responsive">
                            <thead class="table-light">
                                <tr>
                                    <th class="tb-col"><span class="overline-title">ID</span></th>
                                    <th class="tb-col"><span class="overline-title">Images</span>
                                    <th class="tb-col"><span class="overline-title">Titres</span>
                                    <th class="tb-col"><span class="overline-title">Descriptions</span>
                                    </th>
                                    <th class="tb-col tb-col-end" data-sortable="false">
                                        <span class="overline-title">Actions  </span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($list as $item)
                                    <tr>
                                        <td class="tb-col">{{ $item->id}}</td>

                                        <td class="tb-col"><img src="{{ $item->image_actualite}}" alt=""></td>

                                        <td class="tb-col">{{ $item->titre_actualite}}</td>
                                        <td class="tb-col">{!! $item->description !!}</td>
                                        <td class="tb-col tb-col-end">
                                            <div class="dropdown"><a href="#"
                                                    class="btn btn-sm btn-icon modiffe btn-zoom me-n1"
                                                    data-bs-toggle="dropdown"><em
                                                        class="icon ni ni-more-v"></em></a>
                                                <div
                                                    class="dropdown-menu dropdown-menu-sm dropdown-menu-end">
                                                    <div class="dropdown-content py-1">
                                                        <ul
                                                            class="link-list link-list-hover-bg-primary link-list-md">
                                                            <li>
                                                                <a href="{{ route('edit_actualite',$item->id ) }}">
                                                                <em  class="icon ni ni-edit">
                                                                </em>
                                                                    <span>Modifier</span>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="{{ route('delete_actualite',$item->id) }}">
                                                                    <em class="icon ni ni-trash"></em>
                                                                    <span>Supprimer</span>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="{{ route('actualite_ready',$item->id) }}">
                                                                    <em class="icon ni ni-eye"></em>
                                                                    <span>
                                                                        Voir detail
                                                                    </span>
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
                <div class="dataTable-bottom">
                    <div class="dataTable-info">
                    </div>
                    <nav class="dataTable-pagination">
                       {{ $list->links() }}
                    </nav>
                </div>
            </div>
        </div>
    </div>
@endsection
