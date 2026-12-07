<?php $__env->startSection('content'); ?>

<section class="container-fluid p-0 position-relative overflow-hidden min-vh-100 d-flex flex-column">

    
    <nav class="navbar bg-white py-3" style="border-bottom: 2px solid #e0e0e0;">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center fw-bold fs-6 text-decoration-none" href="<?php echo e(route('guru.dashboard')); ?>">
                <img src="<?php echo e(asset('images/logo.jpg')); ?>" alt="Logo LearnDesk" style="height: 45px;" class="me-2">
                LearnDesk
            </a>

            <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-danger rounded-pill px-4">
                    Logout
                </button>
            </form>

        </div>
    </nav>

    
    <div class="position-absolute rounded-4 d-none d-md-block"
        style="background-color: #2D19F8; width: 100px; height: 220px; left: -45px; top: 220px;"></div>

    
    <div class="position-absolute rounded-4 d-none d-md-block"
        style="background-color: #5CD300; width: 120px; height: 160px; right: -40px; bottom: 60px;"></div>

    <div class="container py-5 position-relative flex-grow-1">

        
        <?php echo $__env->make('partials.alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        
        <div class="row justify-content-center g-4 mb-4">

            <div class="col-md-5 col-lg-4">
                <?php echo $__env->make('guru.partials.kartu-menu', [
                    'judul' => 'Rekap Nilai',
                    'tombol' => 'Masuk',
                    'rute' => route('guru.rekap-nilai')
                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>

        </div>

        
        <div class="row justify-content-center g-4">

            <div class="col-md-5 col-lg-4">
                <?php echo $__env->make('guru.partials.kartu-menu', [
                    'judul' => 'Materi',
                    'tombol' => 'Masuk',
                    'rute' => route('guru.materi')
                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>

            <div class="col-md-5 col-lg-4">
                <?php echo $__env->make('guru.partials.kartu-menu', [
                    'judul' => 'Kuis',
                    'tombol' => 'Masuk',
                    'rute' => route('guru.kuis')
                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>

        </div>

    </div>

    
    <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\LearnDeskAri\resources\views/guru/dashboard.blade.php ENDPATH**/ ?>