<?php $__env->startSection('content'); ?>

<section class="container-fluid p-0 position-relative overflow-hidden min-vh-100 d-flex flex-column">

    <?php echo $__env->make('partials.nav-murid', ['aktif' => 'materi'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <div class="position-absolute rounded-circle d-none d-md-block"
        style="background-color: #003366; width: 200px; height: 200px; right: -70px; top: 60px;"></div>

    <div class="position-absolute rounded-pill d-none d-md-block"
        style="background-color: #5CD300; width: 240px; height: 80px; left: 45%; bottom: -25px;"></div>

    <div class="container py-4 flex-grow-1 position-relative">

        <h2 class="fw-semibold mb-4">Materi <?php echo e($siswa && $siswa->rombel ? $siswa->rombel->nama_rombel : ''); ?></h2>

        <?php echo $__env->make('partials.alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div style="max-width: 640px;">

            <?php $__empty_1 = true; $__currentLoopData = $materis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $materi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                <div class="d-flex align-items-center gap-4 mb-4">

                    <div class="flex-grow-1 text-center py-4 px-3" style="background-color: #E2E8F0; border-radius: 45px; color: #6b7280;">
                        <div class="fs-5"><?php echo e($materi->judul); ?></div>
                        <div class="fs-5"><?php echo e($materi->semester); ?></div>
                    </div>

                    <a href="<?php echo e(route('murid.materi.show', $materi->id)); ?>"
                        class="btn rounded-pill text-white px-4" style="background-color: #0000FF;">
                        Lihat
                    </a>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <p class="text-muted">
                    <?php if(!$siswa): ?>
                        Kamu belum dimasukkan ke rombel. Hubungi gurumu.
                    <?php else: ?>
                        Belum ada materi untuk rombel kamu.
                    <?php endif; ?>
                </p>

            <?php endif; ?>

        </div>

    </div>

    <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\LearnDeskAri\resources\views/murid/dashboard.blade.php ENDPATH**/ ?>