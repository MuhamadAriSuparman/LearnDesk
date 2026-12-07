
<?php if(session('success')): ?>
    <div class="alert alert-success rounded-4 shadow-sm"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="alert alert-danger rounded-4 shadow-sm"><?php echo e(session('error')); ?></div>
<?php endif; ?>

<?php $__currentLoopData = ['galat_import' => 'Baris yang dilewati', 'galat_soal' => 'Soal belum bisa disimpan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kunci => $judul): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if(session($kunci) && count(session($kunci)) > 0): ?>
        <div class="alert alert-warning rounded-4 shadow-sm">
            <strong><?php echo e($judul); ?>:</strong>
            <ul class="mb-0 small">
                <?php $__currentLoopData = session($kunci); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pesan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($pesan); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH C:\laragon\www\LearnDeskAri\resources\views/partials/alert.blade.php ENDPATH**/ ?>