@extends('dashboard')

@section('page')
<form action="{{ route('produits.store')}}" method="POST" class="container mt-5 p-4 border rounded shadow">
  @csrf
  <h2 class="mb-4">Ajouter un produit</h2>

  <!-- Nom et Prénom et Genre -->
  <div class="row mb-3">
    <div class="col-md-4">
      <label for="libelle" class="form-label">Libellé</label>
      <input type="text" name="libelle" class="form-control" value="{{ old('libelle') }}">
      @error('libelle')
      <div class="text-danger">{{ $message }}</div>
      @enderror

    </div>

    <div class="col-md-4">
      <label for="categorie_id" class="form-label">Catégorie</label>
      <select name="categorie_id" class="form-control">
        <option value="">-- Sélectionnez une catégorie --</option>
        @foreach ($categories as $cat)
        <option value="{{ $cat->id }}" {{ old('categorie_id') == $cat->id ? 'selected' : '' }}>
          {{ $cat->libelle }}
        </option>
        @endforeach
      </select>
      @error('categorie_id')
      <div class="text-danger">{{ $message }}</div>
      @enderror

    </div>
  </div>

  <div class="row mb-3">
    <div class="col-md-12">
      <label for="description" class="form-label">Description</label>
      <textarea name="description" class="form-control" maxlength="100">{{ old('description') }}</textarea>
      @error('description')
      <div class="text-danger">{{ $message }}</div>
      @enderror

    </div>

  </div>

  <!-- Boutons -->
  <div class="d-flex justify-content-end gap-2">
    <button type="reset" class="btn btn-outline-secondary">Annuler</button>
    <button type="submit" class="btn btn-primary">Ajouter le produit</button>
  </div>
</form>

@endsection
