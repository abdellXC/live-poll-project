@extends('layouts.app')
@section('title', "Question {$questionNumber}/{$totalQuestions}")

@section('styles')
<style>
    .quiz-container {
        max-width: 720px;
        margin: 2rem auto;
        padding: 0 1rem;
    }
    .quiz-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
    }
    .quiz-category {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
        color: var(--text-secondary);
    }
    .quiz-progress-info {
        font-size: 0.85rem;
        color: var(--text-secondary);
        font-weight: 600;
    }
    .quiz-progress {
        margin-bottom: 2rem;
    }
    .quiz-progress .progress-bar {
        height: 8px;
        border-radius: 4px;
    }
    .quiz-progress .progress-fill {
        border-radius: 4px;
        background: {{ $category->color }};
        box-shadow: 0 0 12px {{ $category->color }}60;
    }
    .question-card {
        padding: 2.5rem;
        margin-bottom: 1.5rem;
    }
    .question-number {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--text-muted);
        margin-bottom: 1rem;
    }
    .question-body {
        font-size: 1.3rem;
        font-weight: 700;
        line-height: 1.5;
        margin-bottom: 0.5rem;
    }
    .options-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-top: 1.5rem;
    }
    .option-btn {
        padding: 1.2rem 1.5rem;
        background: var(--bg-secondary);
        border: 2px solid var(--border-color);
        border-radius: var(--radius-md);
        color: var(--text-primary);
        font-family: inherit;
        font-size: 0.95rem;
        font-weight: 500;
        cursor: pointer;
        transition: var(--transition);
        text-align: left;
        display: flex;
        align-items: center;
        gap: 12px;
        position: relative;
        overflow: hidden;
    }
    .option-btn:hover {
        border-color: {{ $category->color }};
        background: {{ $category->color }}10;
        transform: translateY(-2px);
        box-shadow: 0 4px 20px {{ $category->color }}20;
    }
    .option-btn:active {
        transform: scale(0.98);
    }
    .option-letter {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: {{ $category->color }}15;
        color: {{ $category->color }};
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.85rem;
        flex-shrink: 0;
    }
    .option-btn:hover .option-letter {
        background: {{ $category->color }};
        color: white;
    }
    @media (max-width: 640px) {
        .options-grid { grid-template-columns: 1fr; }
        .question-body { font-size: 1.1rem; }
    }
</style>
@endsection

@section('content')
<div class="quiz-container">
    <div class="quiz-header animate-fade-in">
        <div class="quiz-category">
            <span>{{ $category->icon }}</span>
            <span>{{ $category->name }}</span>
        </div>
        <div class="quiz-progress-info">
            {{ $questionNumber }} / {{ $totalQuestions }}
        </div>
    </div>

    <div class="quiz-progress animate-fade-in">
        <div class="progress-bar">
            <div class="progress-fill" style="width: {{ ($questionNumber / $totalQuestions) * 100 }}%"></div>
        </div>
    </div>

    <div class="card-glass question-card animate-scale-in">
        <div class="question-number">Question {{ $questionNumber }}</div>
        <h2 class="question-body">{{ $question->body }}</h2>
    </div>

    <form method="POST" action="{{ route('quiz.answer', $session) }}" id="quiz-form">
        @csrf
        <input type="hidden" name="question_id" value="{{ $question->id }}">
        <input type="hidden" name="question_number" value="{{ $questionNumber }}">
        <input type="hidden" name="selected_answer" id="selected-answer" value="">

        <div class="options-grid">
            @foreach($question->options as $index => $option)
                <button type="button"
                        class="option-btn animate-fade-in-delay-{{ $index + 1 }}"
                        onclick="selectAnswer({{ $index }})"
                        id="option-{{ $index }}">
                    <span class="option-letter">{{ ['A', 'B', 'C', 'D'][$index] }}</span>
                    <span>{{ $option }}</span>
                </button>
            @endforeach
        </div>
    </form>
</div>

<script>
    function selectAnswer(index) {
        document.getElementById('selected-answer').value = index;

        // Visual feedback
        document.querySelectorAll('.option-btn').forEach(btn => {
            btn.style.opacity = '0.5';
            btn.style.pointerEvents = 'none';
        });

        const selected = document.getElementById('option-' + index);
        selected.style.opacity = '1';
        selected.style.borderColor = '{{ $category->color }}';
        selected.style.background = '{{ $category->color }}20';
        selected.querySelector('.option-letter').style.background = '{{ $category->color }}';
        selected.querySelector('.option-letter').style.color = 'white';

        // Small delay for visual feedback before submitting
        setTimeout(() => {
            document.getElementById('quiz-form').submit();
        }, 400);
    }
</script>
@endsection
