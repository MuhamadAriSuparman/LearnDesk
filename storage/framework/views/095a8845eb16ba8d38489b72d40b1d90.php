<?php $__env->startSection('content'); ?>

<section class="container-fluid p-0 min-vh-100 d-flex flex-column">

    <?php echo $__env->make('partials.nav-public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <div class="container py-5 flex-grow-1">

        <div class="row align-items-center g-4">

            <div class="col-lg-6">
                <h1 class="fw-bold fst-italic fs-3 mb-4">
                    Materi, Kuis, dan Nilai<br>
                    dalam <span class="text-primary">satu platform</span>
                </h1>

                <p class="fst-italic fs-5 mb-0">
                    Platform pembelajaran digital untuk guru dan murid.
                    Kelola materi, kuis, dan nilai dalam satu aplikasi
                </p>
            </div>

            <div class="col-lg-6 text-center">
                <img src="<?php echo e(asset('images/home-students.jpg')); ?>"
                    class="img-fluid rounded-4"
                    alt="Murid belajar bersama di LearnDesk">
            </div>

        </div>

    </div>

    <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\LearnDeskAri\resources\views/welcome.blade.php ENDPATH**/ ?>