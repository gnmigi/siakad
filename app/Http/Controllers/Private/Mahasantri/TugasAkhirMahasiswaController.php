<?php

namespace App\Http\Controllers\Private\Mahasantri;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Akademik\TugasAkhir;
use App\Models\Akademik\BimbinganTugasAkhir;
use App\Models\Akademik\SidangMunaqasyah;
use App\Models\Akademik\TahunAkademik;
use App\Models\Pengaturan\WebSetting;
use App\Models\Mahasantri;
use App\Models\InAppNotification;
use Barryvdh\DomPDF\Facade\Pdf;
use RealRashid\SweetAlert\Facades\Alert;

class TugasAkhirMahasiswaController extends Controller
{
    private function getAuthenticatedMahasiswa()
    {
        return Auth::guard('mahasiswa')->user();
    }

    /**
     * Halaman Utama Risalah Ilmiah / Tugas Akhir Mahasiswa
     */
    public function index(Request $request)
    {
        $mahasiswa = $this->getAuthenticatedMahasiswa();
        if (!$mahasiswa) {
            return redirect()->route('signin-render');
        }

        $webs = WebSetting::getSettings();
        $tahunAkademik = TahunAkademik::where('status', 'Aktif')->first() ?? TahunAkademik::latest('id')->first();

        // Ambil data risalah aktif mahasiswa
        $tugasAkhir = TugasAkhir::where('mahasiswa_id', $mahasiswa->id)
            ->with([
                'pembimbing1:id,name',
                'pembimbing2:id,name',
                'accFakultasUser:id,name',
                'accKaprodiDosen:id,name',
                'bimbingans' => function($b) {
                    $b->with('dosen:id,name')->orderBy('tanggal_bimbingan', 'desc');
                },
                'sidangs' => function($s) {
                    $s->with(['ruang:id,name', 'penilaians.dosen:id,name'])->orderBy('tanggal_sidang', 'desc');
                },
                'tahunAkademik:id,name'
            ])
            ->latest('id')
            ->first();

        // Riwayat semua pengajuan (jika pernah mengajukan lalu ditolak/ganti judul)
        $history = TugasAkhir::select('id', 'mahasiswa_id', 'tahun_akademik_id', 'pembimbing_1_id', 'pembimbing_2_id', 'judul', 'judul_arab', 'status', 'created_at')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->with(['tahunAkademik:id,name', 'pembimbing1:id,name', 'pembimbing2:id,name'])
            ->latest('id')
            ->get();

        // Hitung total SKS yang telah ditempuh & lulus oleh mahasiswa
        $totalSksLulus = (int) DB::table('nilai_mahasiswa')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->whereNotNull('nilai_akhir')
            ->where('nilai_akhir', '>', 0)
            ->join('mata_kuliahs', 'nilai_mahasiswa.mata_kuliah_id', '=', 'mata_kuliahs.id')
            ->whereNull('mata_kuliahs.deleted_at')
            ->whereNull('nilai_mahasiswa.deleted_at')
            ->sum('mata_kuliahs.bsks');

        // Batas minimal SKS untuk mulai tugas akhir / risalah ilmiah (dari web_settings, default 100 SKS)
        $minSksSyarat = (int) ($webs->min_sks_risalah ?? 100);
        if ($minSksSyarat <= 0) {
            $minSksSyarat = 100;
        }
        $isEligibleSks = $totalSksLulus >= $minSksSyarat;

        // Dosen Penasehat Akademik (DPA)
        $dpa = $mahasiswa->dosenPenasehat ?? null;

        $data = [
            'webs' => $webs,
            'menus' => 'Akademik',
            'pages' => 'Risalah Ilmiah',
            'mahasiswa' => $mahasiswa,
            'tahunAkademik' => $tahunAkademik,
            'tugasAkhir' => $tugasAkhir,
            'history' => $history,
            'totalSksLulus' => $totalSksLulus,
            'minSksSyarat' => $minSksSyarat,
            'isEligibleSks' => $isEligibleSks,
            'dpa' => $dpa,
        ];

        return view('central.backpage.mahasiswa-risalah-index', $data);
    }

    /**
     * Submit Pengajuan Usulan Judul Risalah Baru
     */
    public function ajukanJudul(Request $request)
    {
        $mahasiswa = $this->getAuthenticatedMahasiswa();
        if (!$mahasiswa) {
            return redirect()->route('signin-render');
        }

        // Cek syarat kelayakan minimum SKS risalah ilmiah
        $webs = WebSetting::getSettings();
        $minSksSyarat = (int) ($webs->min_sks_risalah ?? 100);
        if ($minSksSyarat <= 0) {
            $minSksSyarat = 100;
        }

        $totalSksLulus = (int) DB::table('nilai_mahasiswa')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->whereNotNull('nilai_akhir')
            ->where('nilai_akhir', '>', 0)
            ->join('mata_kuliahs', 'nilai_mahasiswa.mata_kuliah_id', '=', 'mata_kuliahs.id')
            ->whereNull('mata_kuliahs.deleted_at')
            ->whereNull('nilai_mahasiswa.deleted_at')
            ->sum('mata_kuliahs.bsks');

        if ($totalSksLulus < $minSksSyarat) {
            Alert::error('Akses Ditolak', "Anda belum memenuhi syarat minimal {$minSksSyarat} SKS untuk mengajukan judul risalah. Total SKS Anda saat ini baru {$totalSksLulus} SKS.");
            return back();
        }

        // Cek apakah sudah ada pengajuan aktif yang belum selesai/belum ditolak
        $activeTA = TugasAkhir::where('mahasiswa_id', $mahasiswa->id)
            ->whereNotIn('status', ['ditolak'])
            ->latest('id')
            ->first();

        if ($activeTA && $activeTA->status !== 'lulus') {
            Alert::warning('Perhatian', 'Anda masih memiliki usulan risalah aktif berstatus: ' . $activeTA->status_label);
            return back();
        }

        $request->validate([
            'judul' => 'required|string|max:500',
            'judul_arab' => 'nullable|string|max:500',
            'bidang_kajian' => 'nullable|string|max:100',
            'abstrak' => 'required|string|min:50',
            'alasan_kebaruan' => 'nullable|string|max:1000',
            'berkas_proposal' => 'nullable|file|mimes:pdf|max:15360', // Maks 15MB
        ], [
            'judul.required' => 'Judul risalah wajib diisi.',
            'abstrak.required' => 'Ringkasan / latar belakang usulan wajib diisi.',
            'abstrak.min' => 'Ringkasan minimal 50 karakter.',
            'berkas_proposal.mimes' => 'Berkas proposal harus berformat PDF.',
            'berkas_proposal.max' => 'Ukuran berkas proposal maksimal 15MB.',
        ]);

        $berkasPath = null;
        if ($request->hasFile('berkas_proposal')) {
            $file = $request->file('berkas_proposal');
            $fileName = 'proposal_' . $mahasiswa->numb_nim . '_' . time() . '.' . $file->getClientOriginalExtension();
            $berkasPath = $file->storeAs('uploads/risalah/proposal', $fileName, 'public');
        }

        $tahunAkademik = TahunAkademik::where('status', 'Aktif')->first() ?? TahunAkademik::latest('id')->first();

        $ta = TugasAkhir::create([
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik_id' => $tahunAkademik->id ?? null,
            'judul' => trim($request->judul),
            'judul_arab' => $request->judul_arab ? trim($request->judul_arab) : null,
            'bidang_kajian' => $request->bidang_kajian ? trim($request->bidang_kajian) : null,
            'abstrak' => trim($request->abstrak),
            'alasan_kebaruan' => $request->alasan_kebaruan ? trim($request->alasan_kebaruan) : null,
            'berkas_proposal' => $berkasPath,
            'status' => 'diajukan',
            'acc_dpa' => false,
            'acc_fakultas' => false,
            'acc_kaprodi' => false,
        ]);

        // Buat notifikasi in-app untuk Dosen Penasehat Akademik jika ada
        if ($mahasiswa->dosen_penasehat_id) {
            try {
                \App\Models\InAppNotification::create([
                    'user_id' => $mahasiswa->dosen_penasehat_id,
                    'user_type' => 'App\Models\Dosen',
                    'target_role' => 'dosen',
                    'type' => 'risalah_pengajuan_judul',
                    'title' => 'Pengajuan Judul Risalah Baru',
                    'message' => $mahasiswa->name . ' (' . ($mahasiswa->numb_nim ?? $mahasiswa->nim) . ') mengajukan usulan judul: "' . \Illuminate\Support\Str::limit($request->judul, 65) . '". Menunggu rekomendasi DPA.',
                    'url' => route('dosen.risalah.perwalian'),
                    'icon' => 'ti ti-file-certificate',
                    'color' => 'blue',
                    'data' => [
                        'tugas_akhir_id' => $ta->id,
                        'mahasiswa_id' => $mahasiswa->id,
                    ],
                ]);
            } catch (\Exception $e) {
                // Abaikan error notifikasi agar tidak menggagalkan proses utama
            }
        }

        Alert::success('Berhasil Diajukan', 'Usulan judul risalah Anda berhasil diajukan dan sedang menunggu verifikasi DPA serta Fakultas.');
        return redirect()->route('mahasiswa.tugas-akhir.index');
    }

    /**
     * Input Logbook Bimbingan Risalah Mahasantri
     */
    public function storeBimbingan(Request $request)
    {
        $mahasiswa = $this->getAuthenticatedMahasiswa();
        if (!$mahasiswa) {
            return redirect()->route('signin-render');
        }

        $tugasAkhir = TugasAkhir::where('mahasiswa_id', $mahasiswa->id)->latest('id')->first();
        if (!$tugasAkhir || !$tugasAkhir->isFullyApproved()) {
            Alert::error('Gagal', 'Anda belum dapat mengisi logbook sebelum judul risalah resmi disetujui.');
            return back();
        }

        $allowedDosen = array_filter([$tugasAkhir->pembimbing_1_id, $tugasAkhir->pembimbing_2_id]);

        $request->validate([
            'dosen_id' => 'required|in:' . implode(',', $allowedDosen),
            'tanggal_bimbingan' => 'required|date',
            'tahap' => 'required|string',
            'uraian_materi' => 'required|string|min:10',
            'berkas_mahasiswa' => 'nullable|file|mimes:pdf,doc,docx|max:20480', // Maks 20MB
        ], [
            'dosen_id.required' => 'Pilih ustadz pembimbing yang dituju.',
            'tanggal_bimbingan.required' => 'Tanggal bimbingan wajib diisi.',
            'uraian_materi.required' => 'Catatan / uraian materi bimbingan wajib diisi.',
        ]);

        $berkasPath = null;
        if ($request->hasFile('berkas_mahasiswa')) {
            $file = $request->file('berkas_mahasiswa');
            $fileName = 'draft_bimbingan_' . $mahasiswa->numb_nim . '_' . time() . '.' . $file->getClientOriginalExtension();
            $berkasPath = $file->storeAs('uploads/risalah/bimbingan', $fileName, 'public');
        }

        BimbinganTugasAkhir::create([
            'tugas_akhir_id' => $tugasAkhir->id,
            'dosen_id' => $request->dosen_id,
            'tanggal_bimbingan' => $request->tanggal_bimbingan,
            'tahap' => $request->tahap,
            'uraian_materi' => trim($request->uraian_materi),
            'berkas_mahasiswa' => $berkasPath,
            'status' => 'menunggu',
        ]);

        // Update status TA ke tahap bimbingan jika masih status awal
        if (in_array($tugasAkhir->status, ['disetujui', 'diajukan'])) {
            $tugasAkhir->update(['status' => 'bimbingan']);
        }

        // Kirim notifikasi in-app ke Dosen Pembimbing
        try {
            \App\Models\InAppNotification::create([
                'user_id' => $request->dosen_id,
                'user_type' => 'App\Models\Dosen',
                'target_role' => 'dosen',
                'type' => 'risalah_bimbingan_baru',
                'title' => 'Konsultasi Risalah Baru',
                'message' => $mahasiswa->name . ' (' . ($mahasiswa->numb_nim ?? $mahasiswa->nim) . ') mengirim catatan bimbingan tahap ' . $request->tahap . ': "' . \Illuminate\Support\Str::limit($request->uraian_materi, 60) . '".',
                'url' => route('dosen.risalah.bimbingan'),
                'icon' => 'ti ti-messages',
                'color' => 'blue',
                'data' => [
                    'tugas_akhir_id' => $tugasAkhir->id,
                    'mahasiswa_id' => $mahasiswa->id,
                ],
            ]);
        } catch (\Exception $e) {}

        Alert::success('Logbook Tersimpan', 'Catatan bimbingan berhasil dicatat dan terkirim ke ustadz pembimbing.');
        return back();
    }

    /**
     * Pendaftaran Seminar Proposal / Sidang Munaqasyah
     */
    public function daftarSidang(Request $request)
    {
        $mahasiswa = $this->getAuthenticatedMahasiswa();
        if (!$mahasiswa) {
            return redirect()->route('signin-render');
        }

        $tugasAkhir = TugasAkhir::where('mahasiswa_id', $mahasiswa->id)->latest('id')->first();
        if (!$tugasAkhir) {
            Alert::error('Gagal', 'Data risalah ilmiah tidak ditemukan.');
            return back();
        }

        $request->validate([
            'jenis_sidang' => 'required|in:sempro,munaqasyah',
            'berkas_naskah' => 'required|file|mimes:pdf|max:25600', // Maks 25MB
            'berkas_persetujuan' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240', // Bukti ACC Pembimbing / Lembar Konsultasi
        ], [
            'jenis_sidang.required' => 'Pilih jenis pendaftaran sidang.',
            'berkas_naskah.required' => 'Unggah berkas lengkap naskah proposal / risalah.',
            'berkas_naskah.mimes' => 'Format berkas naskah harus PDF.',
        ]);

        $hasDigitalAcc = ($request->jenis_sidang === 'sempro') 
            ? $tugasAkhir->acc_sempro_complete 
            : $tugasAkhir->acc_munaqasyah_complete;

        $hasPhysicalProof = $request->hasFile('berkas_persetujuan');

        // Jika belum ada ACC digital dari dosen DAN santri juga tidak melampirkan lembar persetujuan fisik:
        if (!$hasDigitalAcc && !$hasPhysicalProof) {
            Alert::warning('Persetujuan Diperlukan', 'Harap unggah scan/foto Lembar Rekomendasi/Persetujuan Pembimbing (tanda tangan basah) atau minta ustadz pembimbing memberikan ACC di sistem.');
            return back();
        }

        $file = $request->file('berkas_naskah');
        $fileName = $request->jenis_sidang . '_' . $mahasiswa->numb_nim . '_' . time() . '.' . $file->getClientOriginalExtension();
        $naskahPath = $file->storeAs('uploads/risalah/naskah_sidang', $fileName, 'public');

        $persetujuanPath = null;
        if ($request->hasFile('berkas_persetujuan')) {
            $fileP = $request->file('berkas_persetujuan');
            $filePName = 'persetujuan_' . $request->jenis_sidang . '_' . $mahasiswa->numb_nim . '_' . time() . '.' . $fileP->getClientOriginalExtension();
            $persetujuanPath = $fileP->storeAs('uploads/risalah/persetujuan_sidang', $filePName, 'public');
        }

        $tugasAkhirUpdate = [
            'status' => $request->jenis_sidang === 'sempro' ? 'sempro' : 'munaqasyah',
        ];

        if ($request->jenis_sidang === 'sempro') {
            $tugasAkhirUpdate['berkas_proposal'] = $naskahPath;
            if ($hasPhysicalProof && !$tugasAkhir->acc_sempro_pembimbing_1) {
                $tugasAkhirUpdate['acc_sempro_pembimbing_1'] = true;
            }
        } else {
            $tugasAkhirUpdate['berkas_laporan_akhir'] = $naskahPath;
            if ($hasPhysicalProof && !$tugasAkhir->acc_munaqasyah_pembimbing_1) {
                $tugasAkhirUpdate['acc_munaqasyah_pembimbing_1'] = true;
            }
        }

        $tugasAkhir->update($tugasAkhirUpdate);

        SidangMunaqasyah::create([
            'tugas_akhir_id' => $tugasAkhir->id,
            'jenis_sidang' => $request->jenis_sidang,
            'berkas_naskah' => $naskahPath,
            'berkas_persetujuan' => $persetujuanPath,
            'status' => 'diajukan',
        ]);

        Alert::success('Pendaftaran Berhasil', 'Pendaftaran ' . ($request->jenis_sidang === 'sempro' ? 'Seminar Proposal' : 'Sidang Munaqasyah') . ' berhasil diajukan. Berkas Anda akan diverifikasi oleh BAAK.');
        return back();
    }

    /**
     * Batalkan Pengajuan Judul (hanya jika masih berstatus diajukan dan belum ada ACC)
     */
    public function batalkan($id)
    {
        $mahasiswa = $this->getAuthenticatedMahasiswa();
        if (!$mahasiswa) {
            return redirect()->route('signin-render');
        }

        $tugasAkhir = TugasAkhir::where('id', $id)->where('mahasiswa_id', $mahasiswa->id)->firstOrFail();

        if ($tugasAkhir->status !== 'diajukan' || $tugasAkhir->acc_dpa || $tugasAkhir->acc_fakultas || $tugasAkhir->acc_kaprodi) {
            Alert::warning('Tidak Dapat Dibatalkan', 'Pengajuan judul yang sudah diverifikasi tidak dapat dibatalkan mandiri. Hubungi Kaprodi/BAAK.');
            return back();
        }

        if ($tugasAkhir->berkas_proposal && Storage::disk('public')->exists($tugasAkhir->berkas_proposal)) {
            Storage::disk('public')->delete($tugasAkhir->berkas_proposal);
        }

        $tugasAkhir->delete();

        Alert::success('Berhasil Dibatalkan', 'Usulan judul risalah berhasil dibatalkan.');
        return redirect()->route('mahasiswa.tugas-akhir.index');
    }

    /**
     * Download Lembar Rekomendasi / Persetujuan Maju Sidang (PDF)
     */
    public function downloadLembarPersetujuan(Request $request)
    {
        $mahasiswa = $this->getAuthenticatedMahasiswa();
        if (!$mahasiswa) return redirect()->route('signin-render');

        $tugasAkhir = TugasAkhir::where('mahasiswa_id', $mahasiswa->id)
            ->with(['mahasiswa.programStudi', 'pembimbing1', 'pembimbing2', 'tahunAkademik'])
            ->latest('id')
            ->firstOrFail();

        $jenis = $request->query('jenis', 'sempro'); // sempro atau munaqasyah
        $webs = WebSetting::getSettings();
        $tahunAkademik = $tugasAkhir->tahunAkademik ?? TahunAkademik::where('status', 'Aktif')->first() ?? TahunAkademik::latest('id')->first();

        $pdf = Pdf::loadView('central.backpage.mahasiswa-pdf-lembar-persetujuan', [
            'tugasAkhir' => $tugasAkhir,
            'jenis' => $jenis,
            'webs' => $webs,
            'tahunAkademik' => $tahunAkademik,
        ])->setPaper('a4', 'portrait');

        $filename = 'Lembar_Persetujuan_' . ucfirst($jenis) . '_' . ($mahasiswa->numb_nim ?? $mahasiswa->nim) . '.pdf';
        return $pdf->stream($filename);
    }

    /**
     * Download Formulir Pendaftaran Ujian Risalah (PDF)
     */
    public function downloadFormulirPendaftaran(Request $request)
    {
        $mahasiswa = $this->getAuthenticatedMahasiswa();
        if (!$mahasiswa) return redirect()->route('signin-render');

        $tugasAkhir = TugasAkhir::where('mahasiswa_id', $mahasiswa->id)
            ->with(['mahasiswa.programStudi', 'mahasiswa.prodi', 'pembimbing1', 'pembimbing2', 'tahunAkademik'])
            ->latest('id')
            ->firstOrFail();

        $jenis = $request->query('jenis', 'sempro');
        $webs = WebSetting::getSettings();
        $tahunAkademik = $tugasAkhir->tahunAkademik ?? TahunAkademik::where('status', 'Aktif')->first() ?? TahunAkademik::latest('id')->first();

        $pdf = Pdf::loadView('central.backpage.mahasiswa-pdf-formulir-pendaftaran', [
            'tugasAkhir' => $tugasAkhir,
            'jenis' => $jenis,
            'webs' => $webs,
            'tahunAkademik' => $tahunAkademik,
        ])->setPaper('a4', 'portrait');

        $filename = 'Formulir_Pendaftaran_' . ucfirst($jenis) . '_' . ($mahasiswa->numb_nim ?? $mahasiswa->nim) . '.pdf';
        return $pdf->stream($filename);
    }

    /**
     * Download Kartu Kendali Bimbingan / Logbook Konsultasi (PDF)
     */
    public function downloadKartuBimbingan(Request $request)
    {
        $mahasiswa = $this->getAuthenticatedMahasiswa();
        if (!$mahasiswa) return redirect()->route('signin-render');

        $tugasAkhir = TugasAkhir::where('mahasiswa_id', $mahasiswa->id)
            ->with(['mahasiswa.programStudi', 'mahasiswa.prodi', 'pembimbing1', 'pembimbing2', 'tahunAkademik', 'bimbingans.dosen'])
            ->latest('id')
            ->firstOrFail();

        $webs = WebSetting::getSettings();
        $tahunAkademik = $tugasAkhir->tahunAkademik ?? TahunAkademik::where('status', 'Aktif')->first() ?? TahunAkademik::latest('id')->first();

        $pdf = Pdf::loadView('central.backpage.mahasiswa-pdf-kartu-bimbingan', [
            'tugasAkhir' => $tugasAkhir,
            'webs' => $webs,
            'tahunAkademik' => $tahunAkademik,
        ])->setPaper('a4', 'portrait');

        $filename = 'Kartu_Bimbingan_Risalah_' . ($mahasiswa->numb_nim ?? $mahasiswa->nim) . '.pdf';
        return $pdf->stream($filename);
    }

    /**
     * AJAX Live Checker Kemiripan Judul Risalah
     */
    public function cekKemiripanJudul(Request $request)
    {
        $queryJudul = trim($request->query('judul', ''));
        if (mb_strlen($queryJudul) < 5) {
            return response()->json(['matches' => [], 'total' => 0]);
        }

        // Ambil seluruh tugas akhir yang pernah diajukan / disetujui / lulus (di-cache agar responsif)
        $allTitles = \Illuminate\Support\Facades\Cache::remember('risalah_active_titles_cache', 180, function() {
            return TugasAkhir::select('id', 'judul', 'judul_arab', 'mahasiswa_id', 'tahun_akademik_id', 'created_at', 'status')
                ->with([
                    'mahasiswa:id,name,numb_nim,prodi_id',
                    'mahasiswa.programStudi:id,name',
                    'tahunAkademik:id,name'
                ])
                ->whereNotIn('status', ['draft'])
                ->get();
        });

        // Daftar kata hubung dan kata template judul skripsi/risalah
        $academicStopwords = [
            'dan', 'di', 'ke', 'dari', 'pada', 'dalam', 'untuk', 'dengan', 'tentang', 'oleh', 'atas', 'sebagai',
            'pengaruh', 'peranan', 'peran', 'faktor', 'analisis', 'studi', 'tinjauan', 'implementasi', 
            'efektivitas', 'hubungan', 'korelasi', 'upaya', 'strategi', 'metode', 'model', 'penerapan',
            'evaluasi', 'peningkatan', 'meningkatkan', 'pengembangan', 'tingkat', 'kasus', 'perspektif',
            'hukum', 'islam', 'fiqh', 'terhadap', 'antara'
        ];

        $cleanQuery = strtolower(preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $queryJudul));
        $queryWords = array_values(array_unique(array_filter(explode(' ', $cleanQuery), function($w) use ($academicStopwords) {
            $w = trim($w);
            return mb_strlen($w) >= 3 && !in_array($w, $academicStopwords);
        })));

        $matches = [];
        $currentYear = (int) date('Y');

        foreach ($allTitles as $ta) {
            $existJudul = $ta->judul;
            $cleanExist = strtolower(preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $existJudul));
            
            // 1. Ekstrak keyword substantif dari judul existing
            $existWords = array_values(array_unique(array_filter(explode(' ', $cleanExist), function($w) use ($academicStopwords) {
                $w = trim($w);
                return mb_strlen($w) >= 3 && !in_array($w, $academicStopwords);
            })));

            // 2. Hitung kesamaan keyword substantif (Jaccard Index)
            $commonWords = array_values(array_intersect($queryWords, $existWords));
            $totalUniqueWords = count(array_unique(array_merge($queryWords, $existWords)));
            $jaccardScore = $totalUniqueWords > 0 ? (count($commonWords) / $totalUniqueWords) * 100 : 0;

            // 3. Hitung similar_text karakter penuh
            similar_text($cleanQuery, $cleanExist, $pctText);

            // Syarat terdeteksi mirip:
            // - Minimal 2 keyword substantif sama DAN Jaccard >= 30%, ATAU
            // - Kesamaan teks utuh sangat tinggi (>= 70% indikasi duplikasi/parafrase dekat)
            $isCandidate = (count($commonWords) >= 2 && $jaccardScore >= 30) || ($pctText >= 70);

            if ($isCandidate) {
                // Bobot: 70% kesamaan kata kunci substantif + 30% kesamaan teks
                $finalScore = round(($jaccardScore * 0.7) + ($pctText * 0.3));
                if ($finalScore < 35 && $pctText >= 70) {
                    $finalScore = round($pctText);
                }

                $thn = $ta->tahunAkademik->name ?? ($ta->created_at ? $ta->created_at->format('Y') : '-');
                $yearsOld = $ta->created_at ? $currentYear - (int)$ta->created_at->format('Y') : 0;
                $isOld = $yearsOld >= 5;

                $matches[] = [
                    'id' => $ta->id,
                    'judul' => $ta->judul,
                    'judul_arab' => $ta->judul_arab,
                    'penulis' => $ta->mahasiswa->name ?? 'Mahasantri',
                    'nim' => $ta->mahasiswa->numb_nim ?? $ta->mahasiswa->nim ?? '',
                    'prodi' => $ta->mahasiswa->programStudi->name ?? $ta->mahasiswa->prodi->name ?? '-',
                    'tahun' => $thn,
                    'status' => $ta->status_label,
                    'is_lulus' => in_array($ta->status, ['lulus']),
                    'is_old' => $isOld,
                    'years_old' => $yearsOld,
                    'score' => $finalScore,
                    'common_keywords' => array_values($commonWords),
                ];
            }
        }

        // Urutkan dari yang paling mirip (skor tertinggi)
        usort($matches, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        return response()->json([
            'total' => count($matches),
            'matches' => array_slice($matches, 0, 5),
        ]);
    }

    /**
     * Katalog / Pustaka Judul Risalah yang Pernah Disahkan & Lulus
     */
    public function pustakaJudul(Request $request)
    {
        $q = trim($request->query('q', ''));
        $prodiId = $request->query('prodi_id');

        $query = TugasAkhir::with(['mahasiswa.programStudi', 'mahasiswa.prodi', 'tahunAkademik', 'pembimbing1'])
            ->whereIn('status', ['disetujui', 'bimbingan', 'sempro', 'munaqasyah', 'lulus']);

        if ($q) {
            $query->where(function($b) use ($q) {
                $b->where('judul', 'like', "%{$q}%")
                  ->orWhere('judul_arab', 'like', "%{$q}%")
                  ->orWhere('abstrak', 'like', "%{$q}%")
                  ->orWhereHas('mahasiswa', function($m) use ($q) {
                      $m->where('name', 'like', "%{$q}%")->orWhere('numb_nim', 'like', "%{$q}%");
                  });
            });
        }

        if ($prodiId) {
            $query->whereHas('mahasiswa', function($m) use ($prodiId) {
                $m->where('prodi_id', $prodiId);
            });
        }

        $pustaka = $query->latest('id')->paginate(12)->withQueryString();

        $items = collect($pustaka->items())->map(function($ta) {
            return [
                'id' => $ta->id,
                'judul' => $ta->judul,
                'judul_arab' => $ta->judul_arab,
                'abstrak' => $ta->abstrak,
                'penulis' => $ta->mahasiswa->name ?? 'Mahasantri',
                'nim' => $ta->mahasiswa->numb_nim ?? $ta->mahasiswa->nim ?? '-',
                'prodi' => $ta->mahasiswa->programStudi->name ?? $ta->mahasiswa->prodi->name ?? 'Takhasus',
                'tahun' => $ta->tahunAkademik->name ?? ($ta->created_at ? $ta->created_at->format('Y') : date('Y')),
                'dospem' => $ta->pembimbing1->name ?? 'Dosen Pembimbing',
                'status' => $ta->status_label,
            ];
        });

        return response()->json([
            'items' => $items,
            'total' => $pustaka->total(),
            'current_page' => $pustaka->currentPage(),
            'last_page' => $pustaka->lastPage(),
        ]);
    }
}
