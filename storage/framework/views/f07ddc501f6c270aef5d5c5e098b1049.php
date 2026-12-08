<?php $__env->startSection('content'); ?>

<section class="container-fluid p-0 min-vh-100 d-flex flex-column position-relative overflow-hidden">

    <?php echo $__env->make('partials.nav-guru', ['aktif' => 'materi'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <img src="<?php echo e(asset('images/school-wikrama.jpg')); ?>" alt="Foto Gedung Sekolah"
        class="position-absolute d-none d-lg-block"
        style="width: 520px; height: 520px; bottom: -160px; right: -120px; object-fit: cover; border-radius: 50%; opacity: .9;">

    <div class="container py-4 flex-grow-1 position-relative">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h1 class="fw-bold mb-0">Materi</h1>

            <a href="<?php echo e(route('guru.materi.create')); ?>" class="btn rounded-pill text-white px-4" style="background-color: #1f3bb3;">
                <i class="fa-solid fa-plus me-1"></i> Upload Materi
            </a>
        </div>

        <?php echo $__env->make('partials.alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        
        <form action="<?php echo e(route('guru.materi')); ?>" method="GET" class="row g-2 mb-4" style="max-width: 560px;">
            <div class="col-7">
                <select name="rombel_id" class="form-select rounded-pill" onchange="this.form.submit()">
                    <option value="">Semua rombel</option>
                    <?php $__currentLoopData = $rombels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($r->id); ?>" <?php if(request('rombel_id') == $r->id): echo 'selected'; endif; ?>><?php echo e($r->nama_rombel); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-5">
                <select name="urut" class="form-select rounded-pill" onchange="this.form.submit()">
                    <option value="baru" <?php if(request('urut') != 'lama'): echo 'selected'; endif; ?>>Terbaru</option>
                    <option value="lama" <?php if(request('urut') == 'lama'): echo 'selected'; endif; ?>>Terlama</option>
                </select>
            </div>
        </form>

        <div style="max-width: 760px;">
            <?php $__empty_1 = true; $__currentLoopData = $materis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $materi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                <div class="d-flex align-items-center gap-3 mb-3">

                    <div class="flex-grow-1 py-3 px-4" style="background-color: #E2E8F0; border-radius: 40px;">
                        <div class="fw-semibold"><?php echo e($materi->judul); ?></div>
                        <div class="text-secondary small">
                            <?php echo e($materi->semester); ?> &middot; <?php echo e($materi->rombel->nama_rombel); ?>

                        </div>
                    </div>

                    <a href="<?php echo e(route('materi.file', $materi->id)); ?>" class="btn btn-sm rounded-pill text-white px-3" style="background-color: #0000FF;">
                        Lihat
                    </a>

                    <a href="<?php echo e(route('guru.materi.edit', $materi->id)); ?>" class="btn btn-sm btn-warning rounded-pill px-3">Edit</a>

                    <form action="<?php echo e(route('guru.materi.destroy', $materi->id)); ?>" method="POST" class="m-0"
                        onsubmit="return confirm('Hapus materi ini?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-sm rounded-pill text-white px-3" style="background-color: #EF4444;">Hapus</button>
                    </form>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-muted py-4">Belum ada materi. Tekan Upload Materi untuk menambahkan.</p>
            <?php endif; ?>
        </div>

    </div>

    <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\LearnDeskAri\resources\views/guru/materi/index.blade.php ENDPATH**/ ?>