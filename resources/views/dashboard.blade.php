{{-- Cette page affiche le tableau de bord avec des statistiques sur les demandes d'achat et les commandes. --}}
@extends('layouts.app')

@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')

@section('content')
<div class="row g-4 mb-4">

    <!-- Total PR -->
    <div class="col-md-4">
        <div class="card text-white bg-primary h-100 shadow-sm">
            <div class="card-header border-0 pb-0">Total Demandes</div>
            <div class="card-body">
                <h2 class="fw-bold">{{ $totalDemands }}</h2>
                <p>Demandes d'achat enregistrées</p>
                <a href="#" class="btn btn-light btn-sm">Voir mes demandes</a>
            </div>
        </div>
    </div>

    <!-- Total PO -->
    <div class="col-md-4">
        <div class="card text-white bg-success h-100 shadow-sm">
            <div class="card-header border-0 pb-0">Commandes Validées</div>
            <div class="card-body">
                <h2 class="fw-bold">{{ $totalPO }}</h2>
                <p>Bons de commande générés</p>
            </div>
        </div>
    </div>

    <!-- My PR -->
    <div class="col-md-4">
        <div class="card text-dark bg-warning h-100 shadow-sm">
            <div class="card-header border-0 pb-0">Mes Demandes</div>
            <div class="card-body">
                <h2 class="fw-bold">{{ $myDemands }}</h2>
                <p>En attente ou traitées</p>
                <a href="#" class="btn btn-dark btn-sm">Consulter</a>
            </div>
        </div>
    </div>

</div>

<div class="card shadow-sm">
    <div class="card-header">
        <h5>Bienvenue, {{ auth()->user()->name ?? 'Utilisateur' }} 👋</h5>
    </div>
    <div class="card-body">
        <p class="lead">Bienvenue sur votre application de gestion des approvisionnements.</p>
        <a href="#" class="btn btn-primary">
            Créer une nouvelle demande
        </a>
    </div>
</div>
@endsection