
@extends('layouts.masters_admin')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6 col-xl-6">
            <div class="white_box_tittle list_header m-0align-items-center">
                <div class="main-title mb-sm-15 mb-4">
                    <h3 class="m-0 nowrap">Modifier une Categorie</h3>
                </div>
            </div>

            <form  action="{{ route('category_update', $item->id) }}"  method="post" class="mb-4" >
                   @csrf
                    <div class="input-group input-group-lg mb-4">
                        <div class="input-group-text">
                            <span class=""id="inputGroup-sizing-sm">
                                La Categorie
                            </span>
                        </div>
                        <input type="text"  name="category" value="{{ old('name') ?? $item->category }}" placeholder="Ajouter une category" class="form-control" aria-label="small"
                            aria-describedby="inputGroup-sizing-sm">
                    </div>
                    <br>
                    <span style="color: red;">@error('name'){{ $message }} @enderror</span>

                    <div class="d-grid gap-2">
                        <button type="submit"  class="btn  btn-lg btn-primary active">Enregistrer</button>
                        <a href="{{ route('category_liste') }}"  class="btn btn-warning btn-lg">Retour à la liste</a>
                    </div>
            </form>
        </div>
    </div>

@endsection
