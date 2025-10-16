@extends('layouts.masters_admin')

@section('content')
<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="titre-table">Listes des comandes</h4>
        <div class="table-responsive">
          <table class="table table-striped">
                <thead>
                <tr>
                    <th> #id </th>
                    <th> Photo </th>
                    <th> Titre de l'oeuvre</th>
                    <th> Prix</th>
                    <th> quantité </th>
                    <th> Prix tatale </th>
                    <th> Email </th>
                    <th> date des commandes </th>
                </tr>
                </thead>
                <tbody>
                    @foreach ($commande as $items )
                        <tr>
                            <td class="tb-col tb-col-end">
                                {{ $items->id }}
                            </td>
                            <td class="py-1">
                                <img src="{{ $items->couverture1 }}" alt="image"/>
                            </td>
                            <td class="tb-col tb-col-end">
                                {{ $items->titre }}
                            </td>
                            <td class="tb-col tb-col-end">
                                {{ $items->prix }}
                            </td>
                            <td class="tb-col tb-col-end">
                                {{ $items->quantity }}
                            </td>
                            <td class="tb-col tb-col-end">
                                {{ $items->total}}
                            </td>
                            <td class="tb-col tb-col-end">
                                {{ $items->user_email}}
                            </td>
                            <td class="tb-col tb-col-end">
                                {{ $items->created_at}}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $commande->links() }}
        </div>
      </div>
    </div>
</div>
@endsection
