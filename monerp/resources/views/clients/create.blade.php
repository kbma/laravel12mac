@extends('dashboard')
@section('page')


<form action="{{ route('clients.save') }}" method="POST"  class="container mt-5 p-4 border rounded shadow" >
    @csrf
  
<h2 class="mb-4">Ajouter un client</h2>

  <!-- Nom et Prénom et Genre -->
  <div class="row mb-3">
    <div class="col-md-4">
      <label for="nom" class="form-label">Nom</label>
      <input type="text" class="form-control" id="nom" name="nom" placeholder="Ex : ABBASSI" required>
    </div>
    <div class="col-md-4">
      <label for="prenom" class="form-label">Prénom</label>
      <input type="text" class="form-control" id="prenom" name="prenom" placeholder="Ex : Kamel" required>
    </div>
    <div class="col-md-4">
    <label class="form-label d-block">Genre</label>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="genre" id="masculin" value="masculin" checked>
      <label class="form-check-label" for="masculin">Masculin</label>
    </div>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="genre" id="feminin" value="feminin">
      <label class="form-check-label" for="feminin">Féminin</label>
    </div>
    </div>
  </div>

 

  <!-- Email, Téléphone, Ville -->
  <div class="row mb-3">
    <div class="col-md-4">
      <label for="email" class="form-label">Email</label>
      <input type="email" class="form-control" id="email" name="email" placeholder="abbassi.kamel@gmail.com" required>
    </div>
    <div class="col-md-4">
      <label for="tel" class="form-label">Téléphone</label>
      <input type="tel" class="form-control" id="tel" name="tel" placeholder="+216 26 000 000" required>
    </div>
    <div class="col-md-4">
      <label for="ville" class="form-label">Ville</label>
      <input type="text" class="form-control" id="ville" name="ville" placeholder="Ex : Tunis" required>
    </div>
  </div>

  <!-- Adresse -->
  <div class="mb-3">
    <label for="adresse" class="form-label">Adresse</label>
    <input type="text" class="form-control" id="adresse" name="adresse" placeholder="Rue, numéro, quartier..." required>
  </div>

  <!-- Boutons -->
  <div class="d-flex justify-content-end gap-2">
    <button type="reset" class="btn btn-outline-secondary">Annuler</button>
    <button type="submit" class="btn btn-primary">Ajouter le client</button>
  </div>
</form>

@endsection
