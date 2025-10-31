@extends('dashboard')

@section('page')

<div class="container mt-5 p-4  border rounded shadow">
<h2 class="mb-4">Modifier le produit</h2>
<form action="{{ route('produits.update', $produit) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="row mb-3">
            <div class="col-md-6">
            <label for="libelle" class="form-label">Libellé</label>
            <input type="text" name="libelle" id="libelle" class="form-control" 
                   value="{{ old('libelle', $produit->libelle) }}">
            @error('libelle')
                <div class="text-danger">{{ $message }}</div>
            @enderror

            </div>

            <div class="col-md-6">
                <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $produit->description) }}</textarea>
            @error('description')
                <div class="text-danger">{{ $message }}</div>
            @enderror

            </div>
        </div>

        <div class="mb-3">
        <label for="categorie_id" class="form-label">Catégorie</label>
            <select name="categorie_id" id="categorie_id" class="form-select">
                <option value="">-- Choisir --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" 
                        {{ old('categorie_id', $produit->categorie_id) == $cat->id ? 'selected' : '' }}>
                        {{ $cat->libelle }}
                    </option>
                @endforeach
            </select>
            @error('categorie_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror

        </div>

       

        <div class="d-flex justify-content-end gap-2">
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('produits.index') }}" class="btn btn-secondary">Annuler</a>

        </div>
    </form>
</div>


@endsection
    
                
