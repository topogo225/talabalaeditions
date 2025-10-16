
@extends('layouts.masters_admin')

@section('content')

    <div class="container">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head">
                    <div class="nk-block-head-between flex-wrap gap g-2">
                        <div class="nk-block-head-content">
                            <h2 class="nk-block-title">Ajout d'une actualité</h1>
                                <nav>
                                    <ol class="breadcrumb breadcrumb-arrow mb-0">
                                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                                        <li class="breadcrumb-item"><a href="#">ecommerce</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Ajout d'un ouvrage</li>
                                    </ol>
                                </nav>
                        </div>
                        <div class="nk-block-head-content">
                            <ul class="d-flex">
                                <li>
                                    <a href="{{ route('ouvrage_liste') }}" class="btn btn-primary d-none d-md-inline-flex">
                                       <em class="icon ni ni-eye"></em>
                                       <span>Voir La liste</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="nk-block">

                    @if ($msg = Session::get('error'))
                        <div class="alert alert-danger" role="alert">
                            {{$msg}}
                        </div>
                    @endif

                    @if ($msg = Session::get('success'))
                        <div class="alert alert-success" role="alert">
                            {{$msg}}
                        </div>
                    @endif


                    <form  action="{{ route('update_actualite', $item->id) }}" method="post" class="mb-4" >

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
                                                            <label for="productname" class="form-label">Titre</label>
                                                            <div class="form-control-wrap">
                                                                <input type="texte" class="form-control" id="titre_actualite"
                                                                value="{{ old('name') ?? $item->titre_actualite }}" name="titre_actualite"
                                                                aria-describedby="inputGroup-sizing-sm" aria-label="small"
                                                                placeholder="Titre de l'actualite">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="productname" class="form-label">Télécharger l'image</label>
                                                            <div class="form-control-wrap">
                                                                <input type="file" class="form-control" id="image" name="image_actualite"
                                                                  aria-describedby="inputGroup-sizing-sm"
                                                                aria-label="small" placeholder="Télécharger une image ici">
                                                            </div>
                                                            <img src="{{ $item->image_actualite }}" alt="" srcset="">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">

                                                            <label for="sku" class="form-label">Description</label>
                                                            <textarea  name="description"  id="description" >
                                                                {{ $item->description }}
                                                            </textarea>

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
                                                <a href="{{ route('actualite_liste') }}" class="btn border-0">Retour</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script>
        $('#description').summernote({
            placeholder: 'Description',
            tabsize: 2,
            height: 100
        });
    </script>
@endsection
