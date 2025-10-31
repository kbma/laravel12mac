@extends('dashboard')

@section('page')

<div class="container mt-5 p-4  border rounded shadow">

  <h2 class="mb-4">Liste des produits</h2>
  <a href="{{ route('produits.create') }}" class="btn btn-primary mb-3">+ Ajouter un produit</a>

  <table class="table table-hover table-bordered align-middle shadow-sm">
    <caption class="text-center">Tableau des clients enregistrés</caption>
    <thead class="table-light">
      <tr>
        <th scope="col">#</th>
        <th scope="col">Libellé</th>
        <th scope="col">Description</th>
        <th scope="col">Catégorie</th>
        <th scope="col" class="text-center">Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($produits as $produit)
      <tr>
        <th scope="row">{{ $produit->id }}</th>
        <td>{{ $produit->libelle }}</td>
        <td>{{ $produit->description }}</td>
        <td>{{ $produit->categorie->libelle }}</td>

        <td class="text-center">
          <a href="{{ route('produits.edit', $produit) }}" class="btn btn-sm btn-warning">Modifier</a>

          <form action="{{ route('produits.destroy', $produit) }}" method="POST" class="d-inline"
            onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
          </form>

        </td>
      </tr>
      @empty
      <tr>
        <td colspan="8" class="text-center text-muted">Aucun client trouvé.</td>
      </tr>
      @endforelse

    </tbody>
  </table>

  <div class="row">
    <div class="d-flex justify-content-center mt-4">
      {{ $produits->links('pagination::bootstrap-4') }}
    </div>
  </div>

  <div class="text-end">
    <a href="{{ route('produits.create') }}" class="btn btn-primary">
      + Ajouter un produit
    </a>
  </div>

</div>

@endsection
  
