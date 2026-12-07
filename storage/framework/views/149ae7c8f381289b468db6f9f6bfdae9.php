<?php $__env->startSection('content'); ?>

<section class="container-fluid p-0 min-vh-100 d-flex flex-column">

    <?php echo $__env->make('partials.nav-guru', ['aktif' => 'rekap'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="container py-4 flex-grow-1">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">

            <h1 class="fw-bold mb-0"><?php echo e($rombel->nama_rombel); ?> <small class="text-secondary fs-6">Data Lengkap</small></h1>

            
            <a href="<?php echo e(route('guru.rekap-nilai.export', $rombel->id)); ?>"
                class="btn rounded-pill text-white px-4" style="background-color: #10B981;">
                <i class="fa-solid fa-file-excel me-1"></i> Export Excel
            </a>

        </div>

        <?php echo $__env->make('partials.alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        
        <div class="table-responsive bg-white p-3 mb-5"
            style="border: 3px solid #e0e0e0; border-radius: 25px;">

            <table id="tabelNilai" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Murid</th>
                        <th>NIS</th>
                        <th>Kuis</th>
                        <th>Nilai</th>
                        <th>Pelanggaran</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $rekap; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $baris): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            <td><?php echo e($baris['nama']); ?></td>
                            <td><?php echo e($baris['nis']); ?></td>
                            <td><?php echo e($baris['kuis']); ?></td>
                            <td><?php echo e($baris['nilai'] ?? '-'); ?></td>
                            <td>
                                <?php if($baris['pelanggaran'] > 0): ?>
                                    <span class="badge text-bg-danger"><?php echo e($baris['pelanggaran']); ?></span>
                                <?php else: ?>
                                    0
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($baris['status']); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>

            <?php if($rekap->isEmpty()): ?>
                <p class="text-muted text-center mb-0">Belum ada murid atau nilai pada rombel ini.</p>
            <?php endif; ?>

        </div>

        
        <h4 class="fw-bold mb-3">Riwayat Pelanggaran</h4>

        <div class="table-responsive bg-white p-3 mb-4"
            style="border: 3px solid #e0e0e0; border-radius: 25px;">

            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Murid</th>
                        <th>Kuis</th>
                        <th>Jenis</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $pelanggarans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($p->created_at->format('d/m/Y H:i')); ?></td>
                            <td><?php echo e($p->pengerjaan->murid->name); ?></td>
                            <td><?php echo e($p->pengerjaan->share->kuis->judul); ?></td>
                            <td><?php echo e($p->jenis == 'keluar_fullscreen' ? 'Keluar fullscreen' : 'Pindah tab'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4" class="text-center text-muted">Belum ada pelanggaran tercatat.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>

        <a href="<?php echo e(route('guru.detail-rekap-nilai', $rombel->id)); ?>" class="btn btn-sm btn-outline-secondary rounded-pill">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>

    </div>

    <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <?php if(!$rekap->isEmpty()): ?>
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
        <script>
            window.addEventListener('load', function () {
                if (window.jQuery && jQuery.fn.DataTable) {
                    jQuery('#tabelNilai').DataTable({
                        pageLength: 10,
                        language: { search: 'Cari:', lengthMenu: 'Tampil _MENU_ data', info: 'Menampilkan _START_-_END_ dari _TOTAL_ data', paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }, zeroRecords: 'Data tidak ditemukan' }
                    });
                }
            });
        </script>
    <?php endif; ?>

</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\LearnDeskAri\resources\views/guru/data-lengkap-nilai.blade.php ENDPATH**/ ?>