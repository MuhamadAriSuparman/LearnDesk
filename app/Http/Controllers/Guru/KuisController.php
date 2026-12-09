<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Kuis;
use App\Models\KuisShare;
use App\Models\Rombel;
use App\Models\Soal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Smalot\PdfParser\Parser as PdfParser;
use PhpOffice\PhpWord\IOFactory;

class KuisController extends Controller
{
    // Mengambil ID guru yang sedang login
    private function guruId(Request $request)
    {
        return $request->user()->getAuthIdentifier();
    }

    // Menampilkan daftar rombel milik guru
    public function index(Request $request)
    {
        $userId = $this->guruId($request);

        $rombels = Rombel::where('user_id', $userId)
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->where('nama_rombel', 'like', '%' . $request->q . '%');
            })
            ->orderBy('nama_rombel')
            ->get();

        return view('guru.kuis.index', compact('rombels'));
    }

    //Mengupload kuis
    public function upload(Request $request, $rombelId)
    {
        $userId = $this->guruId($request);

        $rombel = Rombel::where('user_id', $userId)
            ->findOrFail($rombelId);

        // Mengubah status link yang sudah melewati 24 jam
        KuisShare::where('rombel_id', $rombel->id)
            ->where('aktif', true)
            ->where(function ($query) {
                $query->whereNull('dibagikan_at')
                    ->orWhere(
                        'dibagikan_at',
                        '<=',
                        now('Asia/Jakarta')->subHours(24)
                    );
            })
            ->whereHas('kuis', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->update(['aktif' => false]);

        // Mengambil semua kuis milik guru
        $semuaKuis = Kuis::withCount('soals')
            ->where('user_id', $userId)
            ->orderByDesc('id')
            ->get();

        // Mengambil kuis untuk rombel ini
        $kuisRombel = $semuaKuis->where('rombel_id', $rombel->id);

        // Mengambil kuis biasa untuk pilihan kuis asal remedial
        $kuisAsal = Kuis::where('user_id', $userId)
            ->where('rombel_id', $rombel->id)
            ->where('jenis', 'biasa')
            ->orderByDesc('id')
            ->get();

        // Mengambil semua rombel milik guru
        $rombels = Rombel::where('user_id', $userId)
            ->orderBy('nama_rombel')
            ->get();

        // Mengambil riwayat Share
        $shares = KuisShare::with(['kuis', 'rombel'])
            ->where('rombel_id', $rombel->id)
            ->whereHas('kuis', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->orderByDesc('id')
            ->get();

        return view('guru.kuis.upload', compact(
            'rombel',
            'kuisRombel',
            'kuisAsal',
            'semuaKuis',
            'rombels',
            'shares'
        ));
    }


    // Mengunggah dokumen PDF atau DOCX dan membuat soal
    
public function store(Request $request)
{
    $userId = $this->guruId($request);

    $request->validate([
        'rombel_id' => 'required|exists:rombels,id,user_id,' . $userId,
        'judul' => 'required|string|max:255',
        'durasi' => 'nullable|integer|min:1',
        'catatan' => 'nullable|string|max:500',
        'batas_pelanggaran' => 'required|integer|min:1|max:20',
        'file' => 'required|file|mimes:pdf,docx|max:20480',
    ], [
        'file.required' => 'Dokumen soal wajib diunggah.',
        'file.mimes' => 'File harus berformat PDF atau DOCX.',
        'file.max' => 'Ukuran file maksimal 20 MB.',
        'batas_pelanggaran.required' => 'Batas pelanggaran wajib diisi.',
        'batas_pelanggaran.min' => 'Batas pelanggaran minimal 1 kali.',
        'batas_pelanggaran.max' => 'Batas pelanggaran maksimal 20 kali.',
    ]);

    try {
        // Membaca isi dokumen
        $teks = $this->bacaDokumen($request->file('file'));

        // Mengubah isi dokumen menjadi daftar soal
        [$soals, $galat] = $this->bacaSoal($teks);

    } catch (\Throwable $e) {
        report($e);

        return back()->withInput()->with(
            'error',
            'Dokumen tidak dapat dibaca. Pastikan file PDF atau DOCX valid dan berisi teks.'
        );
    }

    // Memeriksa kesalahan pada soal
    if (count($galat) > 0) {
        return back()->withInput()->with('galat_soal', $galat);
    }

    if (count($soals) == 0) {
        return back()->withInput()->with(
            'error',
            'Tidak ditemukan soal dalam dokumen. Periksa format dokumen.'
        );
    }

    // Menyimpan kuis dan soal dalam satu transaksi
    DB::transaction(function () use ($request, $soals, $userId) {

        $kuis = Kuis::create([
            'user_id' => $userId,
            'rombel_id' => $request->rombel_id,
            'judul' => $request->judul,
            'durasi' => $request->durasi,
            'catatan' => $request->catatan,
            'batas_pelanggaran' => $request->batas_pelanggaran,
        ]);

        // Menyimpan setiap soal beserta kunci jawabannya
        foreach ($soals as $soal) {
            $soal['kuis_id'] = $kuis->id;

            Soal::create($soal);
        }
    });

    return redirect()->route('guru.kuis.upload', $request->rombel_id)
        ->with('success', 'Kuis berhasil dibuat dengan ' . count($soals) . ' soal.');
}


    // Membaca dokumen PDF atau DOCX
    private function bacaDokumen($file)
    {
        $ekstensi = strtolower($file->getClientOriginalExtension());

        if ($ekstensi == 'pdf') {
            $parser = new PdfParser();
            $pdf = $parser->parseFile($file->getRealPath());

            return $pdf->getText();
        }

        if ($ekstensi == 'docx') {
            $document = IOFactory::load($file->getRealPath());

            $teks = '';

            foreach ($document->getSections() as $section) {
                foreach ($section->getElements() as $element) {
                    $teks .= $this->ambilTeksWord($element) . "\n";
                }
            }

            return $teks;
        }

        throw new \Exception('Format dokumen tidak didukung.');
    }

    // Mengambil teks dari elemen Word, termasuk paragraf dan tabel
    private function ambilTeksWord($element)
    {
        $teks = '';

        if (method_exists($element, 'getRows')) {
            foreach ($element->getRows() as $row) {
                foreach ($row->getCells() as $cell) {
                    $teks .= $this->ambilTeksWord($cell) . ' ';
                }

                $teks .= "\n";
            }

            return $teks;
        }

        if (method_exists($element, 'getCells')) {
            foreach ($element->getCells() as $cell) {
                $teks .= $this->ambilTeksWord($cell) . ' ';
            }

            return $teks;
        }

        if (method_exists($element, 'getElements')) {
            $children = $element->getElements();

            if (count($children) > 0) {
                foreach ($children as $child) {
                    $teks .= $this->ambilTeksWord($child);
                }

                return $teks . "\n";
            }
        }

        if (method_exists($element, 'getText')) {
            $hasil = $element->getText();

            if (is_string($hasil)) {
                return $hasil;
            }
        }

        return $teks;
    }

    // Memisahkan pilihan yang tertulis dalam satu baris
    private function pecahBaris($teks)
    {
        $baris = preg_split('/\R/u', $teks);

        $hasil = [];

        foreach ($baris as $line) {
            $line = trim($line);

            if ($line == '') {
                continue;
            }

            $line = preg_replace(
                '/\s+([A-D])\s*[\.\):]\s*/u',
                "\n$1. ",
                $line
            );

            $line = preg_replace(
                '/\s+(Kunci\s*:)/iu',
                "\n$1",
                $line
            );

            $bagian = preg_split('/\R/u', $line);

            foreach ($bagian as $item) {
                $item = trim($item);

                if ($item != '') {
                    $hasil[] = $item;
                }
            }
        }

        return $hasil;
    }

    // Mengubah teks dokumen menjadi daftar soal
    private function bacaSoal($teks)
    {
        $baris = $this->pecahBaris($teks);

        $daftarBlok = [];
        $blok = [];
        $tipeBagian = '';

        foreach ($baris as $line) {

            if (preg_match(
                '/^(?:[A-C]\s*[\.\)]\s*)?(PILIHAN\s+GANDA|BENAR\s*[- ]?\s*SALAH|ISIAN(?:\s+SINGKAT)?)\s*$/iu',
                $line,
                $match
            )) {
                if (count($blok) > 0) {
                    $daftarBlok[] = [
                        'baris' => $blok,
                        'tipe' => $tipeBagian,
                    ];

                    $blok = [];
                }

                $judulBagian = strtolower(trim($match[1]));

                if (str_contains($judulBagian, 'pilihan')) {
                    $tipeBagian = 'pg';
                } elseif (str_contains($judulBagian, 'benar')) {
                    $tipeBagian = 'benar_salah';
                } else {
                    $tipeBagian = 'isian';
                }

                continue;
            }

            if (preg_match('/^\d+\s*[\.\)]\s*/u', $line)) {

                if (count($blok) > 0) {
                    $daftarBlok[] = [
                        'baris' => $blok,
                        'tipe' => $tipeBagian,
                    ];
                }

                $blok = [$line];

            } elseif (count($blok) > 0) {
                $blok[] = $line;
            }
        }

        if (count($blok) > 0) {
            $daftarBlok[] = [
                'baris' => $blok,
                'tipe' => $tipeBagian,
            ];
        }

        $soals = [];
        $galat = [];

        foreach ($daftarBlok as $i => $dataBlok) {
            $nomor = $i + 1;
            $isiBlok = $dataBlok['baris'];
            $tipe = $dataBlok['tipe'];

            $bacaan = null;
            $pertanyaan = [];

            $opsi = [
                'a' => null,
                'b' => null,
                'c' => null,
                'd' => null,
            ];

            $kunci = '';

            foreach ($isiBlok as $index => $line) {

                if ($index == 0) {
                    $line = preg_replace(
                        '/^\d+\s*[\.\)]\s*/u',
                        '',
                        $line
                    );
                }

                if (preg_match('/^tipe\s*:\s*(.+)$/iu', $line, $match)) {
                    $tipe = strtolower(trim($match[1]));
                    continue;
                }

                if (preg_match('/^bacaan\s*:\s*(.+)$/iu', $line, $match)) {
                    $bacaan = trim($match[1]);
                    continue;
                }

                if (preg_match(
                    '/^([a-d])\s*[\.\):]\s*(.+)$/iu',
                    $line,
                    $match
                )) {
                    $huruf = strtolower($match[1]);
                    $opsi[$huruf] = trim($match[2]);
                    continue;
                }

                if (preg_match('/^kunci\s*:\s*(.+)$/iu', $line, $match)) {
                    $kunci = trim($match[1]);
                    continue;
                }

                if (preg_match('/^pertanyaan\s*:\s*(.+)$/iu', $line, $match)) {
                    $pertanyaan[] = trim($match[1]);
                    continue;
                }

                $pertanyaan[] = $line;
            }

            $pertanyaan = trim(implode(' ', $pertanyaan));

            if ($tipe == '') {
                $tipe = (
                    $opsi['a'] !== null && $opsi['b'] !== null
                ) ? 'pg' : 'isian';
            }

            $tipe = strtolower(trim($tipe));

            if (in_array($tipe, ['pilihan ganda', 'pilihan_ganda'])) {
                $tipe = 'pg';
            }

            if (in_array($tipe, ['benar salah', 'benar-salah'])) {
                $tipe = 'benar_salah';
            }

            if (in_array($tipe, ['isian singkat', 'isian_singkat'])) {
                $tipe = 'isian';
            }

            if (!in_array($tipe, ['pg', 'isian', 'benar_salah'])) {
                $galat[] = "Soal {$nomor}: tipe soal tidak dikenali.";
                continue;
            }

            if ($pertanyaan == '') {
                $galat[] = "Soal {$nomor}: pertanyaan belum diisi.";
                continue;
            }

            if ($kunci == '') {
                $galat[] = "Soal {$nomor}: kunci jawaban belum diisi.";
                continue;
            }

            if ($tipe == 'pg') {
                $kunci = strtolower(trim($kunci));

                if (!in_array($kunci, ['a', 'b', 'c', 'd'])) {
                    $galat[] = "Soal {$nomor}: kunci PG harus A, B, C, atau D.";
                    continue;
                }

                if (empty($opsi['a']) || empty($opsi['b'])) {
                    $galat[] = "Soal {$nomor}: pilihan A dan B wajib diisi.";
                    continue;
                }
            }

            if ($tipe == 'benar_salah') {
                $kunci = strtolower(trim($kunci));

                if (!in_array($kunci, ['benar', 'salah'])) {
                    $galat[] = "Soal {$nomor}: kunci harus Benar atau Salah.";
                    continue;
                }
            }

            $soals[] = [
                'tipe' => $tipe,
                'bacaan' => $bacaan,
                'pertanyaan' => $pertanyaan,
                'opsi_a' => $opsi['a'],
                'opsi_b' => $opsi['b'],
                'opsi_c' => $opsi['c'],
                'opsi_d' => $opsi['d'],
                'kunci' => $kunci,
            ];
        }

        return [$soals, $galat];
    }

    // Menghapus kuis milik guru
    public function destroy(Request $request, $id)
    {
        $kuis = Kuis::where('user_id', $this->guruId($request))
            ->findOrFail($id);

        $rombelId = $kuis->rombel_id;

        $kuis->delete();

        return redirect()->route('guru.kuis.upload', $rombelId)
            ->with('success', 'Kuis berhasil dihapus.');
    }

    // Membagikan kuis ke rombel
    public function share(Request $request)
    {
        $userId = $this->guruId($request);

        $request->validate([
            'kuis_id' => 'required|exists:kuis,id,user_id,' . $userId,
            'rombel_id' => 'required|exists:rombels,id,user_id,' . $userId,
        ], [
            'kuis_id.required' => 'Pilih kuis yang ingin dibagikan.',
            'rombel_id.required' => 'Pilih rombel tujuan.',
        ]);

        // Mengambil waktu saat link dibagikan
        $waktuSekarang = now('Asia/Jakarta');

        // Membuat link Share baru
        $share = KuisShare::create([
            'kuis_id' => $request->kuis_id,
            'rombel_id' => $request->rombel_id,
            'token' => Str::random(40),
            'aktif' => true,
            'dibagikan_at' => $waktuSekarang,
        ]);

        return back()
            ->with('success', 'Kuis berhasil dibagikan.')
            ->with(
                'link_baru',
                route('murid.kuis.pengerjaan', $share->token)
            );
    }

   
    // Method lama untuk menjaga route template tidak error
    public function template()
    {
        return back()->with(
            'error',
            'Template Excel tidak digunakan lagi. Silakan unggah dokumen PDF atau DOCX.'
        );
    }
}
