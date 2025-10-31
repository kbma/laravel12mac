@extends('dashboard')

@section('page')
<form action="{{ route('categories.store') }}" method="POST" class="container mt-5 p-4 border rounded shadow" >
@csrf
  <h2 class="mb-4">Ajouter une categorie</h2>

  <!--,Categorie -->
  <div class="row mb-3">
    <div class="col-md-4">
      <label for="libelle" class="form-label">Libelle</label>
      <input type="text" class="form-control" id="libelle" name="libelle" placeholder="Hight tech" required>
    </div>
  
  </div>

  <!-- Boutons -->
  <div class="d-flex justify-content-end gap-2">
    <button type="reset" class="btn btn-outline-secondary">Annuler</button>
    <button type="submit" class="btn btn-primary">Ajouter la categorie</button>
  </div>
</form>

@endsection
