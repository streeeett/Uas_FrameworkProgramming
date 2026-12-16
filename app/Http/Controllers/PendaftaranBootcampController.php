<?php

namespace App\Http\Controllers;

use App\Models\PendaftaranBootcamp;
use App\Models\Gelombang;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PendaftaranBootcampController extends Controller
{
    public function index(): View
    {
        $pendaftaran = PendaftaranBootcamp::with('gelombang')
            ->latest()
            ->paginate(15);

        return view('pendaftaran.index', compact('pendaftaran'));
    }

    public function create(): View
    {
        $gelombangs = Gelombang::query()
            ->whereDate('tanggal_tutup', '>=', now())
            ->orderBy('tanggal_tutup')
            ->get();

        return view('registrasi.index', compact('gelombangs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'digits:16', 'unique:pendaftaran_bootcamp,nik'],
            'tanggal_lahir' => ['required', 'date'],
            'no_hp' => ['required', 'string', 'max:20'],
            'kota' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'jalur' => ['required', 'string', 'max:20'],
            'kampus' => ['nullable', 'string', 'max:255'],
            'nim' => ['nullable', 'string', 'max:20'],
            'perusahaan' => ['nullable', 'string', 'max:255'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'pendidikan_terakhir' => ['required', 'string', 'max:255'],
            'asal_institusi' => ['required', 'string', 'max:255'],
            'program_bootcamp' => ['required', 'string', 'max:255'],
            'gelombang_id' => ['required', 'exists:gelombang,id'],
            'pengalaman' => ['nullable', 'string'],
            'ukuran_kaos' => ['required', 'string', 'max:20'],
            'sumber_informasi' => ['required', 'string', 'max:255'],
            'catatan' => ['nullable', 'string'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'berkas' => ['required', 'file', 'mimes:pdf', 'max:5120'],
            'setuju_syarat' => ['accepted'],
        ]);

        $pendaftaran = DB::transaction(function () use ($request, $validated) {
            $validated['user_id'] = $request->user()?->id;
            $validated['status'] = PendaftaranBootcamp::STATUS_MENUNGGU;
            $validated['setuju_syarat'] = true;
            $validated['foto'] = $request->file('foto')->store('pendaftaran/foto', 'public');
            $validated['berkas'] = $request->file('berkas')->store('pendaftaran/berkas', 'public');
            $validated['nomor_pendaftaran'] = $this->generateNomorPendaftaran();

            return PendaftaranBootcamp::create($validated);
        });

        return redirect()
            ->route('registrasi.success', $pendaftaran)
            ->with('success', 'Pendaftaran berhasil dikirim.');
    }

    public function success(PendaftaranBootcamp $pendaftaran): View
    {
        return view('registrasi.success', compact('pendaftaran'));
    }

    public function cekStatusForm(): View
    {
        return view('cek-status.index');
    }

    public function cekStatus(Request $request): View
    {
        $validated = $request->validate([
            'nomor_pendaftaran' => ['required', 'string'],
            'nik' => ['required', 'digits:16'],
        ]);

        $pendaftaran = PendaftaranBootcamp::where('nomor_pendaftaran', $validated['nomor_pendaftaran'])
            ->where('nik', $validated['nik'])
            ->first();

        return view('cek-status.index', compact('pendaftaran'));
    }

    public function cetakPdf(PendaftaranBootcamp $pendaftaran)
    {
        $pdf = Pdf::loadView('registrasi.bukti-pdf', compact('pendaftaran'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('bukti-pendaftaran-' . $pendaftaran->nomor_pendaftaran . '.pdf');
    }

    private function generateNomorPendaftaran(): string
    {
        do {
            $nomor = 'BC-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        } while (PendaftaranBootcamp::where('nomor_pendaftaran', $nomor)->exists());

        return $nomor;
    }
}
