<?php
// app/Http/Controllers/UserController.php

namespace App\Http\Controllers;

use App\Models\{User, Organisation};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // Vérifier les permissions
        if (!$user->isSuperAdmin() && !$user->isAdminOrganisation()) {
            abort(403, 'Accès non autorisé');
        }

        $query = User::with('organisation');

        // Filtrer selon les permissions
        if (!$user->isSuperAdmin()) {
            $query->where('organisation_id', $user->organisation_id);
        }

        // Filtres
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenoms', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('structure_service', 'like', "%{$search}%");
            });
        }

        if ($request->filled('organisation_id') && $user->isSuperAdmin()) {
            $query->where('organisation_id', $request->organisation_id);
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $users = $query->orderBy('nom')->orderBy('prenoms')->paginate(20);
        
        // Organisations disponibles selon les permissions
        $organisations = $user->isSuperAdmin() 
                        ? Organisation::orderBy('nom')->get() 
                        : collect([$user->organisation]);

        // Statistiques
        $stats = [
            'total_users' => $query->count(),
            'active_users' => (clone $query)->where('statut', 'actif')->count(),
            'inactive_users' => (clone $query)->where('statut', 'inactif')->count(),
        ];

        return view('admin.users.index', compact('users', 'organisations', 'stats'));
    }

    public function create()
    {
        $user = auth()->user();
        
        if (!$user->isSuperAdmin() && !$user->isAdminOrganisation()) {
            abort(403, 'Accès non autorisé');
        }
        
        $organisations = $user->isSuperAdmin() 
                        ? Organisation::orderBy('nom')->get() 
                        : collect([$user->organisation]);

        // Rôles disponibles selon les permissions
        $rolesDisponibles = $this->getRolesDisponibles($user);

        return view('admin.users.create', compact('organisations', 'rolesDisponibles'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->isSuperAdmin() && !$user->isAdminOrganisation()) {
            abort(403, 'Accès non autorisé');
        }

        $rules = [
            'nom' => 'required|string|max:100',
            'prenoms' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email|max:100',
            'password' => ['required', 'confirmed', Password::defaults()],
            'structure_service' => 'nullable|string|max:255',
            'poste' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:50',
        ];

        // Gestion des rôles selon les permissions
        if ($user->isSuperAdmin()) {
            $rules['organisation_id'] = 'required|exists:organisations,id';
            $rules['role'] = 'required|in:super_admin,admin_organisation,saisie,consultation';
        } else {
            $rules['role'] = 'required|in:saisie,consultation';
        }

        $data = $request->validate($rules);
        
        // Si pas super admin, forcer l'organisation
        if (!$user->isSuperAdmin()) {
            $data['organisation_id'] = $user->organisation_id;
        }

        $newUser = User::create($data);

        return redirect()->route('admin.users.index')
                        ->with('success', "Utilisateur {$newUser->full_name} créé avec succès.");
    }

    public function show(User $user)
    {
        $currentUser = auth()->user();
        
        // Vérifier les permissions
        if (!$currentUser->isSuperAdmin() && 
            (!$currentUser->isAdminOrganisation() || $currentUser->organisation_id !== $user->organisation_id) &&
            $currentUser->id !== $user->id) {
            abort(403, 'Accès non autorisé');
        }
        
        $user->load(['organisation']);

        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $currentUser = auth()->user();
        
        // Vérifier les permissions
        if (!$currentUser->isSuperAdmin() && 
            (!$currentUser->isAdminOrganisation() || $currentUser->organisation_id !== $user->organisation_id)) {
            abort(403, 'Accès non autorisé');
        }
        
        $organisations = $currentUser->isSuperAdmin() 
                        ? Organisation::orderBy('nom')->get() 
                        : collect([$user->organisation]);

        $rolesDisponibles = $this->getRolesDisponibles($currentUser, $user);

        return view('admin.users.edit', compact('user', 'organisations', 'rolesDisponibles'));
    }

    public function update(Request $request, User $user)
    {
        $currentUser = auth()->user();
        
        // Vérifier les permissions
        if (!$currentUser->isSuperAdmin() && 
            (!$currentUser->isAdminOrganisation() || $currentUser->organisation_id !== $user->organisation_id)) {
            abort(403, 'Accès non autorisé');
        }
        
        $rules = [
            'nom' => 'required|string|max:100',
            'prenoms' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email,' . $user->id,
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'structure_service' => 'nullable|string|max:255',
            'poste' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:50',
            'statut' => 'required|in:actif,inactif,suspendu',
        ];

        // Gestion des rôles selon les permissions
        if ($currentUser->isSuperAdmin()) {
            $rules['organisation_id'] = 'required|exists:organisations,id';
            $rules['role'] = 'required|in:super_admin,admin_organisation,saisie,consultation';
        } else {
            $rules['role'] = 'required|in:saisie,consultation';
        }

        $data = $request->validate($rules);
        
        // Ne pas mettre à jour le mot de passe s'il est vide
        if (empty($data['password'])) {
            unset($data['password']);
        }

        // Si pas super admin, maintenir l'organisation existante
        if (!$currentUser->isSuperAdmin()) {
            $data['organisation_id'] = $user->organisation_id;
        }

        $user->update($data);

        return redirect()->route('admin.users.show', $user)
                        ->with('success', "Utilisateur {$user->full_name} modifié avec succès.");
    }

    public function destroy(User $user)
    {
        $currentUser = auth()->user();
        
        // Vérifier les permissions
        if (!$currentUser->isSuperAdmin() && 
            (!$currentUser->isAdminOrganisation() || $currentUser->organisation_id !== $user->organisation_id)) {
            abort(403, 'Accès non autorisé');
        }

        // Empêcher la suppression de son propre compte
        if ($user->id === $currentUser->id) {
            return redirect()->back()
                           ->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        // Empêcher la suppression d'admins par des admins ministères
        if (!$currentUser->isSuperAdmin() && ($user->isSuperAdmin() || $user->isAdminOrganisation())) {
            return redirect()->back()
                           ->with('error', 'Vous ne pouvez pas supprimer un administrateur.');
        }

        $nomComplet = $user->full_name;
        $user->delete();

        return redirect()->route('admin.users.index')
                        ->with('success', "Utilisateur {$nomComplet} supprimé avec succès.");
    }

    public function toggleStatus(User $user)
    {
        $currentUser = auth()->user();
        
        // Vérifier les permissions
        if (!$currentUser->isSuperAdmin() && 
            (!$currentUser->isAdminOrganisation() || $currentUser->organisation_id !== $user->organisation_id)) {
            abort(403, 'Accès non autorisé');
        }
        
        $ancienStatut = $user->statut;
        $nouveauStatut = $user->statut === 'actif' ? 'inactif' : 'actif';
        
        $user->update(['statut' => $nouveauStatut]);

        return redirect()->back()
                        ->with('success', "Statut de {$user->full_name} modifié : {$ancienStatut} → {$nouveauStatut}.");
    }

    protected function getRolesDisponibles($currentUser, $targetUser = null): array
    {
        if ($currentUser->isSuperAdmin()) {
            return [
                'super_admin' => 'Super Administrateur (Ministère du Plan)',
                'admin_organisation' => 'Administrateur Ministère',
                'saisie' => 'Saisie et Modification',
                'consultation' => 'Consultation uniquement'
            ];
        } else if ($currentUser->isAdminOrganisation()) {
            return [
                'saisie' => 'Saisie et Modification',
                'consultation' => 'Consultation uniquement'
            ];
        }

        return [];
    }
}