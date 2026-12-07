<?php $__env->startSection('content'); ?>

<section class="container-fluid p-0 min-vh-100 d-flex flex-column">

    <?php echo $__env->make('partials.nav-guru', ['aktif' => 'rekap'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="container py-4 flex-grow-1">

        <h1 class="fw-bold text-center mb-3">Rekap Nilai</h1>

        <?php echo $__env->make('partials.alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        
        <form action="<?php echo e(route('guru.rekap-nilai')); ?>" method="GET"
            class="d-flex justify-content-center align-items-center gap-2 mt-4 mb-5">

            <input type="text" name="q" value="<?php echo e(request('q')); ?>"
                class="form-control rounded-pill shadow px-4"
                style="max-width: 320px; border: 2px solid #e5e5e5;"
                placeholder="Cari Rombel">

            <a href="<?php echo e(route('guru.import-murid')); ?>"
                class="btn btn-light rounded-circle shadow fw-bold" title="Tambah rombel">
                <i class="fa-solid fa-plus"></i>
            </a>

        </form>

        
        <div class="row g-4 justify-content-between align-items-start">

            <div class="col-md-6 col-lg-5">

                <?php $__empty_1 = true; $__currentLoopData = $rombels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rombel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                    <div class="d-flex align-items-center gap-3 mb-3">

                        <div class="flex-grow-1 text-center bg-white py-2 px-3"
                            style="border: 3px solid #e0e0e0; border-radius: 40px; box-shadow: 0 3px 6px rgba(0,0,0,0.1);">
                            <?php echo e($rombel->nama_rombel); ?>

                        </div>

                        <a href="<?php echo e(route('guru.detail-rekap-nilai', $rombel->id)); ?>"
                            class="btn btn-sm rounded-pill text-white px-3"
                            style="background-color: #1D4ED8;">
                            Lihat
                        </a>

                        
                        <form action="<?php echo e(route('guru.rombels.destroy', $rombel->id)); ?>"
                            method="POST" class="m-0"
                            onsubmit="return confirm('Hapus rombel <?php echo e($rombel->nama_rombel); ?>? Data murid, materi, dan kuis di rombel ini ikut terhapus.')">

                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>

                            <button type="submit"
                                class="btn btn-sm rounded-pill text-white px-3"
                                style="background-color: #EF4444;">
                                Hapus
                            </button>

                        </form>

                    </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                    <p class="text-center text-muted py-5 mb-0">
                        <?php echo e(request('q') ? 'Rombel tidak ditemukan.' : 'Belum ada data rombel.'); ?>

                    </p>

                <?php endif; ?>

            </div>

        </div>

    </div>

    <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\LearnDeskAri\resources\views/guru/rekap-nilai.blade.php ENDPATH**/ ?>