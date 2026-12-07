<?php $__env->startSection('content'); ?>

<section class="container-fluid p-0 position-relative overflow-hidden min-vh-100 d-flex flex-column">

    <?php echo $__env->make('partials.nav-murid', ['aktif' => 'kuis'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="position-absolute rounded-circle d-none d-md-block"
        style="background-color: #003366; width: 200px; height: 200px; right: -70px; top: 60px;"></div>

    <div class="container py-4 flex-grow-1 position-relative">

        <h2 class="fw-semibold mb-4">Kuis</h2>

        <?php echo $__env->make('partials.alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        
        <?php $__currentLoopData = $notifikasis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="alert alert-info rounded-4 shadow-sm">
                <i class="fa-regular fa-bell me-2"></i> <?php echo e($notif->pesan); ?>

            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <div style="max-width: 640px;">

            
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">

                    <h5 class="fw-semibold mb-2">Masukkan Link Kuis</h5>

                    <p class="text-muted small">
                        Masukkan link kuis yang telah dibagikan oleh guru untuk mulai mengerjakan.
                    </p>

                    <form action="<?php echo e(route('murid.kuis.buka-link')); ?>" method="POST">
                        <?php echo csrf_field(); ?>

                        <div class="input-group">
                            <input
                                type="text"
                                name="link_kuis"
                                class="form-control rounded-start-pill"
                                placeholder="Tempel link kuis di sini..."
                                value="<?php echo e(old('link_kuis')); ?>"
                                required
                            >

                            <button type="submit"
                                class="btn text-white rounded-end-pill px-4"
                                style="background-color: #2D19F8;">
                                Buka Kuis
                            </button>
                        </div>
                    </form>

                </div>
            </div>

            
            <?php $__empty_1 = true; $__currentLoopData = $shares; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $share): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                <?php ($p = $pengerjaans->get($share->id)); ?>

                <div class="d-flex align-items-center gap-4 mb-4">

                    <div class="flex-grow-1 text-center py-3 px-3"
                        style="background-color: #E2E8F0; border-radius: 45px; color: #4b5563;">

                        <div class="fs-5"><?php echo e($share->kuis->judul); ?></div>
                        <div class="small"><?php echo e($share->kuis->durasi); ?> menit</div>

                    </div>

                    
                    <?php if($p && $p->selesai_at): ?>

                        <span class="badge rounded-pill text-bg-success px-3 py-2">
                            Sudah Dikumpulkan
                        </span>

                    
                    <?php elseif($p && $p->mulai_at): ?>

                        <a href="<?php echo e(route('murid.kuis.pengerjaan', $share->token)); ?>"
                            class="btn rounded-pill text-white px-4"
                            style="background-color: #2D19F8;">
                            Lanjutkan
                        </a>

                    
                    <?php else: ?>

                        <span class="badge rounded-pill text-bg-secondary px-3 py-2">
                            Belum Dikerjakan
                        </span>

                    <?php endif; ?>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <p class="text-muted">
                    Belum ada kuis yang dibagikan ke rombel kamu.
                </p>

            <?php endif; ?>

        </div>

    </div>

    <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\LearnDeskAri\resources\views/murid/kuis/index.blade.php ENDPATH**/ ?>