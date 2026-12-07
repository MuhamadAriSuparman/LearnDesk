<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\Rombel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    // Mengambil ID guru yang sedang login
    private function guruId()
    {
        return Auth::user()->getAuthIdentifier();
    }

    // Mengambil materi milik guru yang sedang login
    private function materiGuru($id)
    {
        return Materi::where('user_id', $this->guruId())->findOrFail($id);
    }

    // Menampilkan daftar materi milik guru
    public function index(Request $request)
    {
        $userId = $this->guruId();

        // Mengambil daftar rombel milik guru
        $rombels = Rombel::where('user_id', $userId)
            ->orderBy('nama_rombel')
            ->get();

        // Mengambil materi dan nama rombel
        $materis = Materi::with('rombel')
            ->where('user_id', $userId)
            ->when($request->filled('rombel_id'), function ($q) use ($request) {
                $q->where('rombel_id', $request->rombel_id);
            })
            ->orderBy('created_at', $request->urut == 'lama' ? 'asc' : 'desc')
            ->get();

        return view('guru.materi.index', compact('materis', 'rombels'));
    }

    // Menampilkan form tambah materi
    public function create()
    {
        $rombels = Rombel::where('user_id', $this->guruId())
            ->orderBy('nama_rombel')
            ->get();

        return view('guru.materi.create', [
            'materi' => new Materi(),
            'rombels' => $rombels
        ]);
    }

    // Menyimpan materi baru beserta file
    public function store(Request $request)
    {
        $data = $this->validasi($request, true);

        // Menyimpan file materi
        $data['file'] = $request->file('file')->store('materi');

        // Menghubungkan materi dengan guru yang login
        $data['user_id'] = $this->guruId();

        Materi::create($data);

        return redirect()->route('guru.materi')
            ->with('success', 'Materi berhasil ditambahkan.');
    }

    // Menampilkan form edit materi
    public function edit($id)
    {
        $materi = $this->materiGuru($id);

        $rombels = Rombel::where('user_id', $this->guruId())
            ->orderBy('nama_rombel')
            ->get();

        return view('guru.materi.create', compact('materi', 'rombels'));
    }

    // Memperbarui materi
    public function update(Request $request, $id)
    {
        $materi = $this->materiGuru($id);

        $data = $this->validasi($request, false);

        // Mengganti file jika guru mengunggah file baru
        if ($request->hasFile('file')) {

            // Menghapus file lama
            if ($materi->file) {
                Storage::delete($materi->file);
            }

            // Menyimpan file baru
            $data['file'] = $request->file('file')->store('materi');
        }

        $materi->update($data);

        return redirect()->route('guru.materi')
            ->with('success', 'Materi berhasil diperbarui.');
    }

    // Menghapus materi beserta file
    public function destroy($id)
    {
        $materi = $this->materiGuru($id);

        // Menghapus file dari penyimpanan
        if ($materi->file) {
            Storage::delete($materi->file);
        }

        $materi->delete();

        return redirect()->route('guru.materi')
            ->with('success', 'Materi berhasil dihapus.');
    }

    // Memvalidasi data materi dan file
    private function validasi(Request $request, $fileWajib)
    {
        $userId = $this->guruId();

        return $request->validate([
            'judul' => 'required|string|max:255',
            'semester' => 'required|string|max:50',

            // Rombel harus milik guru yang sedang login
            'rombel_id' => 'required|exists:rombels,id,user_id,' . $userId,

            'deskripsi' => 'nullable|string',

            // Materi menerima PDF, Word, dan PowerPoint
            'file' => ($fileWajib ? 'required' : 'nullable')
                . '|file|mimes:pdf,doc,docx,ppt,pptx|max:20480',

        ], [
            'rombel_id.exists' => 'Rombel tidak valid.',
            'file.mimes' => 'File harus berformat PDF, DOC, DOCX, PPT, atau PPTX.',
            'file.max' => 'Ukuran file maksimal 20 MB.',
        ]);
    }
}
