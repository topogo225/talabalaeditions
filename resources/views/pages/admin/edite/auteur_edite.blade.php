@extends('layouts.masters_admin')

@section('content')
<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="titre-table">Listes </h4>
        <div class="table-responsive">
          <table class="table table-striped">
                <thead>
                <tr>
                    <th> #id </th>
                    <th> Nom </th>
                    <th> Prénoms</th>
                    <th> pseudonyme</th>
                    <th> E-mail </th>
                    <th> Numéro  </th>
                    <th> Titre de l'oeuvre </th>
                    <th> Nature</th>
                    <th> Action </th>
                </tr>
                </thead>
                <tbody>
                    @foreach ($edit as $items )
                        <tr>
                            <td class="tb-col tb-col-end">
                                {{ $items->id }}
                            </td>
                            <td class="py-1">
                               {{ $items->name_editeur }}
                            </td>
                            <td class="tb-col tb-col-end">
                                {{ $items->prenoms_editeur }}
                            </td>
                            <td class="tb-col tb-col-end">
                                {{ $items->pseudonyme }}
                            </td>
                            <td class="tb-col tb-col-end">
                                {{ $items->email }}
                            </td>
                            <td class="tb-col tb-col-end">
                                {{ $items->phone}}
                            </td>
                            <td class="tb-col tb-col-end">
                                {{ $items->titre_ouvrage}}
                            </td>
                            <td class="tb-col tb-col-end">
                                {{ $items->nature}}
                            </td>
                            <td class="tb-col tb-col-end">
                                <div class="dropdown"><a href="#"
                                    class="btn btn-sm btn-icon modiffe btn-zoom me-n1"
                                    data-bs-toggle="dropdown"><em
                                        class="icon ni ni-more-v"></em></a>
                                <div
                                    class="dropdown-menu dropdown-menu-sm  dropdown-menu-end">
                                    <div class="dropdown-content py-1">
                                        <ul
                                            class="link-list link-list-hover-bg-primary link-list-md">

                                            <li>
                                                <a href="{{ route('delete_auteur',$items->rfk) }}">
                                                    <em class="icon ni ni-trash"></em>
                                                    <span>Supprimer</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('auteur_ready',$items->rfk) }}">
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
    </div>
</div>
@endsection
