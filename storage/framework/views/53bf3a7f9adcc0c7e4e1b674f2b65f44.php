
<nav class="navbar bg-white py-3" style="border-bottom: 2px solid #e0e0e0;">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center fw-bold fs-6 text-decoration-none" href="<?php echo e(route('guru.dashboard')); ?>">
            <img src="<?php echo e(asset('images/logo.jpg')); ?>" alt="Logo LearnDesk" style="height: 45px;" class="me-2">
            LearnDesk
        </a>

        <div class="ms-auto d-flex align-items-center gap-4">

            <?php $__currentLoopData = ['rekap' => ['Rekap Nilai', 'guru.rekap-nilai'], 'materi' => ['Materi', 'guru.materi'], 'kuis' => ['Kuis', 'guru.kuis']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kunci => [$nama, $rute]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route($rute)); ?>"
                    class="text-dark text-decoration-none small <?php echo e(($aktif ?? '') == $kunci ? 'border-bottom border-2 border-dark pb-1' : 'text-secondary'); ?>">
                    <?php echo e($nama); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            
            <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3">
                    Logout
                </button>
            </form>

        </div>

    </div>
</nav>
<?php /**PATH C:\laragon\www\LearnDeskAri\resources\views/partials/nav-guru.blade.php ENDPATH**/ ?>