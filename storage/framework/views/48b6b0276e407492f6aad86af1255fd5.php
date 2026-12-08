<?php $__env->startSection('content'); ?>

<section class="container-fluid p-0 min-vh-100 d-flex flex-column">

    <?php echo $__env->make('partials.nav-guru', ['aktif' => 'materi'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="container py-4 flex-grow-1">

        <div class="row justify-content-center">
            <div class="col-lg-7">

                
                <?php ($edit = $materi->exists); ?>

                <div class="text-center bg-white p-4 p-md-5"
                    style="border: 4px solid #cccccc; border-radius: 60px; box-shadow: 0 4px 12px rgba(0,0,0,0.12);">

                    <h4 class="fw-normal mb-4">
                        <?php echo e($edit ? 'Edit materi' : 'Upload Materi disini dalam bentuk pdf/word'); ?>

                    </h4>

                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger rounded-4 text-start small">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div><?php echo e($error); ?></div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo e($edit ? route('guru.materi.update', $materi->id) : route('guru.materi.store')); ?>"
                        method="POST" enctype="multipart/form-data" class="text-start">
                        <?php echo csrf_field(); ?>
                        <?php if($edit): ?>
                            <?php echo method_field('PUT'); ?>
                        <?php endif; ?>

                        <div class="text-center mb-3">
                            <label for="fileMateri" style="cursor: pointer;">
                                <i class="fa-solid fa-image" style="font-size: 70px;"></i>
                                <div>
                                    <span class="btn rounded-pill text-white px-4 mt-2" style="background-color: #1f3bb3;">Click In Here</span>
                                </div>
                                <div id="namaFile" class="text-muted small mt-2">
                                    <?php echo e($edit && $materi->file ? 'File saat ini tersimpan (pilih file baru untuk mengganti)' : ''); ?>

                                </div>
                            </label>
                            <input type="file" id="fileMateri" name="file" accept=".pdf,.doc,.docx,.ppt,.pptx" class="d-none"
                                onchange="document.getElementById('namaFile').textContent = this.files[0] ? this.files[0].name : ''">
                        </div>

                        <input type="text" name="judul" value="<?php echo e(old('judul', $materi->judul)); ?>"
                            class="form-control rounded-pill mb-3 px-4" placeholder="Judul materi" required>

                        <input type="text" name="semester" value="<?php echo e(old('semester', $materi->semester)); ?>"
                            class="form-control rounded-pill mb-3 px-4" placeholder="Masukan semester materi tersebut" required>

                        <select name="rombel_id" class="form-select rounded-pill mb-3 px-4" required>
                            <option value="">Pilih rombel tujuan</option>
                            <?php $__currentLoopData = $rombels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($r->id); ?>" <?php if(old('rombel_id', $materi->rombel_id) == $r->id): echo 'selected'; endif; ?>><?php echo e($r->nama_rombel); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>

                        <textarea name="deskripsi" rows="3" class="form-control mb-4 px-4"
                            style="border-radius: 25px;" placeholder="Deskripsi materi (boleh kosong)"><?php echo e(old('deskripsi', $materi->deskripsi)); ?></textarea>

                        <div class="text-center">
                            <a href="<?php echo e(route('guru.materi')); ?>" class="btn btn-secondary rounded-pill px-4 me-2">Batal</a>
                            <button type="submit" class="btn rounded-pill text-white px-5" style="background-color: #1f3bb3;">
                                Kirim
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\LearnDeskAri\resources\views/guru/materi/create.blade.php ENDPATH**/ ?>