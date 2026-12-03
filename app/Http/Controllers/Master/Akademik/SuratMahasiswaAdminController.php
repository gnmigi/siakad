<?php

namespace App\Http\Controllers\Master\Akademik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Akademik\SuratMahasiswa;
use App\Models\Akademik\TahunAkademik;
use App\Models\Pengaturan\WebSetting;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use RealRashid\SweetAlert\Facades\Alert;

class SuratMahasiswaAdminController extends Controller
{
    /**
     * Halaman Daftar Surat Mahasiswa untuk Admin / BAAK
     */
    public function index(Request $request)
    {
        $query = SuratMahasiswa::with(['mahasiswa.programStudi', 'tahunAkademik']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_surat', 'like', "%{$search}%")
                  ->orWhere('keperluan', 'like', "%{$search}%")
                  ->orWhereHas('mahasiswa', function ($m) use ($search) {
                      $m->where('name', 'like', "%{$search}%")
                        ->orWhere('numb_nim', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('jenis_surat')) {
            $query->where('jenis_surat', $request->jenis_surat);
        }

        if ($request->filled('prodi_id')) {
            $query->whereHas('mahasiswa', function ($m) use ($request) {
                $m->where('prodi_id', $request->prodi_id);
            });
        }

        if ($request->filled('tahun_akademik_id')) {
            $query->where('tahun_akademik_id', $request->tahun_akademik_id);
        }

        if ($request->filled('keperluan')) {
            $query->where('keperluan', 'like', "%{$request->keperluan}%");
        }

        $surats = $query->latest('id')->paginate(15)->withQueryString();
        $webs = WebSetting::getSettings();
        $user = \Illuminate\Support\Facades\Auth::user();
        $prefix = $user ? $user->prefix : '';

        $data = [
            'webs' => $webs,
            'spref' => $prefix,
            'menus' => 'Akademik',
            'pages' => 'Surat Mahasiswa',
            'surats' => $surats,
            'search' => $request->search,
            'jenis_surat' => $request->jenis_surat,
            'prodis' => \App\Models\Akademik\ProgramStudi::select('id', 'name')->orderBy('name')->get(),
            'tahunAkademiks' => \App\Models\Akademik\TahunAkademik::select('id', 'name')->orderBy('id', 'desc')->get(),
            'selectedProdi' => $request->prodi_id,
            'selectedTaka' => $request->tahun_akademik_id,
            'selectedKeperluan' => $request->keperluan,
        ];

        if ($request->ajax()) {
            return view('master.akademik.surat-mahasiswa-table', $data);
        }

        return view('master.akademik.surat-mahasiswa-index', $data);
    }

    /**
     * Download PDF Surat dari Admin
     */
    public function download($id)
    {
        $surat = SuratMahasiswa::with(['mahasiswa.programStudi', 'tahunAkademik'])->findOrFail($id);
        $mahasiswa = $surat->mahasiswa;
        $webs = WebSetting::getSettings();
        $tahunAkademik = $surat->tahunAkademik 
            ?? (TahunAkademik::where('status', 1)->first() ?? TahunAkademik::latest('id')->first());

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

    /**
     * Hapus arsip surat
     */
    public function destroy($id)
    {
        $surat = SuratMahasiswa::findOrFail($id);
        $surat->delete();

        Alert::success('Berhasil', 'Arsip surat berhasil dihapus.');
        return redirect()->back();
    }
}
