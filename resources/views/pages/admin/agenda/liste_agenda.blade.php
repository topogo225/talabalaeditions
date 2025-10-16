
@extends('layouts.masters_admin')

@section('content')

    <div class="container">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head">
                    <div class="nk-block-head-between flex-wrap gap g-2">
                        <div class="nk-block-head-content">
                            <h2 class="nk-block-title">Agenda</h2>
                                <nav>
                                    <ol class="breadcrumb breadcrumb-arrow mb-0">
                                        <li class="breadcrumb-item"><a href="#">Acceuil</a></li>
                                        <li class="breadcrumb-item"><a href="#">ecommerce</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Agenda
                                        </li>
                                    </ol>
                                </nav>
                        </div>
                        <div class="nk-block-head-content">
                            <ul class="d-flex">
                                <li>

                                <li><a href="{{ route('form_agenda') }}"  class="btn btn-primary d-none d-md-inline-flex">
                                        <em class="icon ni ni-plus"></em>
                                        <span>Ajouter un agenda</span>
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
                                        <span class="overline-title">Titre de l'événement</span>
                                    </th>
                                    <th class="tb-col">
                                        <span class="overline-title">Lieu</span>
                                    </th>
                                    <th class="tb-col tb-col-md">
                                        <span  class="overline-title">Date</span>
                                    </th>
                                    <th class="tb-col tb-col-md">
                                        <span  class="overline-title">Action</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($list as $item)
                                    <tr>
                                        @if ($item->visuel_event == null)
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
                                                        <img src="{{ $item->visuel_event }}" style="width: 100px" alt=""  srcset="">
                                                    </div>
                                                </div>
                                            </th>
                                         @endif
                                        <td class="tb-col fs-2"><span> {{ $item->titre_event}}</span></td>
                                        <td class="tb-col tb-col-md fs-2 "><span>{{ $item->lieu_event}}</span></td>
                                        <td class="tb-col tb-col-md fs-2"><span>{{ $item->date_event}} </span> </td>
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
                                                                <a href="{{ route('edit_agenda',$item->id) }}">
                                                                    <em class="icon ni ni-edit"></em>
                                                                    <span>Modifier</span>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="{{ route('delete_agenda',$item->id) }}">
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
    </div>

@endsection
