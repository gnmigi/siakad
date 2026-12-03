<?php

namespace App\Http\Controllers\Private\Mahasantri;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Akademik\PengajuanCuti;
use App\Models\Akademik\TahunAkademik;
use App\Models\Pengaturan\WebSetting;
use App\Models\Mahasantri;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use RealRashid\SweetAlert\Facades\Alert;

class CutiMahasiswaController extends Controller
{
    private function getAuthenticatedMahasiswa()
    {
        return Auth::guard('mahasiswa')->user();
    }

    /**
     * Halaman Utama Pengajuan Cuti Mahasiswa
     */
    public function index(Request $request)
    {
        $mahasiswa = $this->getAuthenticatedMahasiswa();
        if (!$mahasiswa) {
            return redirect()->route('signin-render');
        }

        $webs = WebSetting::getSettings();
        $tahunAkademik = TahunAkademik::where('status', 'Aktif')->first() ?? TahunAkademik::latest('id')->first();

        // Riwayat Pengajuan Cuti Mahasiswa
        $history = PengajuanCuti::where('mahasiswa_id', $mahasiswa->id)
            ->with(['tahunAkademik', 'approver'])
            ->latest('id')
            ->get();

        // Cek pengajuan yang sedang pending
        $pendingCuti = $history->firstWhere('status', 'pending');

        // Cek apakah mahasiswa sedang berstatus cuti di semester berjalan
        $activeCuti = $history->first(function ($item) use ($tahunAkademik) {
            return $item->status === 'disetujui' && $item->tahun_akademik_id == ($tahunAkademik->id ?? null);
        });

        // Hitung total semester cuti yang pernah disetujui (maksimal cuti umumnya 2 semester)
        $totalCutiDisetujui = $history->where('status', 'disetujui')->count();

        $data = [
            'webs' => $webs,
            'menus' => 'Akademik',
            'pages' => 'Pengajuan Cuti',
            'mahasiswa' => $mahasiswa,
            'tahunAkademik' => $tahunAkademik,
            'history' => $history,
            'pendingCuti' => $pendingCuti,
            'activeCuti' => $activeCuti,
            'totalCutiDisetujui' => $totalCutiDisetujui,
        ];

        return view('central.backpage.mahasiswa-cuti-index', $data);
    }

    /**
     * Simpan Pengajuan Cuti Baru
     */
    public function store(Request $request)
    {
        $mahasiswa = $this->getAuthenticatedMahasiswa();
        if (!$mahasiswa) {
            return redirect()->route('signin-render');
        }

        // Validasi Mahasiswa Aktif
        if ($mahasiswa->isTerminal()) {
            Alert::warning('Akses Ditolak', 'Akun Anda sedang dibekukan karena kewajiban administrasi.');
            return redirect()->back();
        }

        // Aturan: Mahasiswa semester 1 belum boleh cuti
        if (($mahasiswa->semester ?? 1) <= 1 && $request->semester <= 1) {
            Alert::error('Belum Memenuhi Syarat', 'Pengajuan cuti akademik hanya dapat dilakukan oleh mahasiswa yang telah menempuh minimal 1 semester perkuliahan.');
            return redirect()->back();
        }

        // Cek apakah ada permohonan yang masih pending
        $hasPending = PengajuanCuti::where('mahasiswa_id', $mahasiswa->id)
            ->where('status', 'pending')
            ->exists();

        if ($hasPending) {
            Alert::warning('Permohonan Tertunda', 'Anda masih memiliki permohonan cuti yang sedang menunggu verifikasi dari Bagian Akademik.');
            return redirect()->back();
        }

        // Validasi Form
        $request->validate([
            'semester' => 'required|integer|min:2|max:14',
            'kategori_alasan' => 'required|string|max:100',
            'alasan' => 'required|string|min:10|max:1000',
            'file_pendukung' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'semester.required' => 'Semester cuti wajib dipilih.',
            'kategori_alasan.required' => 'Kategori alasan wajib dipilih.',
            'alasan.required' => 'Penjelasan alasan permohonan cuti wajib diisi.',
            'alasan.min' => 'Penjelasan alasan minimal 10 karakter.',
            'file_pendukung.max' => 'Ukuran berkas pendukung maksimal 2 MB.',
            'file_pendukung.mimes' => 'Format berkas harus PDF, JPG, atau PNG.',
        ]);

        $tahunAkademik = TahunAkademik::where('status', 'Aktif')->first() ?? TahunAkademik::latest('id')->first();

        // Upload berkas jika dilampirkan
        $filePath = null;
        if ($request->hasFile('file_pendukung')) {
            $file = $request->file('file_pendukung');
            $fileName = 'cuti_' . $mahasiswa->numb_nim . '_' . time() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('berkas-cuti', $fileName, 'public');
        }

        PengajuanCuti::create([
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik_id' => $tahunAkademik->id ?? null,
            'semester' => $request->semester,
            'kategori_alasan' => $request->kategori_alasan,
            'alasan' => $request->alasan,
            'file_pendukung' => $filePath,
            'status' => 'pending',
        ]);

        Alert::success('Berhasil Diajukan', 'Permohonan cuti akademik Anda telah dikirim dan sedang menunggu peninjauan BAAK/Kaprodi.');
        return redirect()->route('mahasiswa.cuti.index');
    }

    /**
     * Batalkan Pengajuan Cuti (Hanya jika masih pending)
     */
    public function batalkan($id)
    {
        $mahasiswa = $this->getAuthenticatedMahasiswa();
        $cuti = PengajuanCuti::where('id', $id)
            ->where('mahasiswa_id', $mahasiswa->id)
            ->firstOrFail();

        if ($cuti->status !== 'pending') {
            Alert::warning('Tidak Dapat Dibatalkan', 'Permohonan ini telah diproses oleh pihak kampus dan tidak dapat dibatalkan mandiri.');
            return redirect()->back();
        }

        $cuti->update(['status' => 'dibatalkan']);

        Alert::info('Dibatalkan', 'Permohonan cuti akademik Anda berhasil dibatalkan.');
        return redirect()->route('mahasiswa.cuti.index');
    }

    /**
     * Unduh Surat Izin Cuti Resmi (PDF)
     */
    public function downloadSurat($id)
    {
        $mahasiswa = $this->getAuthenticatedMahasiswa();
        $cuti = PengajuanCuti::where('id', $id)
            ->where('mahasiswa_id', $mahasiswa->id)
            ->where('status', 'disetujui')
            ->with(['tahunAkademik', 'approver', 'mahasiswa.programStudi'])
            ->firstOrFail();

        $webs = WebSetting::getSettings();
        $tahunAkademik = $cuti->tahunAkademik;

        // QR Code Data URI
        $qrCodeBase64 = QrCodeService::generateBase64($cuti->verification_url, 4);

        // Logo / Kop Surat Base64
        $kopSuratBase64 = null;
        if ($webs && $webs->kop_surat) {
            $path = Storage::disk('public')->path('images/kop-surat/' . $webs->kop_surat);
            if (file_exists($path)) {
                $mime = mime_content_type($path);
                $kopSuratBase64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
            }
        }

        $logoBase64 = null;
        if (!$kopSuratBase64 && $webs && $webs->school_logo_vert) {
            $rel = ltrim(str_replace(Storage::url(''), '', $webs->school_logo_vert), '/');
            $abs = Storage::disk('public')->path($rel);
            if (file_exists($abs)) {
                $mime = mime_content_type($abs);
                $logoBase64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($abs));
            }
        }

        $pdf = Pdf::loadView('mahasantri.surat.surat-izin-cuti-pdf', [
            'cuti' => $cuti,
            'mahasiswa' => $mahasiswa,
            'webs' => $webs,
            'tahunAkademik' => $tahunAkademik,
            'qrCodeBase64' => $qrCodeBase64,
            'kopSuratBase64' => $kopSuratBase64,
            'logoBase64' => $logoBase64,
        ])->setPaper('a4', 'portrait');

        $fileName = 'Surat_Izin_Cuti_' . ($mahasiswa->numb_nim ?? 'MHS') . '_Sem' . $cuti->semester . '.pdf';
        return $pdf->stream($fileName);
    }
}
