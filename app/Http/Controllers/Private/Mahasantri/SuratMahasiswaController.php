<?php

namespace App\Http\Controllers\Private\Mahasantri;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Akademik\SuratMahasiswa;
use App\Models\Akademik\TahunAkademik;
use App\Models\Pengaturan\WebSetting;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use RealRashid\SweetAlert\Facades\Alert;

class SuratMahasiswaController extends Controller
{
    /**
     * Halaman Utama Layanan Surat Mahasiswa
     */
    public function index()
    {
        $mahasiswa = Auth::guard('mahasiswa')->user();

        // Check if student is in terminal status
        if ($mahasiswa->isTerminal()) {
            $terminalInfo = $mahasiswa->getTerminalInfo();
            $message = 'Layanan Surat Mahasiswa tidak tersedia karena akun Anda sedang dibekukan.';
            if ($terminalInfo && $terminalInfo['reason']) {
                $message .= ' Alasan: ' . $terminalInfo['reason'];
            }
            return redirect()->route('mahasiswa.dashboard-render')
                ->with('error', $message)
                ->with('alert-type', 'error')
                ->with('alert-title', 'Akun Dibekukan');
        }

        $webs = WebSetting::getSettings();
        $tahunAkademik = TahunAkademik::where('status', 1)->first() 
            ?? ($mahasiswa->tahunAkademik ?? TahunAkademik::latest('id')->first());

        // Ambil riwayat surat yang pernah di-generate oleh mahasiswa ini
        $history = SuratMahasiswa::with('tahunAkademik')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest('id')
            ->get();

        $data = [
            'webs' => $webs,
            'spref' => 'mahasiswa.',
            'menus' => 'Surat Mahasiswa',
            'pages' => 'Layanan Surat Mandiri',
            'academy' => ($webs->school_apps ?? 'SIAKAD') . ' oleh ' . ($webs->school_name ?? 'Institusi'),
            'mahasiswa' => $mahasiswa,
            'tahunAkademik' => $tahunAkademik,
            'history' => $history,
        ];

        return view('central.backpage.mahasiswa-surat-index', $data);
    }

    /**
     * Generate & Download Surat Keterangan Aktif Kuliah (PDF)
     */
    public function downloadAktifKuliah(Request $request)
    {
        $request->validate([
            'keperluan' => 'required|string|max:255',
        ]);

        $mahasiswa = Auth::guard('mahasiswa')->user();

        // Validasi Terminal / Pembekuan
        if ($mahasiswa->isTerminal()) {
            Alert::error('Akses Ditolak', 'Akun Anda sedang dibekukan.');
            return redirect()->back();
        }

        // Validasi Status Aktif (raw_type == 1)
        if ($mahasiswa->raw_type != 1) {
            Alert::error('Status Tidak Aktif', 'Hanya mahasiswa berstatus Aktif yang dapat mencetak Surat Keterangan Aktif Kuliah.');
            return redirect()->back();
        }

        $webs = WebSetting::getSettings();
        $tahunAkademik = TahunAkademik::where('status', 1)->first()
            ?? ($mahasiswa->tahunAkademik ?? TahunAkademik::latest('id')->first());

        $currentYear = date('Y');
        $currentMonth = date('n');
        $romawiMonths = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        $romawi = $romawiMonths[$currentMonth] ?? 'X';

        // Cek apakah mahasiswa sudah punya surat aktif kuliah DENGAN KEPERLUAN YANG SAMA di semester berjalan
        $surat = SuratMahasiswa::where('mahasiswa_id', $mahasiswa->id)
            ->where('jenis_surat', 'aktif_kuliah')
            ->where('tahun_akademik_id', $tahunAkademik->id ?? null)
            ->where('semester', $mahasiswa->semester)
            ->where('keperluan', $request->keperluan)
            ->first();

        if ($surat) {
            // Jika keperluan yang sama sudah pernah diterbitkan di semester ini, gunakan arsip tersebut dan tambahkan counter unduh
            $surat->download_count += 1;
            $surat->save();
        } else {
            // Jika keperluan berbeda (misal: satu untuk Magang, satu untuk BPJS, satu untuk Tunjangan),
            // maka terbitkan NOMOR SURAT BARU & DOKUMEN ARSIP BARU agar terlacak terpisah dan sah secara hukum!
            $totalSuratThisYear = SuratMahasiswa::whereYear('created_at', $currentYear)->count() + 1;
            $nomorSurat = sprintf('%03d', $totalSuratThisYear) . '/MA-AL/A.1/' . $romawi . '/' . $currentYear;

            $surat = SuratMahasiswa::create([
                'mahasiswa_id' => $mahasiswa->id,
                'jenis_surat' => 'aktif_kuliah',
                'nomor_surat' => $nomorSurat,
                'keperluan' => $request->keperluan,
                'tahun_akademik_id' => $tahunAkademik->id ?? null,
                'semester' => $mahasiswa->semester,
                'pejabat_nama' => $webs->signature_name ?? 'Ustadz Syamsul Mu\'arif, M.Pd, Gr',
                'pejabat_jabatan' => $webs->signature_title ?? 'Ketua Program Studi',
                'pejabat_nip' => $webs->signature_nip ?? null,
                'download_count' => 1,
                'metadata' => [
                    'nama' => $mahasiswa->name,
                    'nim' => $mahasiswa->numb_nim,
                    'prodi' => $mahasiswa->programStudi->title ?? ($mahasiswa->programStudi->name ?? '-'),
                    'ipk' => $mahasiswa->gpa ?? 0,
                ],
            ]);
        }

        // Generate QR Code Base64 Data URI
        $verificationUrl = $surat->verification_url;
        $qrCodeBase64 = QrCodeService::generateBase64($verificationUrl, 4);

        // Siapkan Logo / Kop Surat Base64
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

        // Render PDF
        $pdfData = [
            'mahasiswa' => $mahasiswa,
            'surat' => $surat,
            'webs' => $webs,
            'tahunAkademik' => $tahunAkademik,
            'qrCodeBase64' => $qrCodeBase64,
            'kopSuratBase64' => $kopSuratBase64,
            'logoBase64' => $logoBase64,
        ];

        $pdf = Pdf::loadView('mahasantri.surat.surat-aktif-kuliah-pdf', $pdfData)
            ->setPaper('a4', 'portrait');

        $fileName = 'Surat_Aktif_Kuliah_' . ($mahasiswa->numb_nim ?? 'MHS') . '.pdf';

        return $pdf->download($fileName);
    }

    /**
     * Re-download surat dari riwayat
     */
    public function reDownload($id)
    {
        $mahasiswa = Auth::guard('mahasiswa')->user();
        $surat = SuratMahasiswa::where('mahasiswa_id', $mahasiswa->id)->findOrFail($id);

        $webs = WebSetting::getSettings();
        $tahunAkademik = $surat->tahunAkademik 
            ?? (TahunAkademik::where('status', 1)->first() ?? TahunAkademik::latest('id')->first());

        $surat->download_count += 1;
        $surat->save();

        $qrCodeBase64 = QrCodeService::generateBase64($surat->verification_url, 4);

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

        $pdfData = [
            'mahasiswa' => $mahasiswa,
            'surat' => $surat,
            'webs' => $webs,
            'tahunAkademik' => $tahunAkademik,
            'qrCodeBase64' => $qrCodeBase64,
            'kopSuratBase64' => $kopSuratBase64,
            'logoBase64' => $logoBase64,
        ];

        $pdf = Pdf::loadView('mahasantri.surat.surat-aktif-kuliah-pdf', $pdfData)
            ->setPaper('a4', 'portrait');

        $fileName = 'Surat_Aktif_Kuliah_' . ($mahasiswa->numb_nim ?? 'MHS') . '.pdf';

        return $pdf->download($fileName);
    }
}
