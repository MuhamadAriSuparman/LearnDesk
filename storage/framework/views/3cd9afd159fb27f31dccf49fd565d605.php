<?php $__env->startSection('content'); ?>

<section class="container-fluid p-0 min-vh-100 d-flex flex-column">

    <?php echo $__env->make('partials.nav-guru', ['aktif' => 'rekap'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="container py-4 flex-grow-1" style="max-width: 760px;">

        <h1 class="fw-bold mb-2"><?php echo e($rombel->nama_rombel); ?></h1>

        <a href="<?php echo e(route('guru.data-lengkap-nilai', $rombel->id)); ?>"
            class="text-secondary text-decoration-none d-inline-block mb-4">
            <i class="fa-regular fa-folder-open fs-4 me-2 align-middle text-dark"></i>
            Lihat data lengkap
        </a>

        <?php echo $__env->make('partials.alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-1">Grafik Rata-rata Nilai Kuis</h5>

                <p class="text-muted small mb-4">
                    Rata-rata nilai murid yang sudah menyelesaikan setiap kuis.
                </p>

                <?php if($rataRataKuis->isNotEmpty()): ?>

                    <div style="height: 300px;">
                        <canvas id="grafikNilaiKuis"></canvas>
                    </div>

                <?php else: ?>

                    <p class="text-muted text-center py-4 mb-0">
                        Belum ada kuis yang dibagikan ke rombel ini.
                    </p>

                <?php endif; ?>

            </div>
        </div>

        
        <h5 class="fw-bold mb-3">Daftar Murid</h5>

        <?php $__empty_1 = true; $__currentLoopData = $siswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $siswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

            <div class="d-flex align-items-center gap-3 mb-3">

                <span class="rounded-circle border text-center small bg-white"
                    style="width: 28px; height: 28px; line-height: 26px;">
                    <?php echo e($loop->iteration); ?>

                </span>

                <div class="flex-grow-1 bg-white py-1 px-3 small"
                    style="border: 2px solid #e0e0e0; border-radius: 30px; max-width: 340px;">
                    <?php echo e($siswa->nama_siswa); ?>

                </div>

                
                <form action="<?php echo e(route('guru.rekap-nilai.notif', [$rombel->id, $siswa->id])); ?>"
                    method="POST" class="m-0">

                    <?php echo csrf_field(); ?>

                    <button type="submit"
                        class="btn btn-sm rounded-pill text-white px-3"
                        style="background-color: #10B981;">
                        Notif
                    </button>

                </form>

            </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

            <p class="text-muted py-4">
                Belum ada murid di rombel ini. Tambahkan lewat
                <a href="<?php echo e(route('guru.import-murid')); ?>">Import Data Murid</a>.
            </p>

        <?php endif; ?>

        <a href="<?php echo e(route('guru.rekap-nilai')); ?>"
            class="btn btn-sm btn-outline-secondary rounded-pill mt-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>

    </div>

    <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</section>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<?php if($rataRataKuis->isNotEmpty()): ?>

<script>
    const dataKuis = <?php echo json_encode($rataRataKuis, 15, 512) ?>;

    const labelsKuis = dataKuis.map(item => item.judul);
    const nilaiKuis = dataKuis.map(item => item.rata_rata);

    const canvas = document.getElementById('grafikNilaiKuis');

    new Chart(canvas, {
        type: 'bar',

        data: {
            labels: labelsKuis,

            datasets: [{
                label: 'Rata-rata Nilai',
                data: nilaiKuis,
                backgroundColor: '#1D4ED8',
                borderRadius: 8,
                maxBarThickness: 55
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    title: {
                        display: true,
                        text: 'Nilai'
                    }
                },

                x: {
                    title: {
                        display: true,
                        text: 'Nama Kuis'
                    }
                }
            },

            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
</script>

<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\LearnDeskAri\resources\views/guru/detail-rekap-nilai.blade.php ENDPATH**/ ?>