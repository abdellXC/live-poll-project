@extends('layouts.app')
@section('title', 'Catégories de Quiz')

@section('styles')
<style>
    .categories-hero {
        padding: 3rem 0;
        text-align: center;
    }
    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 1.5rem;
        padding-bottom: 2rem;
    }
    .cat-card {
        padding: 2rem;
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
    }
    .cat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        border-radius: 3px 3px 0 0;
    }
    .cat-card-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .cat-icon {
        width: 56px;
        height: 56px;
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        flex-shrink: 0;
    }
    .cat-name {
        font-size: 1.3rem;
        font-weight: 700;
    }
    .cat-meta {
        display: flex;
        gap: 1rem;
        font-size: 0.8rem;
        color: var(--text-secondary);
    }
    .cat-desc {
        color: var(--text-secondary);
        font-size: 0.9rem;
        line-height: 1.6;
        margin-bottom: 1.5rem;
        flex-grow: 1;
    }
    .cat-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    @media (max-width: 768px) {
        .category-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<section class="categories-hero">
    <div class="container">
        <div class="section-tag animate-fade-in">📚 Catégories</div>
        <h1 class="section-title animate-fade-in">Choisissez votre quiz</h1>
        <p class="section-subtitle animate-fade-in-delay-1">Sélectionnez une catégorie et répondez à 10 questions aléatoires</p>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <div class="category-grid">
            @foreach($categories as $category)
                <div class="card cat-card animate-fade-in-delay-{{ ($loop->index % 3) + 1 }}" style="--cat-color: {{ $category->color }};">
                    <div style="position:absolute; top:0; left:0; right:0; height:3px; background:{{ $category->color }};"></div>
                    <div class="cat-card-header">
                        <div class="cat-icon" style="background:{{ $category->color }}15; border:1px solid {{ $category->color }}30;">
                            {{ $category->icon }}
                        </div>
                        <div>
                            <h2 class="cat-name">{{ $category->name }}</h2>
                            <div class="cat-meta">
                                <span>📝 {{ $category->questions_count }} questions</span>
                                <span>🎮 {{ $category->game_sessions_count }} parties</span>
                            </div>
                        </div>
                    </div>
                    <p class="cat-desc">{{ $category->description }}</p>
                    <div class="cat-footer">
                        <div class="flex gap-1">
                            @if($category->questions_count >= 10)
                                <span class="badge badge-success">Prêt</span>
                            @else
                                <span class="badge badge-warning">{{ $category->questions_count }}/10 min</span>
                            @endif
                        </div>
                        <a href="{{ route('quiz.start', $category) }}" class="btn btn-primary btn-sm">
                            Jouer →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
