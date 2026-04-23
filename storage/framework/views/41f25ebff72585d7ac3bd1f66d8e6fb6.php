<?php $__env->startSection('title', 'Accueil'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .hero {
        padding: 6rem 0 4rem;
        position: relative;
        overflow: hidden;
    }
    .hero::before {
        content: '';
        position: absolute;
        top: -100px;
        left: 50%;
        transform: translateX(-50%);
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(99,102,241,0.12) 0%, transparent 70%);
        pointer-events: none;
    }
    .hero-content {
        text-align: center;
        position: relative;
        z-index: 2;
    }
    .hero-title {
        font-size: 3.5rem;
        font-weight: 900;
        line-height: 1.1;
        margin-bottom: 1.5rem;
    }
    .hero-title span {
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .hero-desc {
        font-size: 1.2rem;
        color: var(--text-secondary);
        max-width: 600px;
        margin: 0 auto 2.5rem;
        line-height: 1.7;
    }
    .hero-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }
    .hero-stats {
        display: flex;
        justify-content: center;
        gap: 3rem;
        margin-top: 4rem;
        flex-wrap: wrap;
    }
    .hero-stat {
        text-align: center;
    }
    .hero-stat .stat-value { font-size: 2.5rem; }

    /* ─── FEATURES ─── */
    .features-section { padding: 5rem 0; }
    .feature-card {
        text-align: center;
        padding: 2rem;
    }
    .feature-icon {
        width: 64px;
        height: 64px;
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin: 0 auto 1rem;
        background: rgba(99, 102, 241, 0.1);
        border: 1px solid rgba(99, 102, 241, 0.2);
    }
    .feature-title {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    .feature-desc {
        color: var(--text-secondary);
        font-size: 0.9rem;
        line-height: 1.6;
    }

    /* ─── CATEGORIES PREVIEW ─── */
    .categories-section { padding: 5rem 0; }
    .category-card {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.25rem;
        cursor: pointer;
        text-decoration: none;
        color: inherit;
    }
    .category-icon-box {
        width: 50px;
        height: 50px;
        border-radius: var(--radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }
    .category-info h3 {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 2px;
    }
    .category-info p {
        font-size: 0.8rem;
        color: var(--text-secondary);
    }

    /* ─── TOP PLAYERS ─── */
    .top-section { padding: 5rem 0; }
    .podium {
        display: flex;
        justify-content: center;
        align-items: flex-end;
        gap: 1rem;
        margin-top: 2rem;
    }
    .podium-item {
        text-align: center;
        padding: 1.5rem;
        border-radius: var(--radius-lg);
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        width: 180px;
        transition: var(--transition);
    }
    .podium-item:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-glow);
    }
    .podium-rank {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }
    .podium-name {
        font-weight: 700;
        font-size: 1rem;
        margin-bottom: 4px;
    }
    .podium-score {
        color: var(--accent-secondary);
        font-weight: 600;
        font-size: 1.2rem;
    }
    .podium-item.gold { border-color: rgba(245, 158, 11, 0.3); }
    .podium-item.silver { border-color: rgba(156, 163, 175, 0.3); }
    .podium-item.bronze { border-color: rgba(180, 83, 9, 0.3); }
    .podium-item.gold .podium-score { color: #f59e0b; }

    @media (max-width: 768px) {
        .hero-title { font-size: 2.2rem; }
        .hero-stats { gap: 1.5rem; }
        .podium { flex-direction: column; align-items: center; }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content animate-fade-in">
            <div class="section-tag">🎯 Quiz en Temps Réel</div>
            <h1 class="hero-title">
                Testez vos connaissances<br>avec <span>Live Poll</span>
            </h1>
            <p class="hero-desc">
                Rejoignez la plateforme de quiz interactive la plus dynamique. Affrontez d'autres joueurs en temps réel, grimpez dans le classement et prouvez que vous êtes le meilleur !
            </p>
            <div class="hero-actions">
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('categories.index')); ?>" class="btn btn-primary btn-lg">🚀 Jouer maintenant</a>
                    <a href="<?php echo e(route('leaderboard')); ?>" class="btn btn-outline btn-lg">🏆 Classement</a>
                <?php else: ?>
                    <a href="<?php echo e(route('register')); ?>" class="btn btn-primary btn-lg">🚀 Commencer gratuitement</a>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-outline btn-lg">Se connecter</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="hero-stats animate-fade-in-delay-2">
            <div class="hero-stat">
                <div class="stat-value"><?php echo e(number_format($stats['total_users'])); ?></div>
                <div class="stat-label">Joueurs</div>
            </div>
            <div class="hero-stat">
                <div class="stat-value"><?php echo e(number_format($stats['total_games'])); ?></div>
                <div class="stat-label">Parties jouées</div>
            </div>
            <div class="hero-stat">
                <div class="stat-value"><?php echo e($stats['total_categories']); ?></div>
                <div class="stat-label">Catégories</div>
            </div>
            <div class="hero-stat">
                <div class="stat-value"><?php echo e(number_format($stats['total_questions_answered'])); ?></div>
                <div class="stat-label">Réponses</div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <div class="section-header animate-fade-in">
            <div class="section-tag">Fonctionnalités</div>
            <h2 class="section-title">Pourquoi Live Poll ?</h2>
        </div>
        <div class="grid grid-3">
            <div class="card feature-card animate-fade-in-delay-1">
                <div class="feature-icon">⚡</div>
                <h3 class="feature-title">Temps Réel</h3>
                <p class="feature-desc">Classement mis à jour instantanément grâce aux WebSockets. Voyez votre rang évoluer en direct !</p>
            </div>
            <div class="card feature-card animate-fade-in-delay-2">
                <div class="feature-icon">🎲</div>
                <h3 class="feature-title">Questions Aléatoires</h3>
                <p class="feature-desc">10 questions tirées au hasard à chaque partie. Chaque session est unique et stimulante !</p>
            </div>
            <div class="card feature-card animate-fade-in-delay-3">
                <div class="feature-icon">🏆</div>
                <h3 class="feature-title">Classement Global</h3>
                <p class="feature-desc">Affrontez les meilleurs joueurs de la plateforme et tentez d'atteindre le sommet du leaderboard.</p>
            </div>
        </div>
    </div>
</section>

<!-- Categories Preview -->
<section class="categories-section">
    <div class="container">
        <div class="section-header animate-fade-in">
            <div class="section-tag">Catégories</div>
            <h2 class="section-title">Choisissez votre terrain de jeu</h2>
            <p class="section-subtitle">6 catégories variées pour tester toutes vos connaissances</p>
        </div>
        <div class="grid grid-3">
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php if(auth()->guard()->check()): ?><?php echo e(route('quiz.start', $category)); ?><?php else: ?><?php echo e(route('login')); ?><?php endif; ?>" class="card category-card animate-fade-in-delay-<?php echo e(($loop->index % 3) + 1); ?>">
                    <div class="category-icon-box" style="background: <?php echo e($category->color); ?>20; border: 1px solid <?php echo e($category->color); ?>40;">
                        <?php echo e($category->icon); ?>

                    </div>
                    <div class="category-info">
                        <h3><?php echo e($category->name); ?></h3>
                        <p><?php echo e($category->questions_count); ?> questions</p>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<!-- Top Players -->
<?php if($topPlayers->count() > 0): ?>
<section class="top-section">
    <div class="container">
        <div class="section-header animate-fade-in">
            <div class="section-tag">🏅 Meilleurs Joueurs</div>
            <h2 class="section-title">Le Podium</h2>
        </div>
        <div class="podium animate-fade-in-delay-1">
            <?php $__currentLoopData = $topPlayers->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $player): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="podium-item <?php echo e(['gold','silver','bronze'][$i] ?? ''); ?>">
                    <div class="podium-rank"><?php echo e(['🥇','🥈','🥉'][$i] ?? ($i + 1)); ?></div>
                    <div class="podium-name"><?php echo e($player->name); ?></div>
                    <div class="podium-score"><?php echo e(number_format($player->total_score)); ?> pts</div>
                    <div style="color:var(--text-secondary); font-size:0.8rem; margin-top:4px;"><?php echo e($player->games_count); ?> parties</div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/home.blade.php ENDPATH**/ ?>