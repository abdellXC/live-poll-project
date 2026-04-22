@extends('layouts.app')
@section('title', 'Résultats du Quiz')

@section('styles')
<style>
    .results-container {
        max-width: 800px;
        margin: 2rem auto;
        padding: 0 1rem;
    }
    .results-hero {
        text-align: center;
        padding: 3rem 0;
    }
    .results-score-circle {
        width: 160px;
        height: 160px;
        border-radius: 50%;
        margin: 0 auto 1.5rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: relative;
    }
    .results-score-circle::before {
        content: '';
        position: absolute;
        inset: -4px;
        border-radius: 50%;
        padding: 4px;
        background: conic-gradient(
            from 0deg,
            {{ $session->percentage() >= 70 ? 'var(--success)' : ($session->percentage() >= 40 ? 'var(--warning)' : 'var(--danger)') }} {{ $session->percentage() * 3.6 }}deg,
            var(--bg-secondary) {{ $session->percentage() * 3.6 }}deg
        );
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
    }
    .score-big {
        font-size: 3rem;
        font-weight: 900;
        line-height: 1;
    }
    .score-total {
        font-size: 1rem;
        color: var(--text-secondary);
        margin-top: 4px;
    }
    .results-message {
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    .results-stats {
        display: flex;
        justify-content: center;
        gap: 2rem;
        margin: 2rem 0;
    }
    .result-stat {
        text-align: center;
    }
    .answers-list {
        margin-top: 2rem;
    }
    .answer-item {
        display: flex;
        gap: 1rem;
        padding: 1.25rem;
        margin-bottom: 0.75rem;
        align-items: flex-start;
    }
    .answer-indicator {
        width: 36px;
        height: 36px;
        border-radius: var(--radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
        margin-top: 2px;
    }
    .answer-correct .answer-indicator {
        background: rgba(16, 185, 129, 0.15);
        color: var(--success);
    }
    .answer-wrong .answer-indicator {
        background: rgba(239, 68, 68, 0.15);
        color: var(--danger);
    }
    .answer-question {
        font-weight: 600;
        font-size: 0.95rem;
        margin-bottom: 6px;
    }
    .answer-detail {
        font-size: 0.85rem;
        color: var(--text-secondary);
    }
    .answer-detail strong {
        color: var(--success);
        font-weight: 600;
    }
    .results-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-top: 2rem;
        flex-wrap: wrap;
    }
</style>
@endsection

@section('content')
<div class="results-container">
    <div class="results-hero animate-fade-in">
        <div class="results-score-circle card-glass">
            <span class="score-big" style="color: {{ $session->percentage() >= 70 ? 'var(--success)' : ($session->percentage() >= 40 ? 'var(--warning)' : 'var(--danger)') }}">
                {{ $session->score }}
            </span>
            <span class="score-total">/ {{ $session->total_questions }}</span>
        </div>

        <h1 class="results-message">
            @if($session->percentage() >= 80)
                🎉 Excellent !
            @elseif($session->percentage() >= 60)
                👏 Bien joué !
            @elseif($session->percentage() >= 40)
                💪 Pas mal !
            @else
                📚 Continuez à apprendre !
            @endif
        </h1>
        <p style="color:var(--text-secondary);">
            {{ $session->percentage() }}% de bonnes réponses en {{ $session->category->name }}
        </p>

        <div class="results-stats animate-fade-in-delay-1">
            <div class="card result-stat">
                <div class="stat-value" style="font-size:1.5rem;">{{ $session->score }}</div>
                <div class="stat-label">Correctes</div>
            </div>
            <div class="card result-stat">
                <div class="stat-value" style="font-size:1.5rem; background:var(--gradient-danger); -webkit-background-clip:text; -webkit-text-fill-color:transparent;">
                    {{ $session->total_questions - $session->score }}
                </div>
                <div class="stat-label">Incorrectes</div>
            </div>
            <div class="card result-stat">
                <div class="stat-value" style="font-size:1.5rem;">{{ $session->percentage() }}%</div>
                <div class="stat-label">Précision</div>
            </div>
        </div>
    </div>

    <!-- Answer Details -->
    <div class="answers-list">
        <h2 style="font-size:1.2rem; font-weight:700; margin-bottom:1rem;">📋 Détail des réponses</h2>
        @foreach($session->answers as $answer)
            <div class="card answer-item {{ $answer->is_correct ? 'answer-correct' : 'answer-wrong' }} animate-fade-in-delay-{{ ($loop->index % 3) + 1 }}">
                <div class="answer-indicator">
                    {{ $answer->is_correct ? '✓' : '✗' }}
                </div>
                <div>
                    <div class="answer-question">{{ $answer->question->body }}</div>
                    <div class="answer-detail">
                        Votre réponse : {{ $answer->question->options[$answer->selected_answer] }}
                        @if(!$answer->is_correct)
                            <br>Bonne réponse : <strong>{{ $answer->question->options[$answer->question->correct_answer] }}</strong>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="results-actions animate-fade-in-delay-2">
        <a href="{{ route('quiz.start', $session->category) }}" class="btn btn-primary btn-lg">🔄 Rejouer</a>
        <a href="{{ route('categories.index') }}" class="btn btn-outline btn-lg">📚 Catégories</a>
        <a href="{{ route('leaderboard') }}" class="btn btn-outline btn-lg">🏆 Classement</a>
    </div>
</div>
@endsection
