@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1><i class="fas fa-tachometer-alt me-2"></i>Tableau de bord</h1>
                <p class="text-muted mb-0">
                    Bienvenue {{ auth()->user()->full_name }} - {{ auth()->user()->organisation->nom }}
                </p>
            </div>
            <div class="d-flex gap-2">
                <select class="form-select" id="annee-select" onchange="changerAnnee(this.value)">
                    @for($i = date('Y') - 2; $i <= date('Y') + 2; $i++)
                        <option value="{{ $i }}" {{ $i == $annee ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
                <button class="btn btn-outline-primary" onclick="window.print()">
                    <i class="fas fa-print me-1"></i>Imprimer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Cartes statistiques -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">
                            @if(auth()->user()->isSuperAdmin())
                                Organisations
                            @else
                                Plans de travail
                            @endif
                        </h6>
                        <h2 class="mb-0">
                            @if(auth()->user()->isSuperAdmin())
                                {{ $stats['nb_organisations'] }}
                            @else
                                {{ $stats['nb_plans_travail'] }}
                            @endif
                        </h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-building fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Activités</h6>
                        <h2 class="mb-0">{{ $stats['nb_activites'] }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-tasks fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Réalisations</h6>
                        <h2 class="mb-0">{{ $stats['nb_realisations'] }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Taux d'exécution</h6>
                        <h2 class="mb-0">{{ number_format($stats['taux_execution_global'], 1) }}%</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-chart-line fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Graphiques -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-line me-2"></i>Performances par trimestre
                </h5>
            </div>
            <div class="card-body">
                <canvas id="performanceChart" height="100"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-pie me-2"></i>Répartition des réformes
                </h5>
            </div>
            <div class="card-body">
                <canvas id="reformesChart"></canvas>
                <div class="mt-3">
                    <div class="d-flex justify-content-between">
                        <small><i class="fas fa-circle text-primary"></i> Identifiées</small>
                        <small><strong>{{ $repartitionReformes->nb_reformes_identifiees ?? 0 }}</strong></small>
                    </div>
                    <div class="d-flex justify-content-between">
                        <small><i class="fas fa-circle text-success"></i> 2023</small>
                        <small><strong>{{ $repartitionReformes->nb_reformes_2023 ?? 0 }}</strong></small>
                    </div>
                    <div class="d-flex justify-content-between">
                        <small><i class="fas fa-circle text-warning"></i> Clés</small>
                        <small><strong>{{ $repartitionReformes->nb_reformes_cles ?? 0 }}</strong></small>
                    </div>
                    <div class="d-flex justify-content-between">
                        <small><i class="fas fa-circle text-info"></i> Majeures</small>
                        <small><strong>{{ $repartitionReformes->nb_realisations_majeures ?? 0 }}</strong></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Utilisateurs connectés et activités récentes -->
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-users me-2"></i>Utilisateurs récemment connectés
                </h5>
            </div>
            <div class="card-body">
                @if($utilisateursConnectes->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($utilisateursConnectes as $user)
                            <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                <div>
                                    <strong>{{ $user->full_name }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ $user->organisation->nom }} - {{ $user->poste }}
                                    </small>
                                </div>
                                <small class="text-muted">
                                    {{ $user->derniere_connexion->diffForHumans() }}
                                </small>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center py-3">
                        <i class="fas fa-user-clock fa-2x mb-2 d-block"></i>
                        Aucune connexion récente
                    </p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-clock me-2"></i>Activités récentes
                </h5>
            </div>
            <div class="card-body">
                @if($activitesRecentes->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($activitesRecentes as $realisation)
                            <div class="list-group-item border-0 px-0">
                                <div class="d-flex justify-content-between">
                                    <strong class="text-truncate me-2">
                                        {{ Str::limit($realisation->activite->titre, 50) }}
                                    </strong>
                                    <small class="text-muted">
                                        {{ $realisation->created_at->diffForHumans() }}
                                    </small>
                                </div>
                                <small class="text-muted">
                                    T{{ $realisation->trimestre }} {{ $realisation->annee }} - 
                                    {{ $realisation->activite->action->produit->effet->planTravail->organisation->nom }}
                                </small>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center py-3">
                        <i class="fas fa-clipboard-list fa-2x mb-2 d-block"></i>
                        Aucune activité récente
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function changerAnnee(annee) {
    window.location.href = '{{ route("dashboard") }}?annee=' + annee;
}

// Graphique des performances
const performanceCtx = document.getElementById('performanceChart').getContext('2d');
new Chart(performanceCtx, {
    type: 'line',
    data: {
        labels: ['T1', 'T2', 'T3', 'T4'],
        datasets: [{
            label: 'Taux d\'exécution moyen (%)',
            data: [
                @foreach($performancesTrimestre as $perf)
                    {{ $perf['taux_moyen'] }},
                @endforeach
            ],
            borderColor: '#28a745',
            backgroundColor: 'rgba(40, 167, 69, 0.1)',
            tension: 0.3,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                ticks: {
                    callback: function(value) {
                        return value + '%';
                    }
                }
            }
        }
    }
});

// Graphique des réformes
const reformesCtx = document.getElementById('reformesChart').getContext('2d');
new Chart(reformesCtx, {
    type: 'doughnut',
    data: {
        labels: ['Identifiées', '2023', 'Clés', 'Majeures'],
        datasets: [{
            data: [
                {{ $repartitionReformes->nb_reformes_identifiees ?? 0 }},
                {{ $repartitionReformes->nb_reformes_2023 ?? 0 }},
                {{ $repartitionReformes->nb_reformes_cles ?? 0 }},
                {{ $repartitionReformes->nb_realisations_majeures ?? 0 }}
            ],
            backgroundColor: [
                '#0d6efd',
                '#198754', 
                '#ffc107',
                '#17a2b8'
            ],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        }
    }
});
</script>
@endpush
@endsection