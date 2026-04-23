<?php $__env->startSection('title', 'Connexion'); ?>

<?php $__env->startSection('content'); ?>
<section class="py-6">
    <div class="container-narrow">
        <div class="card-glass animate-scale-in" style="max-width:480px; margin:2rem auto;">
            <div class="text-center mb-4">
                <div style="font-size:3rem; margin-bottom:0.5rem;">🔐</div>
                <h1 style="font-size:1.8rem; font-weight:800;">Bon retour !</h1>
                <p style="color:var(--text-secondary); margin-top:0.5rem;">Connectez-vous pour continuer à jouer</p>
            </div>

            <?php if($errors->any()): ?>
                <div class="alert alert-error">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <p><?php echo e($error); ?></p>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="votreemail@exemple.com" value="<?php echo e(old('email')); ?>" required autofocus>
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
                <a href="<?php echo e(route('register')); ?>" style="color:var(--accent-secondary); text-decoration:none; font-weight:600;">S'inscrire</a>
            </p>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/auth/login.blade.php ENDPATH**/ ?>