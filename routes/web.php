<?php
// routes/web.php - REMPLACER tout le contenu

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Page d'accueil - redirige vers login si pas connecté
Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/dashboard');
    }
    return redirect('/login');
});

// Page de connexion
Route::get('/login', function () {
    if (Auth::check()) {
        return redirect('/dashboard');
    }
    return view('auth.login');
})->name('login');

// Traitement de la connexion
Route::post('/login', function (Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended('/dashboard');
    }

    return back()->withErrors([
        'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
    ])->onlyInput('email');
});

// Déconnexion
Route::post('/logout', function (Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

// Dashboard (PROTÉGÉ par authentification)
Route::get('/dashboard', function () {
    // Vérifier que l'utilisateur est connecté
    if (!Auth::check()) {
        return redirect('/login');
    }
    
    $user = Auth::user();
    
    // Données de test pour le dashboard
    $stats = [
        'nb_plans_travail' => 3,
        'nb_organisations' => 5,
        'nb_activites' => 0,
        'nb_realisations' => 0,
        'taux_execution_global' => 0,
        'nb_utilisateurs' => 9
    ];
    
    $performancesTrimestre = collect([
        ['trimestre' => 1, 'taux_moyen' => 75],
        ['trimestre' => 2, 'taux_moyen' => 82],
        ['trimestre' => 3, 'taux_moyen' => 78],
        ['trimestre' => 4, 'taux_moyen' => 0],
    ]);
    
    $repartitionReformes = (object) [
        'nb_reformes_identifiees' => 0,
        'nb_reformes_2023' => 0,
        'nb_reformes_cles' => 0,
        'nb_realisations_majeures' => 0,
    ];
    
    $activitesRecentes = collect([]);
    $utilisateursConnectes = collect([]);
    $annee = date('Y');
    
    return view('dashboard.index', compact(
        'stats', 'performancesTrimestre', 'repartitionReformes',
        'activitesRecentes', 'utilisateursConnectes', 'annee'
    ));
})->name('dashboard');

// Administration des utilisateurs (pour admins)
Route::middleware(['auth'])->group(function () {
    Route::resource('admin/users', UserController::class)->names([
        'index' => 'admin.users.index',
        'create' => 'admin.users.create',
        'store' => 'admin.users.store',
        'show' => 'admin.users.show',
        'edit' => 'admin.users.edit',
        'update' => 'admin.users.update',
        'destroy' => 'admin.users.destroy'
    ]);

    // Gestion des activités
    Route::resource('activites', ActiviteController::class);
});