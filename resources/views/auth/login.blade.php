@extends('layouts.auth')

@section('title', 'Connexion')

@section('content')
<div class="text-center mb-4">
    <h4 class="text-primary">
        <i class="fas fa-sign-in-alt me-2"></i>Connexion
    </h4>
    <p class="text-muted">Accédez à votre espace PTA</p>
</div>

<form method="POST" action="{{ route('login') }}">
    @csrf
    
    <div class="mb-4">
        <label for="email" class="form-label">
            <i class="fas fa-envelope me-1"></i>Adresse email
        </label>
        <div class="input-group">
            <span class="input-group-text">
                <i class="fas fa-at text-muted"></i>
            </span>
            <input id="email" type="email" 
                   class="form-control @error('email') is-invalid @enderror" 
                   name="email" 
                   value="{{ old('email') }}" 
                   required 
                   autofocus
                   placeholder="votre.email@ministere.gouv.ci">
        </div>
        @error('email')
            <div class="invalid-feedback d-block">
                <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="password" class="form-label">
            <i class="fas fa-lock me-1"></i>Mot de passe
        </label>
        <div class="input-group">
            <span class="input-group-text">
                <i class="fas fa-key text-muted"></i>
            </span>
            <input id="password" type="password" 
                   class="form-control @error('password') is-invalid @enderror" 
                   name="password" 
                   required
                   placeholder="Votre mot de passe">
            <button class="btn btn-outline-secondary" type="button" 
                    onclick="togglePassword('password', this)">
                <i class="fas fa-eye"></i>
            </button>
        </div>
        @error('password')
            <div class="invalid-feedback d-block">
                <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-4">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" 
                   {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember">
                Se souvenir de moi
            </label>
        </div>
    </div>

    <div class="d-grid gap-2 mb-4">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="fas fa-sign-in-alt me-2"></i>Se connecter
        </button>
    </div>
</form>

<div class="mt-4 p-3 bg-light rounded">
    <h6 class="text-primary mb-3">
        <i class="fas fa-info-circle me-2"></i>Comptes de démonstration
    </h6>
    <div class="row g-2">
        <div class="col-12">
            <small class="d-block"><strong>Super Admin (Ministère du Plan)</strong></small>
            <small class="text-muted">superadmin@plan.gouv.ci / SuperAdmin@2024</small>
        </div>
        <div class="col-12">
            <small class="d-block"><strong>Admin MFFE</strong></small>
            <small class="text-muted">admin@mffe.gouv.ci / AdminMffe@2024</small>
        </div>
        <div class="col-12">
            <small class="d-block"><strong>Utilisateur saisie</strong></small>
            <small class="text-muted">saisie@plan.gouv.ci / SaisiePlan@2024</small>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);
    const icon = button.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>
@endsection