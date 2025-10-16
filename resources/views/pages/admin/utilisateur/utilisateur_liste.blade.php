@extends('layouts.masters_admin')

@section('content')

    <div class="nk-content">
        <div class="container">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="nk-block-head">
                        <div class="nk-block-head-between flex-wrap gap g-2">
                            <div class="nk-block-head-content">
                                <h2 class="nk-block-title">Liste des utilisateurs</h1>
                                    <nav>
                                        <ol class="breadcrumb breadcrumb-arrow mb-0">
                                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                                            <li class="breadcrumb-item"><a href="#">Gestion des utilisateurs</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">Utilisateurs
                                            </li>
                                        </ol>
                                    </nav>
                            </div>
                            <div class="nk-block-head-content">
                                <ul class="d-flex">
                                    <li>
                                        <a href="{{ route('form_utilisateur') }}" class="btn btn-primary d-none d-md-inline-flex">
                                            <em class="icon ni ni-plus"></em>
                                            <span>Ajouter un utilisateur</span>
                                        </a>
                                    </li>


                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="nk-block">
                        <div class="card">
                            <table class="datatable-init table" data-nk-container="table-responsive">
                                <thead class="table-light">
                                    <tr>
                                        <th class="tb-col"><span class="overline-title">Utilisateurs</span></th>
                                        <th class="tb-col"><span class="overline-title">Rôle</span>
                                        </th>
                                        <th class="tb-col tb-col-xxl"><span class="overline-title">Date d'ajout</span></th>
                                        <th class="tb-col"><span class="overline-title">Status</span></th>
                                        <th class="tb-col tb-col-end" data-sortable="false"><span
                                                class="overline-title">Action</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($user as $item)
                                        <tr>
                                            <td class="tb-col">
                                                <div class="media-group">
                                                    <div class="media-text">
                                                        <a href="user-profile.html"
                                                            class="title">{{ $item->name }}, {{$item->fname  }}
                                                        </a>
                                                        <span class="small text">
                                                            {{ $item->email }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="tb-col">{{ $item->role}}</td>
                                            <td class="tb-col tb-col-xxl">{{ $item->created_at }}</td>
                                            <td class="tb-col">
                                                <span   class="badge text-bg-warning-soft">Pending</span>
                                            </td>
                                            <td class="tb-col tb-col-end">
                                                <div class="dropdown"><a href="#"  class="btn btn-sm btn-icon modiffe btn-zoom me-n1"

                                                        data-bs-toggle="dropdown"><em
                                                            class="icon ni ni-more-v"></em></a>
                                                    <div
                                                        class="dropdown-menu dropdown-menu-sm dropdown-menu-end">
                                                        <div class="dropdown-content py-1">
                                                            <ul
                                                                class="link-list link-list-hover-bg-primary link-list-md">
                                                                <li><a href="{{ route('edit_utilisateur',$item->id) }}"><em
                                                                            class="icon ni ni-edit"></em><span>Modifier</span></a>
                                                                </li>
                                                                <li><a href="{{ route('delete_utilisateur',$item->id) }}"><em
                                                                            class="icon ni ni-trash"></em><span>Supprimer</span></a>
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
        </div>
    </div>

@endsection
