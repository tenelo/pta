<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\{PlanTravail, Activite, RealisationTrimestrielle, Organisation, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $annee = $request->get('annee', date('Y'));
        
        // Statistiques générales
        $stats = $this->getStatistiquesGenerales($user, $annee);
        
        // Données pour les graphiques
        $performancesTrimestre = $this->getPerformancesTrimestre($user, $annee);
        $repartitionReformes = $this->getRepartitionReformes($user, $annee);
        $activitesRecentes = $this->getActivitesRecentes($user);
        $utilisateursConnectes = $this->getUtilisateursConnectes($user);
        
        return view('dashboard.index', compact(
            'stats',
            'performancesTrimestre',
            'repartitionReformes',
            'activitesRecentes',
            'utilisateursConnectes',
            'annee'
        ));
    }

    private function getStatistiquesGenerales($user, $annee)
    {
        $query = PlanTravail::where('annee', $annee);
        
        if (!$user->isSuperAdmin()) {
            $query->where('organisation_id', $user->organisation_id);
        }
        
        $plansTravail = $query->get();
        $planIds = $plansTravail->pluck('id');
        
        // Si pas de plans, retourner des stats vides
        if ($planIds->isEmpty()) {
            return [
                'nb_plans_travail' => 0,
                'nb_organisations' => $user->isSuperAdmin() ? Organisation::count() : 1,
                'nb_activites' => 0,
                'nb_realisations' => 0,
                'taux_execution_global' => 0,
                'nb_utilisateurs' => $user->isSuperAdmin() ? User::where('statut', 'actif')->count() : 
                                   User::where('organisation_id', $user->organisation_id)->where('statut', 'actif')->count()
            ];
        }

        return [
            'nb_plans_travail' => $plansTravail->count(),
            'nb_organisations' => $user->isSuperAdmin() ? Organisation::count() : 1,
            'nb_activites' => $this->countActivitesByPlans($planIds),
            'nb_realisations' => $this->countRealisationsByPlans($planIds, $annee),
            'taux_execution_global' => $this->calculerTauxExecutionGlobal($planIds, $annee),
            'nb_utilisateurs' => $user->isSuperAdmin() ? User::where('statut', 'actif')->count() : 
                               User::where('organisation_id', $user->organisation_id)->where('statut', 'actif')->count()
        ];
    }

    private function countActivitesByPlans($planIds)
    {
        return DB::table('activites')
                 ->join('actions', 'activites.action_id', '=', 'actions.id')
                 ->join('produits', 'actions.produit_id', '=', 'produits.id')
                 ->join('effets', 'produits.effet_id', '=', 'effets.id')
                 ->whereIn('effets.plan_travail_id', $planIds)
                 ->count();
    }

    private function countRealisationsByPlans($planIds, $annee)
    {
        return DB::table('realisations_trimestrielles')
                 ->join('activites', 'realisations_trimestrielles.activite_id', '=', 'activites.id')
                 ->join('actions', 'activites.action_id', '=', 'actions.id')
                 ->join('produits', 'actions.produit_id', '=', 'produits.id')
                 ->join('effets', 'produits.effet_id', '=', 'effets.id')
                 ->whereIn('effets.plan_travail_id', $planIds)
                 ->where('realisations_trimestrielles.annee', $annee)
                 ->count();
    }

    private function calculerTauxExecutionGlobal($planIds, $annee)
    {
        $activites = DB::table('activites')
                      ->join('actions', 'activites.action_id', '=', 'actions.id')
                      ->join('produits', 'actions.produit_id', '=', 'produits.id')
                      ->join('effets', 'produits.effet_id', '=', 'effets.id')
                      ->whereIn('effets.plan_travail_id', $planIds)
                      ->select('activites.id', 'activites.objectif_annuel')
                      ->get();

        $totalObjectif = $activites->sum('objectif_annuel');
        if ($totalObjectif == 0) return 0;

        $totalRealise = DB::table('realisations_trimestrielles')
                         ->whereIn('activite_id', $activites->pluck('id'))
                         ->where('annee', $annee)
                         ->sum('valeur_realisee');

        return round(($totalRealise / $totalObjectif) * 100, 2);
    }

    private function getPerformancesTrimestre($user, $annee)
    {
        // Simuler des données de performance par trimestre
        // En production, cela viendrait de vraies données
        return collect([
            ['trimestre' => 1, 'taux_moyen' => 75, 'nb_activites' => 20],
            ['trimestre' => 2, 'taux_moyen' => 82, 'nb_activites' => 25],
            ['trimestre' => 3, 'taux_moyen' => 78, 'nb_activites' => 30],
            ['trimestre' => 4, 'taux_moyen' => 0, 'nb_activites' => 0], // Pas encore commencé
        ]);
    }

    private function getRepartitionReformes($user, $annee)
    {
        $query = DB::table('activites')
                   ->join('actions', 'activites.action_id', '=', 'actions.id')
                   ->join('produits', 'actions.produit_id', '=', 'produits.id')
                   ->join('effets', 'produits.effet_id', '=', 'effets.id')
                   ->join('plans_travail', 'effets.plan_travail_id', '=', 'plans_travail.id')
                   ->where('plans_travail.annee', $annee);

        if (!$user->isSuperAdmin()) {
            $query->where('plans_travail.organisation_id', $user->organisation_id);
        }

        return (object) [
            'nb_reformes_identifiees' => $query->where('activites.reforme_identifiee', true)->count(),
            'nb_reformes_2023' => $query->where('activites.reforme_2023', true)->count(),
            'nb_reformes_cles' => $query->where('activites.reforme_cle', true)->count(),
            'nb_realisations_majeures' => $query->where('activites.realisation_majeure', true)->count(),
            'total_activites' => $query->count()
        ];
    }

    private function getActivitesRecentes($user)
    {
        $query = RealisationTrimestrielle::with(['activite.action.produit.effet.planTravail.organisation'])
                                        ->orderBy('created_at', 'desc');

        if (!$user->isSuperAdmin()) {
            $query->whereHas('activite.action.produit.effet.planTravail', function($q) use ($user) {
                $q->where('organisation_id', $user->organisation_id);
            });
        }

        return $query->limit(5)->get();
    }

    private function getUtilisateursConnectes($user)
    {
        $query = User::with('organisation')
                     ->where('statut', 'actif')
                     ->whereNotNull('derniere_connexion')
                     ->where('derniere_connexion', '>=', now()->subDays(7))
                     ->orderBy('derniere_connexion', 'desc');

        if (!$user->isSuperAdmin()) {
            $query->where('organisation_id', $user->organisation_id);
        }

        return $query->limit(10)->get();
    }
}