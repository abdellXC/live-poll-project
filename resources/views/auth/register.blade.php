@extends('layouts.app')
@section('title', 'Inscription')

@section('content')
<section class="py-6">
    <div class="container-narrow">
        <div class="card-glass animate-scale-in" style="max-width:480px; margin:2rem auto;">
            <div class="text-center mb-4">
                <div style="font-size:3rem; margin-bottom:0.5rem;">🚀</div>
                <h1 style="font-size:1.8rem; font-weight:800;">Créer un compte</h1>
                <p style="color:var(--text-secondary); margin-top:0.5rem;">Rejoignez Live Poll et commencez à jouer</p>
            </div>

            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="name">Nom complet</label>
                    <input type="text" id="name" name="name" class="form-input" placeholder="Votre nom" value="{{ old('name') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="votreemail@exemple.com" value="{{ old('email') }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" class="form-input" placeholder="Minimum 8 caractères" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirmer le mot de passe</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" placeholder="Répétez le mot de passe" required>
                </div>

                <button type="submit" class="btn btn-primary w-full btn-lg mt-2">Créer mon compte</button>
            </form>

            <p class="text-center mt-3" style="color:var(--text-secondary); font-size:0.9rem;">
                Déjà inscrit ?
                <a href="{{ route('login') }}" style="color:var(--accent-secondary); text-decoration:none; font-weight:600;">Se connecter</a>
            </p>
        </div>
    </div>
</section>
@endsection
