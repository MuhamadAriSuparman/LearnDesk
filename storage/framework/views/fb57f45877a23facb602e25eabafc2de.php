
<nav class="navbar bg-white py-3" style="border-bottom: 2px solid #e0e0e0;">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center fw-bold fs-6 text-decoration-none" href="<?php echo e(route('murid.kuis')); ?>">
            <img src="<?php echo e(asset('images/logo.jpg')); ?>" alt="Logo LearnDesk" style="height: 45px;" class="me-2">
            LearnDesk
        </a>

        <div class="ms-auto d-flex align-items-center gap-4">

            <a href="<?php echo e(route('murid.dashboard')); ?>"
                class="text-decoration-none small <?php echo e(($aktif ?? '') == 'materi' ? 'text-dark border-bottom border-2 border-dark pb-1' : 'text-secondary'); ?>">Materi</a>

            <a href="<?php echo e(route('murid.kuis')); ?>"
                class="text-decoration-none small <?php echo e(($aktif ?? '') == 'kuis' ? 'text-dark border-bottom border-2 border-dark pb-1' : 'text-secondary'); ?>">Kuis</a>

            <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3">Logout</button>
            </form>

        </div>

    </div>
</nav>
<?php /**PATH C:\laragon\www\LearnDeskAri\resources\views/partials/nav-murid.blade.php ENDPATH**/ ?>