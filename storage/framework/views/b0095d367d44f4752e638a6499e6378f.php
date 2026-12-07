<?php $__env->startSection('content'); ?>

<section class="container-fluid p-0 min-vh-100 d-flex flex-column">

    <?php echo $__env->make('partials.nav-public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="container py-4 flex-grow-1">

        <div class="row align-items-center justify-content-center g-4">

            
            <div class="col-lg-5 text-center">
                <img src="<?php echo e(asset('images/login-illustration.jpg')); ?>"
                    class="img-fluid"
                    alt="Ilustrasi Login LearnDesk">
            </div>

            
            <div class="col-lg-5">

                
                <h1 class="text-center fw-normal mb-4">LOGIN</h1>

                <?php echo $__env->make('partials.alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <div class="p-4 bg-white"
                    style="border: 4px solid #d9d9d9; border-radius: 45px; box-shadow: 0 4px 10px rgba(0,0,0,0.12);">

                    <form action="<?php echo e(route('login.store')); ?>" method="POST">
                        <?php echo csrf_field(); ?>

                        
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="alert alert-danger rounded-4 py-2">
                                <?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        
                        <div class="mb-3">
                            <input type="email" name="email"
                                class="form-control rounded-pill py-2 px-4 shadow-sm"
                                placeholder="Email"
                                value="<?php echo e(old('email')); ?>" required autofocus>
                        </div>

                        
                        <div class="mb-2">
                            <input type="password" name="password"
                                class="form-control rounded-pill py-2 px-4 shadow-sm"
                                placeholder="Password" required>
                        </div>

                        
                        <div class="form-check mb-4 text-end">
                            <label class="form-check-label small text-secondary" for="remember">
                                Ingatkan Saya
                            </label>

                            <input type="checkbox" name="remember"
                                class="form-check-input float-none ms-1"
                                id="remember" value="1">
                        </div>

                        
                        <div class="text-center">
                            <button type="submit"
                                class="btn rounded-pill text-white px-5"
                                style="background-color: #0000FF;">
                                Masuk
                            </button>
                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\LearnDeskAri\resources\views/auth/login.blade.php ENDPATH**/ ?>