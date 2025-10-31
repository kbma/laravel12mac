@extends('dashboard')
@section('page')
<div class="container mt-5 p-4  border rounded shadow">
  <h2 class="mb-4">Liste des Categories</h2>
  <table class="table table-hover table-bordered align-middle shadow-sm">
    <caption class="text-center">Tableau des categories enregistrés</caption>
    <thead class="table-light">
      <tr>
        <th scope="col">#</th>
        <th scope="col">Libelle</th>
        <th scope="col" class="text-center">Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($categories as $categorie)
      <tr>
        <th scope="row">{{ $categorie->id }}</th>
        <td>{{ $categorie->libelle }}</td>
        <td class="text-center">
          <a href="{{ route('categories.edit', $categorie) }}" class="btn btn-sm btn-warning">Modifier</a>

          <form action="{{ route('categories.destroy', $categorie) }}" method="POST" class="d-inline"
            onsubmit="return confirm('Voulez-vous vraiment supprimer ce client ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
          </form>

        </td>
      </tr>
      @empty
      <tr>
        <td colspan="8" class="text-center text-muted">Aucune categorie trouvée.</td>
      </tr>
      @endforelse

    </tbody>
  </table>

  <div class="row">
    <div class="d-flex justify-content-center mt-4">
      {{ $categories->links('pagination::bootstrap-4') }}
    </div>
  </div>

  <div class="text-end">
    <a href="{{ route('categories.create') }}" class="btn btn-primary">
      + Ajouter une categorie
    </a>
  </div>

</div>

@endsection
