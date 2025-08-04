<?php
// app/Http/Controllers/ActiviteController.php

namespace App\Http\Controllers;

use App\Models\{Activite, Action, PlanTravail, Organisation};
use Illuminate\Http\Request;

class ActiviteController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Activite::with(['action.produit.effet.planTravail.organisation']);

        // Filtrer selon les permissions
        if (!$user->isSuperAdmin()) {
            $query->whereHas('action.produit.effet.planTravail', function($q) use ($user) {
                $q->where('organisation_id', $user->organisation_id);
            });
        }

        // Filtres
        if ($request->filled('search')) {
            $query->where('titre', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('organisation_id') && $user->isSuperAdmin()) {
            $query->whereHas('action.produit.effet.planTravail', function($q) use ($request) {
                $q->where('organisation_id', $request->organisation_id);
            });
        }

        if ($request->filled('reforme_identifiee')) {
            $query->where('reforme_identifiee', true);
        }

        if ($request->filled('reforme_2023')) {
            $query->where('reforme_2023', true);
        }

        if ($request->filled('reforme_cle')) {
            $query->where('reforme_cle', true);
        }

        if ($request->filled('realisation_majeure')) {
            $query->where('realisation_majeure', true);
        }

        $activites = $query->orderBy('created_at', 'desc')->paginate(20);

        // Organisations pour le filtre
        $organisations = $user->isSuperAdmin() 
                        ? Organisation::orderBy('nom')->get() 
                        : collect();

        // Statistiques
        $stats = [
            'total' => $query->count(),
            'reformes_identifiees' => (clone $query)->where('reforme_identifiee', true)->count(),
            'reformes_2023' => (clone $query)->where('reforme_2023', true)->count(),
            'reformes_cles' => (clone $query)->where('reforme_cle', true)->count(),
            'realisations_majeures' => (clone $query)->where('realisation_majeure', true)->count(),
        ];

        return view('activites.index', compact('activites', 'organisations', 'stats'));
    }

    public function create(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->canEdit()) {
            abort(403, 'Accès non autorisé');
        }

        // Actions disponibles selon les permissions
        $actionsDisponibles = Action::whereHas('produit.effet.planTravail', function($q) use ($user) {
            if (!$user->isSuperAdmin()) {
                $q->where('organisation_id', $user->organisation_id);
            }
        })->with('produit.effet.planTravail.organisation')->get();

        return view('activites.create', compact('actionsDisponibles'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->canEdit()) {
            abort(403, 'Accès non autorisé');
        }

        $data = $request->validate([
            'action_id' => 'required|exists:actions,id',
            'code' => 'nullable|string|max:50',
            'titre' => 'required|string',
            'description' => 'nullable|string',
            'indicateur' => 'nullable|string|max:255',
            'unite_mesure' => 'nullable|string|max:100',
            'reforme_identifiee' => 'boolean',
            'reforme_2023' => 'boolean',
            'reforme_cle' => 'boolean',
            'realisation_majeure' => 'boolean',
            'realisation_2022' => 'nullable|numeric|min:0',
            'objectif_trim1' => 'nullable|numeric|min:0',
            'objectif_trim2' => 'nullable|numeric|min:0',
            'objectif_trim3' => 'nullable|numeric|min:0',
            'objectif_trim4' => 'nullable|numeric|min:0',
            'objectif_annuel' => 'nullable|numeric|min:0',
        ]);

        // Convertir les checkboxes
        $data['reforme_identifiee'] = $request->boolean('reforme_identifiee');
        $data['reforme_2023'] = $request->boolean('reforme_2023');
        $data['reforme_cle'] = $request->boolean('reforme_cle');
        $data['realisation_majeure'] = $request->boolean('realisation_majeure');

        $activite = Activite::create($data);

        return redirect()->route('activites.show', $activite)
                        ->with('success', 'Activité créée avec succès.');
    }

    public function show(Activite $activite)
    {
        $user = auth()->user();
        
        // Vérifier les permissions
        if (!$user->isSuperAdmin() && 
            $activite->action->produit->effet->planTravail->organisation_id !== $user->organisation_id) {
            abort(403, 'Accès non autorisé');
        }
        
        $activite->load([
            'action.produit.effet.planTravail.organisation',
            'realisationsTrimestrielles' => function($query) {
                $query->orderBy('trimestre');
            }
        ]);

        // Calculer les statistiques de réalisation
        $realisations = $activite->realisationsTrimestrielles->keyBy('trimestre');
        $tauxExecution = [];
        
        for ($i = 1; $i <= 4; $i++) {
            $objectif = $activite->getObjectifTrimestre($i);
            $realise = $realisations->get($i)?->valeur_realisee ?? 0;
            $tauxExecution[$i] = $objectif > 0 ? ($realise / $objectif) * 100 : 0;
        }

        return view('activites.show', compact('activite', 'realisations', 'tauxExecution'));
    }

    public function edit(Activite $activite)
    {
        $user = auth()->user();
        
        if (!$user->canEdit()) {
            abort(403, 'Accès non autorisé');
        }

        // Vérifier que l'activité appartient à l'organisation de l'utilisateur
        if (!$user->isSuperAdmin() && 
            $activite->action->produit->effet->planTravail->organisation_id !== $user->organisation_id) {
            abort(403, 'Accès non autorisé');
        }
        
        $actionsDisponibles = Action::whereHas('produit.effet.planTravail', function($q) use ($user) {
            if (!$user->isSuperAdmin()) {
                $q->where('organisation_id', $user->organisation_id);
            }
        })->with('produit.effet.planTravail.organisation')->get();

        return view('activites.edit', compact('activite', 'actionsDisponibles'));
    }

    public function update(Request $request, Activite $activite)
    {
        $user = auth()->user();
        
        if (!$user->canEdit()) {
            abort(403, 'Accès non autorisé');
        }

        // Vérifier que l'activité appartient à l'organisation de l'utilisateur
        if (!$user->isSuperAdmin() && 
            $activite->action->produit->effet->planTravail->organisation_id !== $user->organisation_id) {
            abort(403, 'Accès non autorisé');
        }
        
        $data = $request->validate([
            'action_id' => 'required|exists:actions,id',
            'code' => 'nullable|string|max:50',
            'titre' => 'required|string',
            'description' => 'nullable|string',
            'indicateur' => 'nullable|string|max:255',
            'unite_mesure' => 'nullable|string|max:100',
            'reforme_identifiee' => 'boolean',
            'reforme_2023' => 'boolean',
            'reforme_cle' => 'boolean',
            'realisation_majeure' => 'boolean',
            'realisation_2022' => 'nullable|numeric|min:0',
            'objectif_trim1' => 'nullable|numeric|min:0',
            'objectif_trim2' => 'nullable|numeric|min:0',
            'objectif_trim3' => 'nullable|numeric|min:0',
            'objectif_trim4' => 'nullable|numeric|min:0',
            'objectif_annuel' => 'nullable|numeric|min:0',
        ]);

        // Convertir les checkboxes
        $data['reforme_identifiee'] = $request->boolean('reforme_identifiee');
        $data['reforme_2023'] = $request->boolean('reforme_2023');
        $data['reforme_cle'] = $request->boolean('reforme_cle');
        $data['realisation_majeure'] = $request->boolean('realisation_majeure');

        $activite->update($data);

        return redirect()->route('activites.show', $activite)
                        ->with('success', 'Activité modifiée avec succès.');
    }

    public function destroy(Activite $activite)
    {
        $user = auth()->user();
        
        if (!$user->canEdit()) {
            abort(403, 'Accès non autorisé');
        }

        // Vérifier que l'activité appartient à l'organisation de l'utilisateur
        if (!$user->isSuperAdmin() && 
            $activite->action->produit->effet->planTravail->organisation_id !== $user->organisation_id) {
            abort(403, 'Accès non autorisé');
        }

        $titre = $activite->titre;
        $activite->delete();

        return redirect()->route('activites.index')
                        ->with('success', "Activité \"{$titre}\" supprimée avec succès.");
    }
}