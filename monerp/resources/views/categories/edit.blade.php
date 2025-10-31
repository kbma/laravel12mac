@extends('dashboard')

@section('page')

<form action="{{ route('categories.update',$categorie) }}" method="POST" class="container mt-5 p-4 border rounded shadow">
    @csrf
    @method("PUT")
    <h2 class="mb-4">Modifier une categorie</h2>

    <div class="row mb-3">
        <div class="col-md-6">
            <label for="libelle" class="form-label">Libelle</label>
            <input type="text" name="libelle" id="libelle" class="form-control" value="{{ $categorie->libelle }}" required>
        </div>

    </div>


    <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Annuler</a>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </div>

</form>

@endsection

