<?php

namespace App\Http\Controllers\Master\Akademik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Akademik\TugasAkhir;
use App\Models\Akademik\SidangMunaqasyah;
use App\Models\Akademik\PenilaianSidangMunaqasyah;
use App\Models\Akademik\ProgramStudi;
use App\Models\Akademik\TahunAkademik;
use App\Models\Infrastruktur\Ruang;
use App\Models\Dosen;
use App\Models\Pengaturan\WebSetting;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use RealRashid\SweetAlert\Facades\Alert;

class RisalahAdminController extends Controller
{
    /**
     * Halaman Utama Pengelolaan Risalah Ilmiah & Sidang Munaqasyah (BAAK / Admin)
     */
    public function index(Request $request)
    {
        $webs = WebSetting::getSettings();
        $tahunAkademik = TahunAkademik::where('status', 'Aktif')->first() ?? TahunAkademik::latest('id')->first();
        $programStudis = ProgramStudi::select('id', 'name')->orderBy('name')->get();
        $dosens = Dosen::select('id', 'name', 'numb_nidn')->where('type', 1)->orderBy('name')->get();
        $ruangs = Ruang::select('id', 'name')->orderBy('name')->get();

        $query = TugasAkhir::with([
            'mahasiswa:id,name,numb_nim,prodi_id,type,graduated_at,graduation_note',
            'mahasiswa.programStudi:id,name',
            'tahunAkademik:id,name',
            'pembimbing1:id,name',
            'pembimbing2:id,name',
            'accFakultasUser:id,name',
            'accKaprodiDosen:id,name',
            'bimbingans:id,tugas_akhir_id,tanggal_bimbingan,tahap,status',
            'sidangs:id,tugas_akhir_id,ruang_id,jenis_sidang,tanggal_sidang,jam_mulai,jam_selesai,status,ketua_sidang_id,penguji_1_id,penguji_2_id,batas_waktu_revisi,catatan_sidang,berkas_naskah,berkas_persetujuan',
            'sidangs.ruang:id,name',
            'sidangs.ketuaSidang:id,name',
            'sidangs.penguji1:id,name',
            'sidangs.penguji2:id,name',
            'sidangs.penilaians:id,sidang_munaqasyah_id,dosen_id,nilai_angka,status'
        ]);

        // Filter Pencarian Teks
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('judul_arab', 'like', "%{$search}%")
                  ->orWhere('bidang_kajian', 'like', "%{$search}%")
                  ->orWhereHas('mahasiswa', function ($m) use ($search) {
                      $m->where('name', 'like', "%{$search}%")
                        ->orWhere('numb_nim', 'like', "%{$search}%");
                  });
            });
        }

        // Filter Program Studi
        if ($request->filled('prodi_id')) {
            $query->whereHas('mahasiswa', function ($m) use ($request) {
                $m->where('prodi_id', $request->prodi_id);
            });
        }

        // Filter Status Risalah
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $risalahList = $query->latest('id')->paginate(15)->withQueryString();

        // Ambil daftar sidang yang butuh penjadwalan atau sedang aktif
        $sidangAntrean = SidangMunaqasyah::with([
            'tugasAkhir.mahasiswa:id,name,numb_nim,prodi_id,type,graduated_at,graduation_note',
            'tugasAkhir.mahasiswa.programStudi:id,name',
            'tugasAkhir.pembimbing1:id,name',
            'tugasAkhir.pembimbing2:id,name',
            'ruang:id,name',
            'ketuaSidang:id,name',
            'penguji1:id,name',
            'penguji2:id,name'
        ])
        ->latest('id')
        ->take(20)
        ->get();

        $data = [
            'webs' => $webs,
            'menus' => 'Akademik',
            'pages' => 'Risalah Ilmiah & Munaqasyah',
            'tahunAkademik' => $tahunAkademik,
            'programStudis' => $programStudis,
            'dosens' => $dosens,
            'ruangs' => $ruangs,
            'risalahList' => $risalahList,
            'sidangAntrean' => $sidangAntrean,
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'html' => view('master.akademik.risalah-ilmiah-table', $data)->render(),
                'total' => $risalahList->total()
            ]);
        }

        return view('master.akademik.risalah-ilmiah-index', $data);
    }

    /**
     * Verifikasi Fakultas / BAAK (Syarat SKS & Administrasi)
     */
    public function verifikasiFakultas(Request $request, $id)
    {
        $tugasAkhir = TugasAkhir::findOrFail($id);

        $request->validate([
            'status_acc' => 'required|in:setuju,tolak',
            'catatan' => 'nullable|string|max:500',
        ]);

        if ($request->status_acc === 'setuju') {
            $tugasAkhir->update([
                'acc_fakultas' => true,
                'acc_fakultas_at' => now(),
                'acc_fakultas_by' => Auth::id(),
                'acc_fakultas_catatan' => $request->catatan,
            ]);

            // Jika DPA sudah setuju, maka otomatis lolos 2-tier (sah disetujui)
            if ($tugasAkhir->acc_dpa) {
                $tugasAkhir->update(['status' => 'disetujui']);
            }

            Alert::success('Verifikasi Berhasil', 'Persetujuan administratif Fakultas/BAAK berhasil dicatat.');
        } else {
            $tugasAkhir->update([
                'acc_fakultas' => false,
                'status' => 'ditolak',
                'catatan_verifikasi' => 'Catatan Fakultas: ' . $request->catatan,
            ]);
            Alert::warning('Usulan Ditolak', 'Pengajuan risalah ditolak oleh Bagian Fakultas.');
        }

        return back();
    }

    /**
     * Staf BAAK Menetapkan Dosen Pembimbing I & II
     */
    public function plotPembimbing(Request $request, $id)
    {
        $tugasAkhir = TugasAkhir::findOrFail($id);

        $request->validate([
            'pembimbing_1_id' => 'required|exists:dosens,id',
            'pembimbing_2_id' => 'nullable|different:pembimbing_1_id|exists:dosens,id',
        ], [
            'pembimbing_1_id.required' => 'Dosen Pembimbing I wajib dipilih.',
            'pembimbing_2_id.different' => 'Dosen Pembimbing II tidak boleh sama dengan Pembimbing I.',
        ]);

        $tugasAkhir->update([
            'pembimbing_1_id' => $request->pembimbing_1_id,
            'pembimbing_2_id' => $request->pembimbing_2_id,
            'status' => 'disetujui',
        ]);

        Alert::success('Plotting Berhasil', 'Dosen Pembimbing resmi berhasil ditetapkan untuk santri ini.');
        return back();
    }

    /**
     * Plotting Otomatis Dosen Pembimbing (P1 & P2) Secara Acak & Merata Berkeadilan
     */
    public function autoPlotDospem(Request $request)
    {
        $request->validate([
            'pembimbing_1_ids' => 'required|array|min:1',
            'pembimbing_1_ids.*' => 'exists:dosens,id',
            'pembimbing_2_ids' => 'nullable|array',
            'pembimbing_2_ids.*' => 'exists:dosens,id',
            'target_mode' => 'required|in:tanpa_dospem,semua_disetujui,filtered,semua',
            'prodi_id' => 'nullable',
            'distribution_method' => 'nullable|in:random,sequential',
        ], [
            'pembimbing_1_ids.required' => 'Pilih minimal satu dosen yang berhak menjadi Pembimbing I.',
            'pembimbing_1_ids.min' => 'Pilih minimal satu dosen untuk Pembimbing I.',
        ]);

        try {
            $p1Pool = array_values(array_unique($request->pembimbing_1_ids));
            $p2Pool = !empty($request->pembimbing_2_ids) ? array_values(array_unique($request->pembimbing_2_ids)) : [];
            $targetMode = $request->target_mode;
            $method = $request->distribution_method ?? 'random';

            $query = TugasAkhir::query();

            if ($targetMode === 'tanpa_dospem') {
                $query->whereNull('pembimbing_1_id');
            } elseif ($targetMode === 'semua_disetujui') {
                $query->where(function ($q) {
                    $q->where('acc_fakultas', true)
                      ->orWhere('status', 'disetujui');
                });
            }

            if ($request->filled('prodi_id')) {
                $query->whereHas('mahasiswa', function ($m) use ($request) {
                    $m->where('prodi_id', $request->prodi_id);
                });
            }

            $risalahList = $query->get();

            if ($risalahList->isEmpty()) {
                Alert::warning('Perhatian', 'Tidak ditemukan data risalah ilmiah yang memenuhi kriteria target plotting saat ini.');
                return back();
            }

            // Shuffle atau sort
            if ($method === 'random') {
                $risalahItems = $risalahList->shuffle()->values();
                shuffle($p1Pool);
                if (!empty($p2Pool)) shuffle($p2Pool);
            } else {
                $risalahItems = $risalahList->sortBy('id')->values();
            }

            $totalRisalah = $risalahItems->count();
            $totalP1 = count($p1Pool);
            $totalP2 = count($p2Pool);
            $count = 0;

            foreach ($risalahItems as $index => $ta) {
                // Round-Robin untuk P1
                $assignedP1 = $p1Pool[$index % $totalP1];
                $assignedP2 = null;

                if ($totalP2 > 0) {
                    // Round-Robin untuk P2 dengan syarat P2 != P1
                    $candidateP2 = $p2Pool[$index % $totalP2];
                    if ($candidateP2 == $assignedP1) {
                        foreach ($p2Pool as $altP2) {
                            if ($altP2 != $assignedP1) {
                                $candidateP2 = $altP2;
                                break;
                            }
                        }
                    }
                    if ($candidateP2 != $assignedP1) {
                        $assignedP2 = $candidateP2;
                    }
                }

                $updateData = [
                    'pembimbing_1_id' => $assignedP1,
                    'pembimbing_2_id' => $assignedP2,
                ];

                if (in_array($ta->status, ['diajukan', null])) {
                    $updateData['status'] = 'disetujui';
                }

                $ta->update($updateData);
                $count++;
            }

            Alert::success('Plotting Merata Berhasil!', "Sebanyak {$count} risalah ilmiah berhasil diplot dosen pembimbingnya secara acak berkeadilan.");
            return back();

        } catch (\Exception $e) {
            Alert::error('Gagal', 'Terjadi kesalahan saat memplot dosen pembimbing: ' . $e->getMessage());
            return back();
        }
    }

    /**
     * Penjadwalan Sidang & Plotting Dewan Penguji oleh BAAK
     */
    public function jadwalkanSidang(Request $request, $id)
    {
        $sidang = SidangMunaqasyah::with('tugasAkhir.mahasiswa')->findOrFail($id);

        $isSempro = $sidang->jenis_sidang === 'sempro';

        $rules = [
            'tanggal_sidang' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'ruang_id' => 'nullable|exists:ruangs,id',
            'ruangan_nama' => 'nullable|string',
            'penguji_1_id' => 'required|exists:dosens,id',
            'sekretaris_sidang_id' => 'nullable|exists:dosens,id',
            'ketua_sidang_id' => $isSempro ? 'nullable|exists:dosens,id' : 'required|exists:dosens,id',
            'penguji_2_id' => 'nullable|exists:dosens,id',
        ];

        $messages = [
            'tanggal_sidang.required' => 'Tanggal sidang wajib ditentukan.',
            'jam_mulai.required' => 'Waktu mulai sidang wajib diisi.',
            'jam_selesai.required' => 'Waktu selesai sidang wajib diisi.',
            'penguji_1_id.required' => $isSempro ? 'Dosen Penguji Sempro wajib dipilih.' : 'Penguji I (Utama) wajib dipilih.',
            'ketua_sidang_id.required' => 'Ketua Sidang wajib dipilih.',
        ];

        $request->validate($rules, $messages);

        // Buat nomor berita acara & token QR verifikasi jika belum ada
        $token = $sidang->berita_acara_token ?? Str::random(40);
        $romawiBulan = [1=>'I',2=>'II',3=>'III',4=>'IV',5=>'V',6=>'VI',7=>'VII',8=>'VIII',9=>'IX',10=>'X',11=>'XI',12=>'XII'][(int)date('n')];
        $nomorBa = $sidang->berita_acara_nomor ?? ('BA-MNQ/' . date('Y') . '/' . $romawiBulan . '/' . str_pad($sidang->id, 4, '0', STR_PAD_LEFT));

        $sidang->update([
            'tanggal_sidang' => $request->tanggal_sidang,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'ruang_id' => $request->ruang_id,
            'ruangan_nama' => $request->ruangan_nama,
            'ketua_sidang_id' => $request->ketua_sidang_id,
            'sekretaris_sidang_id' => $request->sekretaris_sidang_id,
            'penguji_1_id' => $request->penguji_1_id,
            'penguji_2_id' => $request->penguji_2_id,
            'berita_acara_nomor' => $nomorBa,
            'berita_acara_token' => $token,
            'status' => 'dijadwalkan',
        ]);

        Alert::success('Jadwal Ditetapkan', 'Jadwal ' . $sidang->jenis_label . ' dan susunan Dewan Penguji berhasil diterbitkan.');
        return redirect(route('akademik.risalah-ilmiah-render') . '#tab-sidang-munaqasyah');
    }

    /**
     * Penjadwalan Gelombang / Massal Otomatis (Batch Scheduler & Randomize Penguji Adil)
     */
    public function bulkJadwalkanSidang(Request $request)
    {
        $request->validate([
            'jenis_sidang' => 'required|in:sempro,munaqasyah',
            'tanggal_sidang' => 'required|date',
            'jam_mulai_gelombang' => 'required',
            'durasi_menit' => 'required|integer|min:20|max:180',
            'ruang_id' => 'nullable|exists:ruangs,id',
            'ruangan_nama' => 'nullable|string',
            'dosen_penguji_ids' => 'required|array|min:1',
            'dosen_penguji_ids.*' => 'exists:dosens,id',
        ], [
            'tanggal_sidang.required' => 'Tanggal pelaksanaan gelombang wajib diisi.',
            'dosen_penguji_ids.required' => 'Pilih minimal 1 dosen penguji untuk bank penguji acak.',
            'dosen_penguji_ids.min' => 'Pilih minimal 1 dosen penguji untuk bank penguji acak.',
        ]);

        try {
            // Ambil seluruh sidang yang masih berstatus 'diajukan' pada jenis sidang terpilih
            $sidangList = SidangMunaqasyah::where('jenis_sidang', $request->jenis_sidang)
                ->where('status', 'diajukan')
                ->with('tugasAkhir')
                ->get();

            if ($sidangList->isEmpty()) {
                Alert::warning('Tidak Ada Antrean', 'Tidak ditemukan antrean pendaftaran ' . ($request->jenis_sidang === 'sempro' ? 'Seminar Proposal' : 'Sidang Munaqasyah') . ' yang berstatus diajukan.');
                return redirect(route('akademik.risalah-ilmiah-render') . '#tab-sidang-munaqasyah');
            }

            $pengujiPool = $request->dosen_penguji_ids;
            shuffle($pengujiPool);
            $totalPenguji = count($pengujiPool);

            $durasiMenit = (int) $request->durasi_menit;
            $currentStart = \Carbon\Carbon::parse($request->tanggal_sidang . ' ' . $request->jam_mulai_gelombang);

            $count = 0;
            $romawiBulan = [1=>'I',2=>'II',3=>'III',4=>'IV',5=>'V',6=>'VI',7=>'VII',8=>'VIII',9=>'IX',10=>'X',11=>'XI',12=>'XII'][(int)date('n')];

            foreach ($sidangList as $index => $sidang) {
                $jamMulai = $currentStart->format('H:i');
                $currentStart->addMinutes($durasiMenit);
                $jamSelesai = $currentStart->format('H:i');

                // Jeda istirahat 5 menit antar sesi jika diperlukan
                $currentStart->addMinutes(5);

                // Algoritma Seleksi Penguji: Jangan sampai Dospem menjadi penguji dirinya sendiri jika ada alternatif penguji lain
                $candidatePenguji = $pengujiPool[$index % $totalPenguji];
                $dospem1 = $sidang->tugasAkhir->pembimbing_1_id ?? null;
                $dospem2 = $sidang->tugasAkhir->pembimbing_2_id ?? null;

                if ($totalPenguji > 1 && ($candidatePenguji == $dospem1 || $candidatePenguji == $dospem2)) {
                    foreach ($pengujiPool as $alt) {
                        if ($alt != $dospem1 && $alt != $dospem2) {
                            $candidatePenguji = $alt;
                            break;
                        }
                    }
                }

                $token = $sidang->berita_acara_token ?? Str::random(40);
                $nomorBa = $sidang->berita_acara_nomor ?? ('BA-' . ($sidang->jenis_sidang === 'sempro' ? 'SMP' : 'MNQ') . '/' . date('Y') . '/' . $romawiBulan . '/' . str_pad($sidang->id, 4, '0', STR_PAD_LEFT));

                // Pimpinan Majelis Sidang Munaqasyah
                $ketuaId = null;
                $sekretarisId = null;
                if ($request->jenis_sidang === 'munaqasyah') {
                    $ketuaId = ($request->ketua_sidang_mode === 'custom' && $request->ketua_sidang_custom_id)
                        ? $request->ketua_sidang_custom_id
                        : $dospem1;

                    $sekretarisId = ($request->sekretaris_sidang_mode === 'custom' && $request->sekretaris_sidang_custom_id)
                        ? $request->sekretaris_sidang_custom_id
                        : ($dospem2 ?: $dospem1);
                }

                $sidang->update([
                    'tanggal_sidang' => $request->tanggal_sidang,
                    'jam_mulai' => $jamMulai,
                    'jam_selesai' => $jamSelesai,
                    'ruang_id' => $request->ruang_id,
                    'ruangan_nama' => $request->ruangan_nama,
                    'ketua_sidang_id' => $ketuaId,
                    'sekretaris_sidang_id' => $sekretarisId,
                    'penguji_1_id' => $candidatePenguji,
                    'berita_acara_nomor' => $nomorBa,
                    'berita_acara_token' => $token,
                    'status' => 'dijadwalkan',
                ]);

                $count++;
            }

            Alert::success('Jadwal Gelombang Berhasil!', "Sebanyak {$count} mahasantri berhasil dijadwalkan secara bergiliran dengan penguji acak independen.");
            return redirect(route('akademik.risalah-ilmiah-render') . '#tab-sidang-munaqasyah');

        } catch (\Exception $e) {
            Alert::error('Gagal Penjadwalan Massal', 'Terjadi kesalahan: ' . $e->getMessage());
            return redirect(route('akademik.risalah-ilmiah-render') . '#tab-sidang-munaqasyah');
        }
    }

    /**
     * Ekspor Dokumen Jadwal Sidang / Sempro (PDF)
     */
    public function exportJadwalPdf(Request $request)
    {
        $jenis = $request->query('jenis', 'sempro'); // sempro atau munaqasyah
        $tanggal = $request->query('tanggal'); // opsional filter tanggal

        $query = SidangMunaqasyah::where('jenis_sidang', $jenis)
            ->whereIn('status', ['dijadwalkan', 'berlangsung', 'lulus', 'lulus_revisi'])
            ->with([
                'tugasAkhir.mahasiswa.programStudi',
                'tugasAkhir.pembimbing1',
                'tugasAkhir.pembimbing2',
                'ruang',
                'penguji1',
                'penguji2',
                'ketuaSidang',
                'sekretarisSidang'
            ]);

        if ($tanggal) {
            $query->whereDate('tanggal_sidang', $tanggal);
        }

        $sidangs = $query->orderBy('tanggal_sidang')->orderBy('jam_mulai')->get();
        $webs = WebSetting::getSettings();

        $pdf = Pdf::loadView('master.akademik.pdf-jadwal-sidang-gelombang', [
            'sidangs' => $sidangs,
            'jenis' => $jenis,
            'tanggal' => $tanggal,
            'webs' => $webs,
        ])->setPaper('a4', 'landscape');

        $fileName = 'Jadwal_' . ucfirst($jenis) . '_' . date('d_m_Y') . '.pdf';
        return $pdf->stream($fileName);
    }

    /**
     * Selesaikan Sidang & Cetak Kelulusan
     */
    public function selesaikanSidang(Request $request, $id)
    {
        $sidang = SidangMunaqasyah::with('tugasAkhir')->findOrFail($id);

        $request->validate([
            'status' => 'required|in:lulus,lulus_revisi,mengulang,batal',
            'catatan_sidang' => 'nullable|string',
            'batas_waktu_revisi' => 'nullable|date',
        ]);

        $sidang->update([
            'status' => $request->status,
            'catatan_sidang' => $request->catatan_sidang,
            'batas_waktu_revisi' => $request->batas_waktu_revisi,
        ]);

        // Jika Sidang Munaqasyah dan Lulus:
        if ($sidang->jenis_sidang === 'munaqasyah' && in_array($request->status, ['lulus', 'lulus_revisi'])) {
            $graduationDate = $request->graduation_date ? $request->graduation_date : now();
            $sidang->tugasAkhir->update([
                'status' => 'lulus',
                'tanggal_lulus' => $graduationDate,
                'nilai_akhir_angka' => $sidang->nilai_rata_rata,
            ]);

            // Jika BAAK mencentang opsi tetapkan mahasantri sebagai ALUMNI resmi
            if ($request->has('set_alumni') && $request->set_alumni == '1') {
                $mhs = $sidang->tugasAkhir->mahasiswa;
                if ($mhs) {
                    $mhs->update([
                        'type' => 3, // Alumni
                        'graduated_at' => $graduationDate,
                        'graduation_note' => $request->graduation_note ?? ('Lulus Sidang Munaqasyah: ' . ($sidang->tugasAkhir->judul ?? '')),
                        'graduated_by' => \Illuminate\Support\Facades\Auth::id(),
                        'updated_by' => \Illuminate\Support\Facades\Auth::id(),
                    ]);
                }
            }
        }

        Alert::success('Sidang Diselesaikan', 'Status hasil ' . $sidang->jenis_label . ' berhasil disimpan' . ($request->has('set_alumni') && $request->set_alumni == '1' ? ' dan status mahasantri resmi dialihkan menjadi ALUMNI.' : '.'));
        return redirect(route('akademik.risalah-ilmiah-render') . '#tab-sidang-munaqasyah');
    }

    /**
     * Cetak Berita Acara Sidang Munaqasyah Resmi (PDF + QR Code)
     */
    public function cetakBeritaAcara($id)
    {
        $sidang = SidangMunaqasyah::with([
            'tugasAkhir.mahasiswa.programStudi',
            'tugasAkhir.pembimbing1',
            'tugasAkhir.pembimbing2',
            'ruang',
            'ketuaSidang',
            'sekretarisSidang',
            'penguji1',
            'penguji2',
            'penilaians.dosen'
        ])->findOrFail($id);

        $webs = WebSetting::getSettings();

        // Generate QR Code verifikasi publik
        $qrCodeData = null;
        if ($sidang->berita_acara_token) {
            $verifyUrl = route('verifikasi-surat.show', $sidang->berita_acara_token);
            $qrCodeData = QrCodeService::generateBase64($verifyUrl, 4);
        }

        $pdf = Pdf::loadView('master.akademik.pdf-berita-acara-munaqasyah', [
            'sidang' => $sidang,
            'webs' => $webs,
            'qrCodeData' => $qrCodeData,
        ])->setPaper('a4', 'portrait');

        $fileName = 'Berita_Acara_Munaqasyah_' . ($sidang->tugasAkhir->mahasiswa->numb_nim ?? 'santri') . '.pdf';
        return $pdf->stream($fileName);
    }

    /**
     * Perbarui Batas Minimal SKS untuk Pengajuan Risalah Ilmiah
     */
    public function updateMinSks(Request $request)
    {
        $request->validate([
            'min_sks_risalah' => 'required|integer|min:0|max:250',
        ]);

        $webs = WebSetting::getSettings();
        if ($webs) {
            $webs->update([
                'min_sks_risalah' => (int) $request->min_sks_risalah,
            ]);
            \Illuminate\Support\Facades\Cache::forget('app_web_settings');
        }

        Alert::success('Berhasil Disimpan', 'Batas syarat minimal kelulusan SKS risalah ilmiah berhasil diubah menjadi ' . $request->min_sks_risalah . ' SKS.');
        return back();
    }
}
