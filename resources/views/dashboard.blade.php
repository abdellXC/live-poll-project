@extends('layouts.app')
@section('title', 'Dashboard')

@section('styles')
<style>
    .dash-hero {
        padding: 2rem 0 1rem;
    }
    .dash-welcome {
        font-size: 1.8rem;
        font-weight: 800;
    }
    .dash-welcome span {
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .dash-subtitle {
        color: var(--text-secondary);
        margin-top: 0.25rem;
    }
    .stats-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        margin: 2rem 0;
    }
    .stat-card {
        padding: 1.5rem;
        text-align: center;
    }
    .stat-icon {
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
    }

    .history-section { margin-top: 2rem; }
    .history-title {
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .game-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.25rem;
        margin-bottom: 0.5rem;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    .game-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .game-cat-icon {
        width: 42px;
        height: 42px;
        border-radius: var(--radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    .game-details h4 { font-weight: 600; font-size: 0.95rem; }
    .game-details p { font-size: 0.8rem; color: var(--text-secondary); margin-top: 2px; }
    .game-score {
        font-weight: 700;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .cat-stats-section { margin-top: 2rem; }
    .cat-stat-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem;
        margin-bottom: 0.5rem;
    }

    @media (max-width: 768px) {
        .stats-row { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="dash-hero animate-fade-in">
        <h1 class="dash-welcome">Bonjour, <span>{{ Auth::user()->name }}</span> 👋</h1>
        <p class="dash-subtitle">Voici un résumé de vos performances</p>
    </div>

    <!-- Stats Cards -->
    <div class="stats-row">
        <div class="card stat-card animate-fade-in-delay-1">
            <div class="stat-icon">🎮</div>
            <div class="stat-value" style="font-size:1.6rem;">{{ $stats['total_games'] }}</div>
            <div class="stat-label">Parties jouées</div>
        </div>
        <div class="card stat-card animate-fade-in-delay-1">
            <div class="stat-icon">⭐</div>
            <div class="stat-value" style="font-size:1.6rem;">{{ number_format($stats['total_score']) }}</div>
            <div class="stat-label">Score total</div>
        </div>
        <div class="card stat-card animate-fade-in-delay-2">
            <div class="stat-icon">🏆</div>
            <div class="stat-value" style="font-size:1.6rem;">{{ $stats['best_score'] }}/10</div>
            <div class="stat-label">Meilleur score</div>
        </div>
        <div class="card stat-card animate-fade-in-delay-2">
            <div class="stat-icon">📊</div>
            <div class="stat-value" style="font-size:1.6rem;">{{ number_format($stats['avg_score'], 1) }}</div>
            <div class="stat-label">Moyenne</div>
        </div>
    </div>

    <div class="grid grid-2" style="margin-top:1rem;">
        <!-- Recent Games -->
        <div class="animate-fade-in-delay-2">
            <div class="history-title">📜 Historique récent</div>
            @forelse($recentGames as $game)
                <div class="card game-item">
                    <div class="game-info">
                        <div class="game-cat-icon" style="background:{{ $game->category->color }}15; border:1px solid {{ $game->category->color }}30;">
                            {{ $game->category->icon }}
                        </div>
                        <div class="game-details">
                            <h4>{{ $game->category->name }}</h4>
                            <p>{{ $game->completed_at->format('d/m/Y à H:i') }}</p>
                        </div>
                    </div>
                    <div class="game-score">
                        <span class="badge {{ $game->percentage() >= 70 ? 'badge-success' : ($game->percentage() >= 40 ? 'badge-warning' : 'badge-danger') }}">
                            {{ $game->score }}/{{ $game->total_questions }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="card text-center" style="padding:2rem; color:var(--text-secondary);">
                    <p>Aucune partie jouée pour le moment</p>
                    <a href="{{ route('categories.index') }}" class="btn btn-primary btn-sm mt-2">Jouer maintenant</a>
                </div>
            @endforelse
        </div>

        <!-- Category Performance -->
        <div class="animate-fade-in-delay-3">
            <div class="history-title">📈 Performance par catégorie</div>
            @forelse($categoryStats as $catStat)
                <div class="card cat-stat-item">
                    <div class="flex items-center gap-1">
                        <span>{{ $catStat->category->icon ?? '📋' }}</span>
                        <span style="font-weight:600;">{{ $catStat->category->name ?? 'N/A' }}</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <span class="badge badge-primary">{{ $catStat->games }} parties</span>
                        <span style="font-weight:700; color:var(--accent-secondary);">Moy: {{ number_format($catStat->average, 1) }}</span>
                    </div>
                </div>
            @empty
                <div class="card text-center" style="padding:2rem; color:var(--text-secondary);">
                    <p>Jouez pour voir vos statistiques ici !</p>
                </div>
            @endforelse

            <div class="mt-3 text-center">
                <a href="{{ route('categories.index') }}" class="btn btn-primary">🎯 Lancer un quiz</a>
            </div>
        </div>
    </div>
</div>
@endsection
