<?php $__env->startSection('content'); ?>

<section class="container-fluid p-0 min-vh-100 d-flex flex-column position-relative overflow-hidden">

    <?php echo $__env->make('partials.nav-guru', ['aktif' => 'kuis'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="container py-4 flex-grow-1">

        <h1 class="fw-bold text-center mb-3">Kuis</h1>

        <?php echo $__env->make('partials.alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        
        <form action="<?php echo e(route('guru.kuis')); ?>" method="GET"
            class="d-flex justify-content-center mt-4 mb-5">

            <input type="text" name="q" value="<?php echo e(request('q')); ?>"
                class="form-control rounded-pill shadow px-4 text-center"
                style="max-width: 360px; border: 2px solid #e5e5e5;"
                placeholder="Cari Rombel">
        </form>

        <div class="row g-4 justify-content-between align-items-start">

            
            <div class="col-md-6 col-lg-5">

                <?php $__empty_1 = true; $__currentLoopData = $rombels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rombel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="d-flex align-items-center gap-3 mb-3">

                        <div class="flex-grow-1 text-center bg-white py-2 px-3"
                            style="border: 3px solid #e0e0e0; border-radius: 40px; box-shadow: 0 3px 6px rgba(0,0,0,0.1);">
                            <?php echo e($rombel->nama_rombel); ?>

                        </div>

                        <a href="<?php echo e(route('guru.kuis.upload', $rombel->id)); ?>"
                            class="btn btn-sm btn-light rounded-pill shadow-sm px-3 text-secondary small">
                            Upload kuis
                        </a>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-center text-muted mb-0">
                        <?php echo e(request('q') ? 'Rombel tidak ditemukan.' : 'Belum ada rombel.'); ?>


                        <?php if (! (request('q'))): ?>
                            <a href="<?php echo e(route('guru.import-murid')); ?>">Tambah rombel</a>
                        <?php endif; ?>
                    </p>
                <?php endif; ?>

            </div>

            
            <div class="col-md-6 col-lg-3 ms-auto d-flex justify-content-end align-items-center pe-0"
                style="min-height: 420px;">

                <img src="<?php echo e(asset('images/kuis.jpg')); ?>"
                    class="img-fluid"
                    style="max-height: 320px;"
                    alt="Ilustrasi kuis">

            </div>

        </div>

    </div>

    <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\LearnDeskAri\resources\views/guru/kuis/index.blade.php ENDPATH**/ ?>