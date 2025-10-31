
@extends('dashboard')

@section('page')

<div class="container mt-5 p-4 border rounded shadow ">

  <h2 class="mb-4">Liste des Clients</h2>

  <table class="table table-hover table-bordered align-middle shadow-sm">
    <caption class="text-center">Tableau des clients enregistrés</caption>
    <thead class="table-light">
      <tr>
        <th scope="col">#</th>
        <th scope="col">Nom</th>
        <th scope="col">Prénom</th>
        <th scope="col">Genre</th>
        <th scope="col">Téléphone</th>
        <th scope="col">Email</th>
        <th scope="col">Ville</th>
        <th scope="col" class="text-center">Actions</th>
      </tr>
    </thead>
    <tbody>
    @forelse($clients as $client)
    <tr>
        <th scope="row">{{ $client->id }}</th>
        <td>{{ $client->nom }}</td>
        <td>{{ $client->prenom }}</td>
        <td>{{ $client->genre }}</td>
        <td>{{ $client->tel }}</td>
        <td>{{ $client->email }}</td>
        <td>{{ $client->ville }}</td>
        
        <td class="text-center">
          <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-warning">Modifier</a>

          <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline"
            onsubmit="return confirm('Voulez-vous vraiment supprimer ce client ?');">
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
      {{ $clients->links('pagination::bootstrap-4') }}
    </div>
  </div>

  <div class="text-end">
    <a href="{{ route('clients.create') }}" class="btn btn-primary">
      + Ajouter un client
    </a>
  </div>

</div>

@endsection
