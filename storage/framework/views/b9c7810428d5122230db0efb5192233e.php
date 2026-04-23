<?php $__env->startSection('title', 'Classement'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .lb-hero { padding: 3rem 0 1rem; text-align: center; }
    .lb-container { max-width: 900px; margin: 0 auto; padding: 0 1rem; }

    /* Podium */
    .podium-section { padding: 2rem 0; }
    .podium-row {
        display: flex;
        justify-content: center;
        align-items: flex-end;
        gap: 1.5rem;
        margin-bottom: 3rem;
    }
    .podium-card {
        text-align: center;
        padding: 2rem 1.5rem;
        border-radius: var(--radius-xl);
        min-width: 160px;
        transition: var(--transition);
        position: relative;
    }
    .podium-card:hover { transform: translateY(-6px); }
    .podium-card.first {
        background: linear-gradient(135deg, rgba(245,158,11,0.1), rgba(217,119,6,0.05));
        border: 1px solid rgba(245,158,11,0.3);
        padding: 2.5rem 2rem;
    }
    .podium-card.second {
        background: linear-gradient(135deg, rgba(156,163,175,0.1), rgba(107,114,128,0.05));
        border: 1px solid rgba(156,163,175,0.2);
    }
    .podium-card.third {
        background: linear-gradient(135deg, rgba(180,83,9,0.1), rgba(146,64,14,0.05));
        border: 1px solid rgba(180,83,9,0.2);
    }
    .podium-medal { font-size: 2.5rem; margin-bottom: 0.75rem; }
    .podium-card.first .podium-medal { font-size: 3rem; }
    .podium-card-name { font-weight: 700; font-size: 1.1rem; margin-bottom: 4px; }
    .podium-card-score { font-size: 1.4rem; font-weight: 800; }
    .podium-card.first .podium-card-score { color: #f59e0b; }
    .podium-card.second .podium-card-score { color: #9ca3af; }
    .podium-card.third .podium-card-score { color: #b45309; }
    .podium-card-games { font-size: 0.8rem; color: var(--text-secondary); margin-top: 4px; }

    /* Table */
    .lb-table-section { padding: 1rem 0 3rem; }
    .rank-cell { font-weight: 700; color: var(--text-muted); width: 60px; }
    .player-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .player-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: var(--gradient-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.85rem;
        color: white;
        flex-shrink: 0;
    }
    .player-name { font-weight: 600; }
    .score-cell { font-weight: 700; color: var(--accent-secondary); }
    .live-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        background: var(--success);
        border-radius: 50%;
        margin-right: 6px;
        animation: pulse 2s infinite;
    }

    @media (max-width: 640px) {
        .podium-row { flex-direction: column; align-items: center; }
        .podium-card { min-width: 200px; }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="lb-container">
    <div class="lb-hero animate-fade-in">
        <div class="section-tag"><span class="live-dot"></span> En Direct</div>
        <h1 class="section-title">🏆 Classement</h1>
        <p class="section-subtitle">Les meilleurs joueurs de la plateforme, mis à jour en temps réel</p>
    </div>

    <?php if($leaderboard->count() >= 3): ?>
    <div class="podium-section">
        <div class="podium-row animate-fade-in-delay-1">
            
            <div class="podium-card second">
                <div class="podium-medal">🥈</div>
                <div class="podium-card-name"><?php echo e($leaderboard[1]->name); ?></div>
                <div class="podium-card-score"><?php echo e(number_format($leaderboard[1]->total_score)); ?> pts</div>
                <div class="podium-card-games"><?php echo e($leaderboard[1]->games_count); ?> parties</div>
            </div>
            
            <div class="podium-card first">
                <div class="podium-medal">🥇</div>
                <div class="podium-card-name"><?php echo e($leaderboard[0]->name); ?></div>
                <div class="podium-card-score"><?php echo e(number_format($leaderboard[0]->total_score)); ?> pts</div>
                <div class="podium-card-games"><?php echo e($leaderboard[0]->games_count); ?> parties</div>
            </div>
            
            <div class="podium-card third">
                <div class="podium-medal">🥉</div>
                <div class="podium-card-name"><?php echo e($leaderboard[2]->name); ?></div>
                <div class="podium-card-score"><?php echo e(number_format($leaderboard[2]->total_score)); ?> pts</div>
                <div class="podium-card-games"><?php echo e($leaderboard[2]->games_count); ?> parties</div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="lb-table-section animate-fade-in-delay-2">
        <div class="table-container">
            <table id="leaderboard-table">
                <thead>
                    <tr>
                        <th>Rang</th>
                        <th>Joueur</th>
                        <th>Parties</th>
                        <th>Meilleur Score</th>
                        <th>Score Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $leaderboard; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $player): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="rank-cell">
                                <?php if($index === 0): ?> 🥇
                                <?php elseif($index === 1): ?> 🥈
                                <?php elseif($index === 2): ?> 🥉
                                <?php else: ?> #<?php echo e($index + 1); ?>

                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="player-cell">
                                    <div class="player-avatar"><?php echo e(strtoupper(substr($player->name, 0, 1))); ?></div>
                                    <span class="player-name"><?php echo e($player->name); ?></span>
                                </div>
                            </td>
                            <td><?php echo e($player->games_count); ?></td>
                            <td><?php echo e($player->best_score); ?>/10</td>
                            <td class="score-cell"><?php echo e(number_format($player->total_score)); ?> pts</td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="text-center" style="padding:3rem; color:var(--text-secondary);">
                                Aucun joueur pour le moment. Soyez le premier à jouer ! 🚀
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/leaderboard.blade.php ENDPATH**/ ?>