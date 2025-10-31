@extends('dashboard')

@section('page')
<form action="{{ route('clients.update',$client) }}" method="POST"  class="container mt-5 p-4 border rounded shadow" >
@csrf
@method("PUT")

  <h2 class="mb-4">Modifier un client</h2>

  <div class="row mb-3">
            <div class="col-md-6">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" name="nom" id="nom" class="form-control" value="{{ $client->nom }}" required>
            </div>
            <div class="col-md-6">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" name="prenom" id="prenom" class="form-control" value="{{ $client->prenom }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label d-block">Genre</label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="genre" id="masculin" value="masculin" {{ $client->genre == 'masculin' ? 'checked' : '' }}>
                <label class="form-check-label" for="masculin">Masculin</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="genre" id="feminin" value="feminin" {{ $client->genre == 'feminin' ? 'checked' : '' }}>
                <label class="form-check-label" for="feminin">Féminin</label>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label for="tel" class="form-label">Téléphone</label>
                <input type="tel" name="tel" id="tel" class="form-control" value="{{ $client->tel }}" required>
            </div>
            <div class="col-md-4">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ $client->email }}" required>
            </div>
            <div class="col-md-4">
                <label for="ville" class="form-label">Ville</label>
                <input type="text" name="ville" id="ville" class="form-control" value="{{ $client->ville }}" required>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>

</form>

@endsection
