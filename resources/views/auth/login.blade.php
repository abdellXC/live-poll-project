@extends('layouts.app')
@section('title', 'Connexion')

@section('content')
<section class="py-6">
    <div class="container-narrow">
        <div class="card-glass animate-scale-in" style="max-width:480px; margin:2rem auto;">
            <div class="text-center mb-4">
                <div style="font-size:3rem; margin-bottom:0.5rem;">🔐</div>
                <h1 style="font-size:1.8rem; font-weight:800;">Bon retour !</h1>
                <p style="color:var(--text-secondary); margin-top:0.5rem;">Connectez-vous pour continuer à jouer</p>
            </div>

            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="votreemail@exemple.com" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" class="form-input" placeholder="••••••••" required>
                </div>

                <div class="form-group" style="display:flex; align-items:center; gap:8px;">
                    <input type="checkbox" id="remember" name="remember" style="accent-color:var(--accent-primary);">
                    <label for="remember" style="color:var(--text-secondary); font-size:0.85rem; cursor:pointer;">Se souvenir de moi</label>
                </div>

                <button type="submit" class="btn btn-primary w-full btn-lg mt-2">Se connecter</button>
            </form>

            <p class="text-center mt-3" style="color:var(--text-secondary); font-size:0.9rem;">
                Pas encore de compte ?
                <a href="{{ route('register') }}" style="color:var(--accent-secondary); text-decoration:none; font-weight:600;">S'inscrire</a>
            </p>
        </div>
    </div>
</section>
@endsection
