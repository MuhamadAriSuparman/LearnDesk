@extends('layouts.app')

@section('content')

{{--
    Halaman pengerjaan kuis murid. Satu halaman berisi 3 tampilan:
    1. #areaInfo    : informasi kuis + tombol Mulai Kuis
    2. #areaKuis    : soal-soal (dikerjakan dalam fullscreen)
    3. #areaTerima  : ucapan terima kasih setelah kuis dikumpulkan
    Fullscreen hanya bisa diminta lewat klik, jadi permintaannya dipasang di tombol Mulai Kuis
    dan semua tampilan dibuat dalam satu halaman agar fullscreen tidak terputus.
--}}
<section class="container-fluid p-0 min-vh-100 bg-white" id="halaman">

    {{-- ============ 1. INFORMASI KUIS ============ --}}
    <div id="areaInfo" class="{{ $selesai ? 'd-none' : '' }}">

        @include('partials.nav-murid', ['aktif' => 'kuis'])

        <div class="container py-5" style="max-width: 640px;">

            @include('partials.alert')

            <div class="bg-white p-4 p-md-5 text-center"
                style="border: 4px solid #d9d9d9; border-radius: 50px; box-shadow: 0 4px 10px rgba(0,0,0,0.12);">

                <h2 class="fw-bold fst-italic mb-3">{{ $kuis->judul }}</h2>

                <p class="mb-1">{{ $jumlahSoal }} Soal &middot; {{ $kuis->durasi }} menit</p>
                <p class="text-secondary mb-4">Rombel {{ $share->rombel->nama_rombel }}</p>

                <p class="small text-secondary mb-4">
                    Kuis dikerjakan dalam mode layar penuh (fullscreen). Keluar dari layar penuh
                    atau membuka tab lain akan tercatat sebagai pelanggaran.
                </p>

                {{-- Pesan jika browser tidak mendukung atau menolak fullscreen --}}
                <div id="pesanFullscreen" class="alert alert-warning small d-none"></div>
                <div id="pesanGalatMulai" class="alert alert-danger small d-none"></div>

                <button type="button" id="btnMulai" class="btn btn-lg rounded-pill text-white px-5"
                    style="background-color: #2D19F8;" {{ $jumlahSoal == 0 ? 'disabled' : '' }}>
                    Mulai Kuis
                </button>

                @if ($jumlahSoal == 0)
                    <p class="text-danger small mt-3 mb-0">Kuis ini belum punya soal.</p>
                @endif

            </div>

        </div>

    </div>

    {{-- ============ 2. AREA PENGERJAAN SOAL ============ --}}
    <div id="areaKuis" class="d-none min-vh-100 flex-column bg-white">

        {{-- Baris atas: jumlah soal, judul, sisa waktu --}}
        <div class="d-flex justify-content-between align-items-center px-3 px-md-5 py-3"
            style="border-bottom: 2px solid #e0e0e0;">
            <div class="fw-bold">{{ $jumlahSoal }} Soal</div>
            <div class="fst-italic fs-5 text-center">{{ $kuis->judul }}</div>
            <div id="sisaWaktu" class="small">--.--</div>
        </div>

        <div class="container py-4 flex-grow-1" style="max-width: 820px;">

            {{-- Kartu soal --}}
            <div class="bg-white p-4"
                style="border: 6px solid #d4d4d4; border-radius: 55px; min-height: 280px; box-shadow: 0 3px 8px rgba(0,0,0,0.1);">
                <div id="isiSoal"></div>
            </div>

            {{-- Tombol navigasi --}}
            <div class="d-flex justify-content-center gap-3 gap-md-5 mt-5 flex-wrap">
                <button type="button" id="btnSebelum" class="btn btn-lg rounded-3 text-white px-4" style="background-color: #808080;">Sebelum</button>
                <button type="button" id="btnSelesai" class="btn btn-lg rounded-3 text-white px-4" style="background-color: #10B981;">Selesai</button>
                <button type="button" id="btnSelanjutnya" class="btn btn-lg rounded-3 text-white px-4" style="background-color: #3A1FE8;">Selanjutnya</button>
            </div>

        </div>

    </div>

    {{-- ============ 3. TERIMA KASIH ============ --}}
    <div id="areaTerima" class="{{ $selesai ? '' : 'd-none' }}">
        <div class="container py-5" style="max-width: 760px;">

            <div class="bg-white p-4 p-md-5"
                style="border: 6px solid #dcdcdc; border-radius: 60px; box-shadow: 0 3px 8px rgba(0,0,0,0.12);">
                <p class="fst-italic fs-2 mb-4">Semoga hasilnya sesuai dengan yang kita inginkan ya!!!</p>
                <p class="fst-italic fs-3 text-end mb-4">Tetap semangat!</p>
                <p class="fw-bold fst-italic fs-3 text-center mb-0">Terimakasih</p>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('murid.kuis') }}" class="btn btn-outline-secondary rounded-pill px-4">Kembali ke daftar kuis</a>
            </div>

        </div>
    </div>

    {{-- ============ POP-UP (modal Bootstrap) ============ --}}

    {{-- Pop-up 1: ucapan / catatan guru --}}
    <div class="modal fade" id="modalCatatan" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3" style="border: 3px solid #d4d4d4; border-radius: 30px;">
                <div class="modal-body fs-4 pb-2">
                    {{ $kuis->catatan ?: 'Selamat mengerjakan semoga mendapatkan hasil yang kalian inginkan' }}
                </div>
                <div class="text-end px-3 pb-2">
                    <button type="button" id="btnNext" class="btn btn-lg text-white px-5" style="background-color: #17A2B8;">Next</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Pop-up 2: peringatan dilarang membuka tab / memakai AI --}}
    <div class="modal fade" id="modalPeringatan" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3" style="border: 3px solid #d4d4d4; border-radius: 30px;">
                <div class="modal-body fs-4 pb-2">
                    Dilarang membuka tab atau menggunakan AI jika melakukannya otomatis nilai akan remedial atau dibawah kkm.
                </div>
                <div class="text-end px-3 pb-2">
                    <button type="button" id="btnMengerti" class="btn btn-lg text-white px-5" style="background-color: #17A2B8;">Mengerti</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Pop-up keluar fullscreen: ada tombol untuk masuk fullscreen lagi --}}
    <div class="modal fade" id="modalFullscreen" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3" style="border: 3px solid #d4d4d4; border-radius: 30px;">
                <div class="modal-body fs-5 pb-2">
                    <strong>Peringatan!</strong> Kuis ini harus dikerjakan dalam mode layar penuh (fullscreen).
                    Keluar dari fullscreen sudah dicatat sebagai pelanggaran. Jawabanmu tetap tersimpan.
                </div>
                <div class="text-end px-3 pb-2">
                    <button type="button" id="btnFullscreenLagi" class="btn btn-lg text-white px-4" style="background-color: #17A2B8;">Masuk Fullscreen Lagi</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Pop-up konfirmasi kirim jawaban --}}
    <div class="modal fade" id="modalKonfirmasi" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3" style="border: 3px solid #d4d4d4; border-radius: 30px;">
                <div class="modal-body pb-2">
                    <h4 class="fw-bold fst-italic">Yakin ingin menyelesaikan kuis?</h4>
                    <p class="fst-italic mb-1">Jawaban tidak bisa diubah setelah dikirim.</p>
                    <p id="infoBelumJawab" class="small text-danger mb-0"></p>
                    <p id="pesanGalatKirim" class="small text-danger mb-0 d-none"></p>
                </div>
                <div class="d-flex justify-content-between px-3 pb-2">
                    <button type="button" id="btnBatal" class="btn text-white px-4" style="background-color: #94A3B8;">Batal</button>
                    <button type="button" id="btnKirim" class="btn text-white px-4" style="background-color: #10B981;">Kirim</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Pop-up kuis selesai --}}
    <div class="modal fade" id="modalSelesai" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3" style="border: 3px solid #d4d4d4; border-radius: 30px;">
                <div class="modal-body pb-2">
                    <h4 class="fw-bold fst-italic">Yeayy, selesai</h4>
                    <p class="fst-italic mb-0">Jawaban anda telah berhasil dikirim dan disimpan.</p>
                </div>
                <div class="text-end px-3 pb-2">
                    <button type="button" id="btnTutup" class="btn px-4" style="background-color: #DBEAFE;">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script>
    (function () {

        // ---------- Data dan alamat dari server ----------
        var URL_MULAI = @json(route('murid.kuis.mulai', $share->token));
        var URL_PELANGGARAN = @json(route('murid.kuis.pelanggaran', $share->token));
        var URL_SELESAI = @json(route('murid.kuis.selesai', $share->token));
        var CSRF = @json(csrf_token());

        // ---------- Keadaan kuis ----------
        var soals = [];            // daftar soal dari server (tanpa kunci jawaban)
        var jawaban = {};          // jawaban murid: { idSoal: jawaban }. Disimpan di variabel ini,
                                   // bukan di tampilan, jadi tidak hilang saat fullscreen berubah
        var nomor = 0;             // nomor soal yang sedang tampil
        var aktif = false;         // true selama kuis berlangsung
        var selesai = false;       // true setelah jawaban terkirim
        var pakaiFullscreen = false;
        var tabKeluar = false;
        var batasWaktu = 0;        // waktu habis (ms)
        var penghitung = null;
        var kunciPenyimpanan = '';

        function $(id) { return document.getElementById(id); }

        function modal(id) { return bootstrap.Modal.getOrCreateInstance($(id)); }

        // Mengirim data ke server (JSON) dan mengembalikan {ok, data}
        function kirim(url, data) {
            return fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: JSON.stringify(data || {})
            }).then(function (r) {
                return r.json().catch(function () { return {}; }).then(function (j) { return { ok: r.ok, data: j }; });
            });
        }

        // Menampilkan modal pertama setelah modal lain tertutup
        function gantiModal(dari, ke) {
            $(dari).addEventListener('hidden.bs.modal', function sekali() {
                $(dari).removeEventListener('hidden.bs.modal', sekali);
                modal(ke).show();
            });
            modal(dari).hide();
        }

        // ---------- FULLSCREEN ----------

        // Memeriksa apakah browser mendukung Fullscreen API
        function fullscreenDidukung() {
            var el = document.documentElement;
            return !!(el.requestFullscreen || el.webkitRequestFullscreen);
        }

        // Memeriksa status fullscreen saat ini
        function sedangFullscreen() {
            return !!(document.fullscreenElement || document.webkitFullscreenElement);
        }

        // Meminta browser masuk fullscreen (harus dipanggil dari klik pengguna)
        function mintaFullscreen() {
            var el = document.documentElement;
            try {
                var hasil = el.requestFullscreen ? el.requestFullscreen() : el.webkitRequestFullscreen();
                if (hasil && hasil.catch) {
                    hasil.catch(function () {
                        tampilPesan('pesanFullscreen', 'Browser menolak mode layar penuh. Kuis tetap bisa dikerjakan, tetapi disarankan memakai layar penuh.');
                    });
                }
            } catch (e) {
                tampilPesan('pesanFullscreen', 'Mode layar penuh tidak bisa dijalankan di browser ini.');
            }
        }

        function keluarFullscreen() {
            if (!sedangFullscreen()) { return; }
            if (document.exitFullscreen) { document.exitFullscreen(); }
            else if (document.webkitExitFullscreen) { document.webkitExitFullscreen(); }
        }

        function tampilPesan(id, teks) {
            $(id).textContent = teks;
            $(id).classList.remove('d-none');
        }

        // Mendeteksi perubahan status fullscreen
        function perubahanFullscreen() {
            if (sedangFullscreen()) {
                pakaiFullscreen = true;
                return;
            }

            // Murid keluar dari fullscreen saat kuis masih berlangsung:
            // catat pelanggaran lalu tampilkan peringatan (kecuali karena pindah tab, itu dicatat terpisah)
            if (aktif && !selesai && pakaiFullscreen && !document.hidden) {
                catatPelanggaran('keluar_fullscreen');
                modal('modalFullscreen').show();
            }
        }
        document.addEventListener('fullscreenchange', perubahanFullscreen);
        document.addEventListener('webkitfullscreenchange', perubahanFullscreen);

        // Tombol "Masuk Fullscreen Lagi" (klik langsung dari murid)
        $('btnFullscreenLagi').addEventListener('click', function () {
            mintaFullscreen();
            modal('modalFullscreen').hide();
        });

        // ---------- PELANGGARAN ----------

        // Mengirim catatan pelanggaran ke server (database ikut menghitung lewat trigger)
        function catatPelanggaran(jenis) {
            if (!aktif || selesai) { return; }
            kirim(URL_PELANGGARAN, { jenis: jenis }).catch(function () {});
        }

        // Mendeteksi murid berpindah tab / jendela
        document.addEventListener('visibilitychange', function () {
            if (document.hidden && aktif && !selesai) {
                tabKeluar = true;
                catatPelanggaran('pindah_tab');
            } else if (!document.hidden && tabKeluar && aktif && !selesai) {
                tabKeluar = false;
                if (!document.querySelector('.modal.show')) {
                    modal('modalPeringatan').show();
                }
            }
        });

        // ---------- PENYIMPANAN JAWABAN SEMENTARA ----------
        // Jawaban juga disimpan di localStorage agar aman jika halaman tidak sengaja dimuat ulang

        function simpanLokal() {
            try { localStorage.setItem(kunciPenyimpanan, JSON.stringify(jawaban)); } catch (e) {}
        }

        function bacaLokal() {
            try { return JSON.parse(localStorage.getItem(kunciPenyimpanan)) || {}; } catch (e) { return {}; }
        }

        function hapusLokal() {
            try { localStorage.removeItem(kunciPenyimpanan); } catch (e) {}
        }

        function simpanJawaban(idSoal, nilai) {
            jawaban[idSoal] = nilai;
            simpanLokal();
        }

        // ---------- TAMPILAN SOAL ----------

        // Membuat elemen HTML dengan teks aman (tanpa innerHTML)
        function buat(tag, kelas, teks) {
            var e = document.createElement(tag);
            if (kelas) { e.className = kelas; }
            if (teks !== undefined && teks !== null) { e.textContent = teks; }
            return e;
        }

        function tampilSoal() {
            var s = soals[nomor];
            var kotak = $('isiSoal');
            kotak.innerHTML = '';

            if (s.tipe == 'pg') {
                kotak.appendChild(buat('p', 'fs-5 mb-4', s.pertanyaan));
                kotak.appendChild(buat('hr', 'my-3'));

                ['a', 'b', 'c', 'd'].forEach(function (huruf) {
                    if (!s.opsi[huruf]) { return; }

                    var dipilih = jawaban[s.id] == huruf;
                    var baris = buat('div', 'd-flex align-items-center gap-3 py-2');
                    baris.style.cursor = 'pointer';

                    var lingkaran = buat('span', 'rounded-circle border text-center fw-semibold', huruf.toUpperCase());
                    lingkaran.style.cssText = 'width:34px;height:34px;line-height:32px;' +
                        (dipilih ? 'background:#2D19F8;color:#fff;border-color:#2D19F8!important;' : 'background:#fff;');

                    baris.appendChild(lingkaran);
                    baris.appendChild(buat('span', '', s.opsi[huruf]));
                    baris.addEventListener('click', function () {
                        simpanJawaban(s.id, huruf);
                        tampilSoal();
                    });

                    kotak.appendChild(baris);
                });

            } else if (s.tipe == 'isian') {
                kotak.appendChild(buat('p', 'fs-5 mb-4', s.pertanyaan));

                var isian = buat('textarea', 'form-control');
                isian.rows = 4;
                isian.placeholder = 'Isian singkat..................';
                isian.style.cssText = 'border:3px solid #d4d4d4;border-radius:25px;';
                isian.value = jawaban[s.id] || '';
                isian.addEventListener('input', function () { simpanJawaban(s.id, isian.value); });
                kotak.appendChild(isian);

            } else {
                // Benar / Salah: teks bacaan di atas, pernyataan di bawah garis
                if (s.bacaan) {
                    var bacaan = buat('p', 'mb-3', s.bacaan);
                    bacaan.style.whiteSpace = 'pre-line';
                    kotak.appendChild(bacaan);
                }
                kotak.appendChild(buat('hr', 'my-3'));

                var pernyataan = buat('div', 'd-flex align-items-center gap-2 mb-3');
                pernyataan.appendChild(buat('i', 'fa-regular fa-star fs-4'));
                pernyataan.appendChild(buat('strong', '', s.pertanyaan));
                kotak.appendChild(pernyataan);

                var pilihan = buat('div', 'd-flex gap-5 ms-4');
                ['benar', 'salah'].forEach(function (nilai) {
                    var label = buat('label', 'd-flex align-items-center gap-2');
                    var cek = buat('input', 'form-check-input mt-0');
                    cek.type = 'checkbox';
                    cek.checked = jawaban[s.id] == nilai;
                    cek.addEventListener('change', function () {
                        // Hanya satu pilihan yang boleh aktif
                        simpanJawaban(s.id, cek.checked ? nilai : '');
                        tampilSoal();
                    });
                    label.appendChild(cek);
                    label.appendChild(buat('span', '', nilai == 'benar' ? 'Benar' : 'Salah'));
                    pilihan.appendChild(label);
                });
                kotak.appendChild(pilihan);
            }

            // Tombol Sebelum/Selanjutnya dimatikan di ujung daftar soal
            $('btnSebelum').disabled = nomor == 0;
            $('btnSelanjutnya').disabled = nomor == soals.length - 1;
        }

        $('btnSebelum').addEventListener('click', function () { if (nomor > 0) { nomor--; tampilSoal(); } });
        $('btnSelanjutnya').addEventListener('click', function () { if (nomor < soals.length - 1) { nomor++; tampilSoal(); } });

        // ---------- WAKTU ----------

        function perbaruiWaktu() {
            var sisa = Math.max(0, Math.round((batasWaktu - Date.now()) / 1000));
            var menit = Math.floor(sisa / 60);
            var detik = sisa % 60;
            $('sisaWaktu').textContent = ('0' + menit).slice(-2) + '.' + ('0' + detik).slice(-2);

            // Waktu habis: jawaban dikirim otomatis
            if (sisa <= 0 && aktif && !selesai) {
                clearInterval(penghitung);
                kirimJawaban();
            }
        }

        // ---------- MEMULAI KUIS ----------

        $('btnMulai').addEventListener('click', function () {
            var tombol = $('btnMulai');
            tombol.disabled = true;
            $('pesanGalatMulai').classList.add('d-none');

            // 1. Meminta fullscreen langsung dari klik murid
            if (fullscreenDidukung()) {
                mintaFullscreen();
            } else {
                tampilPesan('pesanFullscreen', 'Browser kamu tidak mendukung mode layar penuh. Kuis tetap bisa dikerjakan, tetapi disarankan memakai browser lain.');
            }

            // 2. Meminta daftar soal ke server
            kirim(URL_MULAI, {}).then(function (hasil) {
                if (!hasil.ok) {
                    keluarFullscreen();
                    tampilPesan('pesanGalatMulai', hasil.data.pesan || 'Kuis tidak bisa dimulai.');
                    tombol.disabled = false;
                    return;
                }

                soals = hasil.data.soals;
                kunciPenyimpanan = 'jawaban_kuis_' + hasil.data.pengerjaan_id;
                jawaban = bacaLokal();
                nomor = 0;
                aktif = true;
                batasWaktu = Date.now() + hasil.data.sisa_detik * 1000;

                $('areaInfo').classList.add('d-none');
                $('areaKuis').classList.remove('d-none');
                $('areaKuis').classList.add('d-flex');

                tampilSoal();
                perbaruiWaktu();
                penghitung = setInterval(perbaruiWaktu, 1000);

                modal('modalCatatan').show();

            }).catch(function () {
                keluarFullscreen();
                tampilPesan('pesanGalatMulai', 'Koneksi bermasalah. Coba lagi.');
                tombol.disabled = false;
            });
        });

        // Pop-up berurutan: catatan -> peringatan -> mulai mengerjakan
        $('btnNext').addEventListener('click', function () { gantiModal('modalCatatan', 'modalPeringatan'); });
        $('btnMengerti').addEventListener('click', function () { modal('modalPeringatan').hide(); });

        // ---------- MENGUMPULKAN KUIS ----------

        // Tombol Selesai: tampilkan konfirmasi dulu
        $('btnSelesai').addEventListener('click', function () {
            var belum = soals.filter(function (s) { return !jawaban[s.id]; }).length;
            $('infoBelumJawab').textContent = belum > 0 ? 'Masih ada ' + belum + ' soal yang belum dijawab.' : '';
            $('pesanGalatKirim').classList.add('d-none');
            modal('modalKonfirmasi').show();
        });

        $('btnBatal').addEventListener('click', function () { modal('modalKonfirmasi').hide(); });
        $('btnKirim').addEventListener('click', function () { kirimJawaban(); });

        // Mengirim semua jawaban ke server untuk dinilai dan disimpan
        function kirimJawaban() {
            var tombol = $('btnKirim');
            tombol.disabled = true;

            kirim(URL_SELESAI, { jawaban: jawaban }).then(function (hasil) {
                tombol.disabled = false;

                if (!hasil.ok) {
                    tampilPesan('pesanGalatKirim', hasil.data.pesan || 'Jawaban gagal dikirim. Coba lagi.');
                    // Jika waktu habis dan gagal, tetap tampilkan pesan lewat konfirmasi
                    if (!document.querySelector('#modalKonfirmasi.show')) { modal('modalKonfirmasi').show(); }
                    return;
                }

                selesai = true;
                aktif = false;
                clearInterval(penghitung);
                hapusLokal();

                if (document.querySelector('#modalKonfirmasi.show')) {
                    gantiModal('modalKonfirmasi', 'modalSelesai');
                } else {
                    modal('modalSelesai').show();
                }

            }).catch(function () {
                tombol.disabled = false;
                tampilPesan('pesanGalatKirim', 'Koneksi bermasalah. Jawabanmu masih tersimpan di halaman, coba kirim lagi.');
                if (!document.querySelector('#modalKonfirmasi.show')) { modal('modalKonfirmasi').show(); }
            });
        }

        // Tutup pop-up selesai: keluar fullscreen dan tampilkan ucapan terima kasih
        $('btnTutup').addEventListener('click', function () {
            modal('modalSelesai').hide();
            keluarFullscreen();
            $('areaKuis').classList.add('d-none');
            $('areaKuis').classList.remove('d-flex');
            $('areaTerima').classList.remove('d-none');
        });

    })();
    </script>

</section>

@endsection
