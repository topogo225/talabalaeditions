
@extends('layouts.masters_admin')

@section('content')

    <div class="container">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head">
                    <div class="nk-block-head-between flex-wrap gap g-2">
                        <div class="nk-block-head-content">
                            <h2 class="nk-block-title">Ouvrage</h2>
                                <nav>
                                    <ol class="breadcrumb breadcrumb-arrow mb-0">
                                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                                        <li class="breadcrumb-item"><a href="#">ecommerce</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Ouvrages
                                        </li>
                                    </ol>
                                </nav>
                        </div>
                        <div class="nk-block-head-content">
                            <ul class="d-flex">
                                <li>
                                <li>
                                    <a href="{{ route('form_ouvrage') }}" class="btn btn-primary d-md-inline-flex">
                                        <em  class="icon ni ni-plus"></em><span>Ajouter un ouvrage</span>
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
                                    <th class="tb-col">
                                        <span class="overline-title">Image</span>
                                    </th>
                                    <th class="tb-col tb-col-md">
                                        <span class="overline-title">Nom de l'auteur</span>
                                    </th>
                                    <th class="tb-col">
                                        <span class="overline-title">Titre de l'oeuvre</span>
                                    </th>
                                    <th class="tb-col tb-col-md">
                                        <span  class="overline-title">Prix</span>
                                    </th>

                                    <th class="tb-col">
                                        <span class="overline-title">Status</span>
                                    </th>
                                    <th class="tb-col tb-col-md">
                                        <span  class="overline-title">Categorie / genre</span>
                                    </th>
                                    <th class="tb-col">
                                        <span class="overline-title">Résumé de l'oeuvre</span>
                                    </th>
                                    <th class="tb-col">
                                        <span class="overline-title">Biographie de l'auteur</span>
                                    </th>
                                    <th class="tb-col tb-col-end" data-sortable="false">
                                        <span class="overline-title">actions</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($list as $item)

                                    <tr>
                                        @if ($item->couverture1 == null)
                                            <th scope="row">
                                                <div class="patient_thumb d-flex align-items-center">
                                                    <div class="student_list_img
                                                        mr_20">
                                                        <i class="fa fa-futbol-o fa-lg"></i>
                                                    </div>
                                                </div>
                                            </th>
                                          @else
                                            <th scope="row">
                                                <div class="patient_thumb d-flex align-items-center">
                                                    <div class="student_list_img
                                                        mr_20">
                                                        <img src="{{ $item->couverture1 }}" style="width: 100px" alt=""  srcset="">
                                                    </div>
                                                </div>
                                            </th>
                                         @endif

                                        <td class="tb-col "><span> {{ $item->name_auteur}}</span></td>
                                        <td class="tb-col tb-col-md  "><span>{{ $item->titre}}</span></td>
                                        <td class="tb-col tb-col-md "><span>{{ $item->prixbas}} </span> </td>
                                        <td class="tb-col">
                                            <span class="badge text-bg-success-soft ">Publié</span>
                                        </td>
                                        <td class="tb-col tb-col-md "><span>{{ $item->category}}</span></td>
                                        <td class="tb-col tb-col-md "><span>{{ $item->resume}}</span></td>
                                        <td class="tb-col tb-col-md "><span>{{ $item->bioauteur}}</span></td>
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
                                                                <a href="{{ route('edit_ouvrage',$item->rfk) }}">
                                                                    <em class="icon ni ni-edit"></em>
                                                                    <span>Modifier</span>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="{{ route('delete_ouvrage',$item->rfk) }}">
                                                                    <em class="icon ni ni-trash"></em>
                                                                    <span>Supprimer</span>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="{{ route('ouvrage_ready',$item->rfk) }}">
                                                                    <em class="icon ni ni-eye"></em>
                                                                    <span>Voir Le detaille</span>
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
                <br>
                {{ $list->links() }}
            </div>
        </div>

    </div>

@endsection
