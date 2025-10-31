@extends('layout')

@section('content')

<div class="d-flex flex-wrap gap-3 mb-4">

    <!-- Clients Dropdown -->
    <div class="btn-group">
        <button type="button" class="btn btn-danger">Clients</button>
        <button type="button" class="btn btn-danger dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="visually-hidden">Toggle Dropdown</span>
        </button>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Ajouter</a></li>
            <li><a class="dropdown-item" href="#">Lister</a></li>
        </ul>
    </div>

    <!-- Catégories Dropdown -->
    <div class="btn-group">
        <button type="button" class="btn btn-primary">Catégories</button>
        <button type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="visually-hidden">Toggle Dropdown</span>
        </button>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Ajouter</a></li>
            <li><a class="dropdown-item" href="#">Lister</a></li>
        </ul>
    </div>

    <!-- Produits Dropdown -->
    <div class="btn-group">
        <button type="button" class="btn btn-success">Produits</button>
        <button type="button" class="btn btn-success dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="visually-hidden">Toggle Dropdown</span>
        </button>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Ajouter</a></li>
            <li><a class="dropdown-item" href="#">Lister</a></li>
        </ul>
    </div>

    <!-- Commandes Dropdown -->
    <div class="btn-group">
        <button type="button" class="btn btn-warning">Commandes</button>
        <button type="button" class="btn btn-warning dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="visually-hidden">Toggle Dropdown</span>
        </button>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Nouvelle commande</a></li>
            <li><a class="dropdown-item" href="#">Lister</a></li>
        </ul>
    </div>

    <!-- Historiques Dropdown -->
    <div class="btn-group">
        <button type="button" class="btn btn-info">Historiques</button>
        <button type="button" class="btn btn-info dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="visually-hidden">Toggle Dropdown</span>
        </button>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Ventes</a></li>
            <li><a class="dropdown-item" href="#">Commandes</a></li>
        </ul>
    </div>

</div>

@foreach(['success', 'error', 'warning', 'info'] as $type)
    @if(session($type))
        <div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
            {{ session($type) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
@endforeach


@yield('page')

@endsection
