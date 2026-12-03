<?php

namespace App\Http\Controllers\Master\Akademik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Akademik\PengajuanCuti;
use App\Models\Akademik\ProgramStudi;
use App\Models\Akademik\TahunAkademik;
use App\Models\Pengaturan\WebSetting;
use App\Models\Keuangan\TagihanKuliah;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use RealRashid\SweetAlert\Facades\Alert;

class PengajuanCutiAdminController extends Controller
{
    /**
     * Konversi angka bulan ke format angka Romawi
     */
    private function getRomawi($bulan)
    {
        $map = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ];
        return $map[(int)$bulan] ?? 'I';
    }

    /**
     * Daftar Pengajuan Cuti Akademik (Admin / BAAK)
     */
    public function index(Request $request)
    {
        $query = PengajuanCuti::with(['mahasiswa.programStudi', 'tahunAkademik', 'approver']);

        // Filter Pencarian Teks
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_surat', 'like', "%{$search}%")
                  ->orWhere('kategori_alasan', 'like', "%{$search}%")
                  ->orWhere('alasan', 'like', "%{$search}%")
                  ->orWhereHas('mahasiswa', function ($m) use ($search) {
                      $m->where('name', 'like', "%{$search}%")
                        ->orWhere('numb_nim', 'like', "%{$search}%");
                  });
            });
        }

        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter Prodi
        if ($request->filled('prodi_id')) {
            $query->whereHas('mahasiswa', function ($m) use ($request) {
                $m->where('prodi_id', $request->prodi_id);
            });
        }

        // Filter Tahun Akademik
        if ($request->filled('tahun_akademik_id')) {
            $query->where('tahun_akademik_id', $request->tahun_akademik_id);
        }

        $cutis = $query->latest('id')->paginate(15)->withQueryString();
        $webs = WebSetting::getSettings();
        $user = Auth::user();
        $prefix = $user ? $user->prefix : '';

        // Hitung Counter Status untuk Badge Ringkasan
        $countPending = PengajuanCuti::where('status', 'pending')->count();
        $countDisetujui = PengajuanCuti::where('status', 'disetujui')->count();
        $countDitolak = PengajuanCuti::where('status', 'ditolak')->count();

        $data = [
            'webs' => $webs,
            'spref' => $prefix,
            'menus' => 'Akademik',
            'pages' => 'Cuti Akademik',
            'cutis' => $cutis,
            'search' => $request->search,
            'status' => $request->status,
            'prodis' => ProgramStudi::select('id', 'name')->orderBy('name')->get(),
            'tahunAkademiks' => TahunAkademik::select('id', 'name')->orderBy('id', 'desc')->get(),
            'selectedProdi' => $request->prodi_id,
            'selectedTaka' => $request->tahun_akademik_id,
            'countPending' => $countPending,
            'countDisetujui' => $countDisetujui,
            'countDitolak' => $countDitolak,
        ];

        if ($request->ajax()) {
            return view('master.akademik.cuti-mahasiswa-table', $data);
        }

        return view('master.akademik.cuti-mahasiswa-index', $data);
    }

    /**
     * Setujui Pengajuan Cuti Mahasiswa
     */
    public function setujui(Request $request, $id)
    {
        $cuti = PengajuanCuti::with(['mahasiswa'])->findOrFail($id);

        if ($cuti->status === 'disetujui') {
            Alert::warning('Sudah Disetujui', 'Permohonan cuti ini telah disetujui sebelumnya.');
            return redirect()->back();
        }

        $currentYear = date('Y');
        $currentMonth = date('n');
        $romawi = $this->getRomawi($currentMonth);

        // Nomor SK Cuti Unik
        $approvedCount = PengajuanCuti::whereYear('approved_at', $currentYear)->count() + 1;
        $nomorSurat = sprintf('%03d', $approvedCount) . '/SK-CUTI/MA-AL/' . $romawi . '/' . $currentYear;

        $token = $cuti->token ?: (string) Str::uuid();

        $cuti->update([
            'status' => 'disetujui',
            'nomor_surat' => $nomorSurat,
            'token' => $token,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'catatan_admin' => $request->catatan_admin ?: 'Disetujui oleh Bagian Akademik.',
        ]);

        // Suspensi / Void tagihan SPP semester berjalan jika ada tagihan yang masih Pending
        if ($cuti->mahasiswa_id && $cuti->semester) {
            TagihanKuliah::where('mahasiswa_id', $cuti->mahasiswa_id)
                ->where('status', TagihanKuliah::PAYMENT_PENDING)
                ->where(function ($q) use ($cuti) {
                    $q->where('tahun_akademik_id', $cuti->tahun_akademik_id)
                      ->orWhere('semester', $cuti->semester);
                })
                ->update([
                    'status' => 'Dibatalkan',
                    'catatan' => 'Dibatalkan otomatis karena Mahasiswa Mengambil Cuti Akademik (SK: ' . $nomorSurat . ')',
                ]);
        }

        Alert::success('Berhasil Disetujui', 'Pengajuan cuti mahasiswa berhasil disetujui dengan SK No. ' . $nomorSurat . '. Tagihan SPP terkait telah disesuaikan.');
        return redirect()->route('akademik.cuti-mahasiswa-render');
    }

    /**
     * Tolak Pengajuan Cuti Mahasiswa
     */
    public function tolak(Request $request, $id)
    {
        $request->validate([
            'catatan_admin' => 'required|string|min:5|max:500',
        ], [
            'catatan_admin.required' => 'Alasan penolakan permohonan cuti wajib diisi.',
            'catatan_admin.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $cuti = PengajuanCuti::findOrFail($id);

        $cuti->update([
            'status' => 'ditolak',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'catatan_admin' => $request->catatan_admin,
        ]);

        Alert::info('Pengajuan Ditolak', 'Permohonan cuti mahasiswa telah ditolak dengan catatan alasan yang dikirimkan.');
        return redirect()->route('akademik.cuti-mahasiswa-render');
    }

    /**
     * Download SK Izin Cuti PDF dari Admin
     */
    public function downloadPdf($id)
    {
        $cuti = PengajuanCuti::with(['mahasiswa.programStudi', 'tahunAkademik', 'approver'])->findOrFail($id);
        $mahasiswa = $cuti->mahasiswa;
        $webs = WebSetting::getSettings();
        $tahunAkademik = $cuti->tahunAkademik 
            ?? (TahunAkademik::where('status', 'Aktif')->first() ?? TahunAkademik::latest('id')->first());

        $qrCodeBase64 = QrCodeService::generateBase64($cuti->verification_url, 4);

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

        $fileName = 'SK_Izin_Cuti_' . ($mahasiswa->numb_nim ?? 'MHS') . '_Sem' . $cuti->semester . '.pdf';
        return $pdf->stream($fileName);
    }
}
