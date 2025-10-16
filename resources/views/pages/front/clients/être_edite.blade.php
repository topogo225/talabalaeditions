
@extends('layouts.masters_front')

@yield('modal')

@section('content')

  <div class="container mt-10">
    <div class="row">
        <div class="title">
            <h4>ENVOI DE MANUSCRITS</h4>
            <hr>
            <p>
            <strong>Vous pouvez nous soumettre vos manuscrits en utilisant le formulaire ci-dessous. </strong>
            Notre comité éditorial rend un avis sous un délai de 1 à 5 semaines pour les ouvrages en sciences humaines et de 6 à 8 semaines pour les ouvrages en littérature après réception du manuscrit.
            En sciences humaines et sociales ou pour les essais, votre manuscrit doit être impérativement complété par une table des matières.
            Vous recevrez un accusé de réception ou de non-conformité le cas échéant.
            Nous vous rappelons que vous pouvez également nous adresser vos projets d'acte de colloques en utilisant ce même formulaire.
            </p>

            <h4>
                FORMULAIRE DE DÉPOT
            </4>
            <hr>
        </div>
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
      <form action="{{ route('auteur_add') }}" method="post" enctype="multipart/form-data">

        @csrf

         <div class="mb-3">
            <label for="formGroupExampleInput" class="form-label">Nom *</label>
            <input type="text" class="form-control" name="name_editeur" id="formGroupExampleInput">
          </div>
          <div class="mb-3">
            <label for="formGroupExampleInput2" class="form-label">Prénoms *</label>
            <input type="text" class="form-control" name="prenoms_editeur" id="formGroupExampleInput2" >
          </div>
          <div class="mb-3">
            <label for="formGroupExampleInput2" class="form-label">Pseudonyme</label>
            <input type="text" class="form-control" name="pseudonyme" id="formGroupExampleInput2" >
          </div>
          <div class="mb-3">
            <label for="formGroupExampleInput2" class="form-label">Email *</label>
            <input type="email" class="form-control" name="email" id="formGroupExampleInput2" >
          </div>
          <div class="mb-3">
            <label for="formGroupExampleInput2" class="form-label">Téléphone *</label>
            <input type="text" class="form-control" name="phone" id="formGroupExampleInput2" >
          </div>
          <div class="mb-3">
            <label for="formGroupExampleInput2" class="form-label">Titre de l’ouvrage proposé *</label>
            <input type="text" class="form-control" name="titre_ouvrage" id="formGroupExampleInput2" >
          </div>
          <div class="mb-3">
            <label for="formGroupExampleInput2" class="form-label">Nature de l'ouvrage *</label>
            <select class="form-select" name="nature" aria-label="Default select example">
              <option selected>Nature de l'ouvrage *</option>
              <option value="Roman et nouvelle">Roman et nouvelle</option>
              <option value="Litérature de genres(roman historique, fantasy, science-fiction...)">Litérature de genres(roman historique, fantasy, science-fiction...)</option>
              <option value="Ecriture de soi litéraire (autobiographie, récit de voiyage)">Ecriture de soi litéraire (autobiographie, récit de voiyage)</option>
              <option value="Etudes / Essais">Etudes / Essais</option>
              <option value="Récit / Témoignages / Biographie">Récit / Témoignages / Biographie</option>
              <option value="Documents">Documents</option>
              <option value="Livres bilingues">Livres bilingues</option>
              <option value="Dictionnaires et méthodes">Dictionnaires et méthodes</option>
              <option value="Poési">Poési</option>
              <option value="Bande dessinée">Bande dessinée</option>
              <option value="Autres">Autres</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="manuscrit" class="form-label">Téléverser votre manuscrit (minimum 50 pages, au format doc,docx ou pdf)*</label>
            <input type="file" class="form-control" name="manuscrit" id="manuscrit" >
          </div>
          <div class="mb-3">
            <label for="resume" class="form-label">Téléverser un résumé, exemple : 4e de couverture (au format doc,docx ou pdf)*</label>
            <input type="file" class="form-control" name="resume" id="resume" >
          </div>
          <div class="mb-3">
            <label for="presentation" class="form-label">Téléverser votre présentation auteur (au format doc,docx ou pdf)*</label>
            <input type="file" class="form-control" name="presentation" id="presentation" >
          </div>
          <div class="button">
            <a class="btn btn-outline-primary" href="{{ route('front') }}">
                Retour
            </a>
            <button type="submit" class="btn btn-outline-secondary ">Envoyer</button>
          </div>
      </form>


    </div>
  </div>

@endsection
