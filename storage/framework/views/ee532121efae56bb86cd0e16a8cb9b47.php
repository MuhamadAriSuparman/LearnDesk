<?php $__env->startSection('content'); ?>

<section class="container-fluid p-0 min-vh-100 d-flex flex-column">

    <?php echo $__env->make('partials.nav-guru', ['aktif' => 'kuis'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="container py-4 flex-grow-1">

        
        <div class="mb-3">
            <a href="<?php echo e(route('guru.kuis')); ?>" class="text-dark text-decoration-none">
                <i class="fa-solid fa-arrow-left me-2"></i> Kembali
            </a>
        </div>

        <span class="badge rounded-pill text-dark px-3 py-2 mb-3"
            style="background-color: #e2e2e2; font-weight: 400;">
            <?php echo e($rombel->nama_rombel); ?>

        </span>

        <?php echo $__env->make('partials.alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        
        <?php if(session('link_baru')): ?>
            <div class="alert alert-info rounded-4 shadow-sm">
                <div class="fw-semibold mb-2">Link kuis siap dibagikan ke murid:</div>

                <div class="input-group">
                    <input type="text" class="form-control" id="linkBaru"
                        value="<?php echo e(session('link_baru')); ?>" readonly>

                    <button type="button" class="btn btn-primary" onclick="salinLink('linkBaru')">
                        <i class="fa-regular fa-copy me-1"></i> Salin Link
                    </button>
                </div>
            </div>
        <?php endif; ?>

        
        <form action="<?php echo e(route('guru.kuis.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            <input type="hidden" name="rombel_id" value="<?php echo e($rombel->id); ?>">

            <?php if($errors->any()): ?>
                <div class="alert alert-danger rounded-4">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div><?php echo e($error); ?></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <div class="row g-4 align-items-start">

                
                <div class="col-md-5 text-center">

                    <label for="fileSoal" class="d-inline-block bg-white p-3 mb-3"
                        style="cursor: pointer; border: 3px solid #e0e0e0; border-radius: 60px; width: 190px; box-shadow: 0 3px 6px rgba(0,0,0,0.1);">

                        <div>Upload</div>
                        <i class="fa-solid fa-download my-1"></i>
                        <div class="text-secondary small">Masukkan file soal</div>
                        <div id="namaFile" class="small text-primary text-break"></div>

                    </label>

                    <input type="file" id="fileSoal" name="file"
                        accept=".pdf,.docx" class="d-none"
                        onchange="document.getElementById('namaFile').textContent = this.files[0] ? this.files[0].name : ''">

                    <div class="mb-3">
                        <i class="fa-solid fa-file-pdf text-secondary me-2" style="font-size: 65px;"></i>
                        <i class="fa-solid fa-file-word text-secondary" style="font-size: 65px;"></i>
                    </div>

                    <p class="small text-secondary">
                        Format file: PDF atau DOCX
                    </p>

                </div>

                
                <div class="col-md-7">

                    <div class="bg-white p-4"
                        style="border: 3px solid #e0e0e0; border-radius: 50px; box-shadow: 0 3px 8px rgba(0,0,0,0.1);">

                        <div class="row g-2 mb-3">

                            <div class="col-8">
                                <input type="text" name="judul" value="<?php echo e(old('judul')); ?>"
                                    class="form-control rounded-pill"
                                    placeholder="Judul kuis" required>
                            </div>

                            <div class="col-4">
                                <input type="number" name="durasi" value="<?php echo e(old('durasi')); ?>"
                                    min="1" class="form-control rounded-pill"
                                    placeholder="Durasi (menit)">
                            </div>

                        </div>

                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jenis Kuis</label>

                            <select name="jenis" id="jenisKuis"
                                class="form-select rounded-pill" required>

                                <option value="biasa"
                                    <?php if(old('jenis', 'biasa') == 'biasa'): echo 'selected'; endif; ?>>
                                    Kuis Biasa
                                </option>

                                <option value="remedial"
                                    <?php if(old('jenis') == 'remedial'): echo 'selected'; endif; ?>>
                                    Kuis Remedial
                                </option>

                            </select>
                        </div>

                        
                        <div class="mb-3" id="pilihanKuisAsal" style="display: none;">

                            <label class="form-label fw-semibold">Pilih Kuis Asal</label>

                            <select name="kuis_asal_id" id="kuisAsal"
                                class="form-select rounded-pill">

                                <option value="">-- Pilih kuis asal --</option>

                                <?php $__currentLoopData = $kuisAsal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $asal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($asal->id); ?>"
                                        <?php if(old('kuis_asal_id') == $asal->id): echo 'selected'; endif; ?>>
                                        <?php echo e($asal->judul); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </select>

                            <small class="text-secondary">
                                Kuis ini khusus untuk murid yang memperoleh nilai
                                di bawah 75 pada kuis asal.
                            </small>

                        </div>

                        <p class="text-center mb-2">Catatan/quote dalam pengerjaan kuis</p>

                        <textarea name="catatan" rows="4" maxlength="500"
                            class="form-control mb-3"
                            style="border: 3px solid #e0e0e0; border-radius: 35px;"
                            placeholder="Ketik disini......"><?php echo e(old('catatan')); ?></textarea>

                        <div class="text-center">
                            <button type="submit" class="btn btn-sm rounded-pill text-white px-4"
                                style="background-color: #7A4A12;">
                                Kirim
                            </button>
                        </div>

                    </div>

                </div>

            </div>
        </form>

        
        <h5 class="fw-bold mt-5 mb-3">Kuis <?php echo e($rombel->nama_rombel); ?></h5>

        <div class="list-group mb-4">

            <?php $__empty_1 = true; $__currentLoopData = $kuisRombel; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kuis): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                <div class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">

                    <div>
                        <strong><?php echo e($kuis->judul); ?></strong>

                        
                        <?php if($kuis->jenis == 'remedial'): ?>
                            <span class="badge bg-warning text-dark ms-1">Remedial</span>
                        <?php else: ?>
                            <span class="badge bg-secondary ms-1">Biasa</span>
                        <?php endif; ?>

                        <span class="text-secondary small ms-2">
                            <?php echo e($kuis->soals_count); ?> soal,
                            <?php echo e($kuis->durasi ? $kuis->durasi . ' menit' : 'Tanpa batas waktu'); ?>

                        </span>
                    </div>

                    <div class="d-flex gap-2">

                        
                        <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 btn-share"
                            data-kuis="<?php echo e($kuis->id); ?>"
                            data-bs-toggle="modal" data-bs-target="#modalShare">
                            Share
                        </button>

                        <form action="<?php echo e(route('guru.kuis.destroy', $kuis->id)); ?>"
                            method="POST" class="m-0"
                            onsubmit="return confirm('Hapus kuis ini beserta soal dan link share-nya?')">

                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>

                            <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3">
                                Hapus
                            </button>

                        </form>

                    </div>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <div class="list-group-item text-muted">
                    Belum ada kuis di rombel ini.
                </div>

            <?php endif; ?>

        </div>

        
        <h5 class="fw-bold mb-3">Riwayat Share</h5>

        <div class="table-responsive">

            <table class="table table-sm align-middle">

                <thead>
                    <tr>
                        <th>Kuis</th>
                        <th>Dibagikan ke</th>
                        <th>Waktu</th>
                        <th>Link</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php $__empty_1 = true; $__currentLoopData = $shares; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $share): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                        <tr>

                            <td><?php echo e($share->kuis->judul); ?></td>

                            <td><?php echo e($share->rombel->nama_rombel); ?></td>

                            <td><?php echo e($share->dibagikan_at->format('d/m/Y H:i')); ?></td>

                            <td>
                                <input type="hidden" id="link<?php echo e($share->id); ?>"
                                    value="<?php echo e(route('murid.kuis.pengerjaan', $share->token)); ?>">

                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill"
                                    onclick="salinLink('link<?php echo e($share->id); ?>')">
                                    <i class="fa-regular fa-copy me-1"></i> Salin Link
                                </button>
                            </td>

                            <td>

                                <form action="<?php echo e(route('guru.kuis.share.toggle', $share->id)); ?>"
                                    method="POST" class="m-0">

                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>

                                    <button type="submit"
                                        class="btn btn-sm rounded-pill <?php echo e($share->aktif ? 'btn-success' : 'btn-secondary'); ?>">
                                        <?php echo e($share->aktif ? 'Aktif' : 'Nonaktif'); ?>

                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Belum ada kuis yang dibagikan.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <div class="modal fade" id="modalShare" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content rounded-5 p-2">

                <form action="<?php echo e(route('guru.kuis.share')); ?>" method="POST">

                    <?php echo csrf_field(); ?>

                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold">Bagikan Kuis</h5>

                        <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Tutup">
                        </button>
                    </div>

                    <div class="modal-body">

                        <label class="form-label">Pilih kuis</label>

                        <select name="kuis_id" id="pilihKuis"
                            class="form-select rounded-pill mb-3" required>

                            <option value="">-- pilih kuis --</option>

                            <?php $__currentLoopData = $semuaKuis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kuis): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($kuis->id); ?>">
                                    <?php echo e($kuis->judul); ?>

                                    (<?php echo e($kuis->rombel_id == $rombel->id ? $rombel->nama_rombel : 'rombel lain'); ?>)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </select>

                        <label class="form-label">Pilih rombel tujuan</label>

                        <select name="rombel_id" class="form-select rounded-pill" required>

                            <?php $__currentLoopData = $rombels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($r->id); ?>" <?php if($r->id == $rombel->id): echo 'selected'; endif; ?>>
                                    <?php echo e($r->nama_rombel); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </select>

                        <p class="small text-secondary mt-3 mb-0">
                            Setiap kali kamu menekan Bagikan, sistem membuat link baru yang berbeda.
                        </p>

                    </div>

                    <div class="modal-footer border-0">

                        <button type="button" class="btn btn-secondary rounded-pill px-4"
                            data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            Bagikan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    
    <div class="toast-container position-fixed bottom-0 end-0 p-3">

        <div id="toastSalin" class="toast text-bg-success border-0"
            role="status" aria-live="polite">

            <div class="d-flex">
                <div class="toast-body">
                    Link berhasil disalin.
                </div>

                <button type="button" class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast" aria-label="Tutup">
                </button>
            </div>

        </div>

    </div>

    <script>
        // Mengatur tampilan pilihan kuis asal.
        var jenisKuis = document.getElementById('jenisKuis');
        var pilihanKuisAsal = document.getElementById('pilihanKuisAsal');
        var kuisAsal = document.getElementById('kuisAsal');

        function tampilkanKuisAsal() {
            if (jenisKuis.value == 'remedial') {
                pilihanKuisAsal.style.display = 'block';
                kuisAsal.required = true;
            } else {
                pilihanKuisAsal.style.display = 'none';
                kuisAsal.required = false;
                kuisAsal.value = '';
            }
        }

        // Menjalankan fungsi saat jenis kuis berubah.
        jenisKuis.addEventListener('change', tampilkanKuisAsal);

        // Mempertahankan pilihan setelah validasi gagal.
        tampilkanKuisAsal();

        // Tombol Share pada daftar kuis mengisi pilihan kuis di pop-up.
        document.querySelectorAll('.btn-share').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                document.getElementById('pilihKuis').value = tombol.dataset.kuis;
            });
        });

        // Menyalin link ke clipboard, lalu menampilkan notifikasi.
        function salinLink(idInput) {
            var input = document.getElementById(idInput);
            var teks = input.value;

            function berhasil() {
                bootstrap.Toast.getOrCreateInstance(document.getElementById('toastSalin')).show();
            }

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(teks).then(berhasil);
            } else {
                input.type = 'text';
                input.select();
                document.execCommand('copy');
                input.type = idInput == 'linkBaru' ? 'text' : 'hidden';
                berhasil();
            }
        }
    </script>

</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\LearnDeskAri\resources\views/guru/kuis/upload.blade.php ENDPATH**/ ?>