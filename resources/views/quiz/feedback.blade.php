@extends('layouts.app')
@section('title', $isCorrect ? 'Bonne réponse !' : 'Mauvaise réponse')

@section('styles')
<style>
    .feedback-container {
        max-width: 720px;
        margin: 3rem auto;
        padding: 0 1rem;
        text-align: center;
    }
    .feedback-icon {
        font-size: 5rem;
        margin-bottom: 1rem;
        animation: scaleIn 0.4s ease;
    }
    .feedback-title {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
    }
    .feedback-correct {
        color: var(--success);
    }
    .feedback-wrong {
        color: var(--danger);
    }
    .feedback-detail {
        color: var(--text-secondary);
        font-size: 1rem;
        margin-bottom: 2rem;
        line-height: 1.6;
    }
    .feedback-answer-box {
        padding: 1.5rem;
        margin: 1.5rem 0;
        text-align: left;
    }
    .feedback-score {
        display: flex;
        justify-content: center;
        gap: 2rem;
        margin: 2rem 0;
    }
    .score-box {
        text-align: center;
        padding: 1rem 2rem;
    }
    .score-box .stat-value { font-size: 1.8rem; }
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }
    .shake { animation: shake 0.3s ease; }
</style>
@endsection

@section('content')
<div class="feedback-container animate-fade-in">
    @if($isCorrect)
        <div class="feedback-icon">✅</div>
        <h1 class="feedback-title feedback-correct">Bonne réponse !</h1>
        <p class="feedback-detail">Bravo ! Vous avez trouvé la bonne réponse.</p>
    @else
        <div class="feedback-icon shake">❌</div>
        <h1 class="feedback-title feedback-wrong">Mauvaise réponse</h1>
        <p class="feedback-detail">La bonne réponse était :</p>
        <div class="card feedback-answer-box" style="border-color: var(--success); background: rgba(16,185,129,0.05);">
            <div style="display:flex; align-items:center; gap:10px;">
                <span style="color:var(--success); font-weight:700; font-size:1.2rem;">✓</span>
                <span style="font-weight:600; font-size:1.05rem;">{{ $question->options[$question->correct_answer] }}</span>
            </div>
        </div>
    @endif

    <div class="feedback-score">
        <div class="card score-box">
            <div class="stat-value">{{ $session->score }}</div>
            <div class="stat-label">Score actuel</div>
        </div>
        <div class="card score-box">
            <div class="stat-value">{{ $questionNumber }}/{{ $totalQuestions }}</div>
            <div class="stat-label">Questions</div>
        </div>
    </div>

    <a href="{{ route('quiz.show', ['session' => $session->id, 'n' => $nextQuestion]) }}" class="btn btn-primary btn-lg">
        Question suivante →
    </a>
</div>

<script>
    // Auto-redirect after 3 seconds
    setTimeout(() => {
        window.location.href = "{{ route('quiz.show', ['session' => $session->id, 'n' => $nextQuestion]) }}";
    }, 3000);
</script>
@endsection
