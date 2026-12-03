<?php

namespace App\Http\Controllers\Private\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Akademik\TugasAkhir;
use App\Models\Akademik\BimbinganTugasAkhir;
use App\Models\Akademik\SidangMunaqasyah;
use App\Models\Akademik\PenilaianSidangMunaqasyah;
use App\Models\Akademik\ProgramStudi;
use App\Models\Dosen;
use App\Models\Pengaturan\WebSetting;
use RealRashid\SweetAlert\Facades\Alert;

class RisalahDosenController extends Controller
{
    private function getAuthenticatedDosen()
    {
        return Auth::guard('dosen')->user();
    }

    /**
     * 1. Halaman Perwalian DPA (Rekomendasi Judul Santri Asuhan)
     */
    public function indexPerwalian(Request $request)
    {
        $dosen = $this->getAuthenticatedDosen();
        if (!$dosen) {
            return redirect()->route('signin-render');
        }

        $webs = WebSetting::getSettings();

        // Ambil santri perwalian dari dosen ini yang memiliki pengajuan risalah
        $santriIds = $dosen->mahasiswaBimbingan()->pluck('id');
        $usulanJudul = TugasAkhir::whereIn('mahasiswa_id', $santriIds)
            ->with(['mahasiswa.programStudi', 'tahunAkademik'])
            ->latest('id')
            ->get();

        $data = [
            'webs' => $webs,
            'menus' => 'Perwalian',
            'pages' => 'Rekomendasi Judul Risalah',
            'dosen' => $dosen,
            'user' => $dosen,
            'usulanJudul' => $usulanJudul,
        ];

        return view('central.backpage.dosen.dosen-perwalian-risalah-index', $data);
    }

    /**
     * DPA Memberikan Rekomendasi (ACC DPA)
     */
    public function accDpa(Request $request, $id)
    {
        $dosen = $this->getAuthenticatedDosen();
        $tugasAkhir = TugasAkhir::with('mahasiswa')->findOrFail($id);

        // Validasi bahwa santri memang anak asuh DPA ini
        if ($tugasAkhir->mahasiswa->dosen_penasehat_id != $dosen->id) {
            Alert::error('Akses Ditolak', 'Mahasantri ini bukan merupakan anak asuh perwalian Anda.');
            return back();
        }

        $request->validate([
            'status_acc' => 'required|in:setuju,tolak',
            'catatan' => 'nullable|string|max:500',
        ]);

        if ($request->status_acc === 'setuju') {
            $tugasAkhir->update([
                'acc_dpa' => true,
                'acc_dpa_at' => now(),
                'acc_dpa_catatan' => $request->catatan,
            ]);

            // Cek apakah dengan ACC ini syarat 2-tier (DPA + Fakultas) sudah lengkap
            if ($tugasAkhir->acc_fakultas) {
                $tugasAkhir->update(['status' => 'disetujui']);
            }

            Alert::success('Rekomendasi Disimpan', 'Persetujuan usulan judul santri berhasil diberikan.');
        } else {
            $tugasAkhir->update([
                'acc_dpa' => false,
                'status' => 'ditolak',
                'catatan_verifikasi' => 'Catatan DPA: ' . $request->catatan,
            ]);
            Alert::warning('Usulan Ditolak', 'Usulan judul telah ditolak dengan catatan evaluasi.');
        }

        // Kirim notifikasi in-app ke mahasantri
        try {
            \App\Models\InAppNotification::create([
                'user_id' => $tugasAkhir->mahasiswa_id,
                'user_type' => 'App\Models\Mahasantri',
                'target_role' => 'mahasiswa',
                'type' => 'risalah_acc_dpa',
                'title' => $request->status_acc === 'setuju' ? 'Judul Disetujui Dosen Penasehat' : 'Catatan Dosen Penasehat pada Judul',
                'message' => $request->status_acc === 'setuju'
                    ? 'Ustadz ' . $dosen->name . ' (DPA) telah menyetujui usulan judul: "' . \Illuminate\Support\Str::limit($tugasAkhir->judul, 70) . '".'
                    : 'Ustadz ' . $dosen->name . ' (DPA) memberikan catatan: ' . ($request->catatan ?: 'Harap periksa kembali usulan judul Anda.'),
                'url' => route('mahasiswa.tugas-akhir.index'),
                'icon' => $request->status_acc === 'setuju' ? 'ti ti-circle-check' : 'ti ti-alert-triangle',
                'color' => $request->status_acc === 'setuju' ? 'green' : 'orange',
                'data' => [
                    'tugas_akhir_id' => $tugasAkhir->id,
                ],
            ]);
        } catch (\Exception $e) {}

        return back();
    }

    /**
     * 2. Halaman Bimbingan Risalah (Khusus Dosen Pembimbing 1 & 2)
     */
    public function indexBimbingan(Request $request)
    {
        $dosen = $this->getAuthenticatedDosen();
        if (!$dosen) {
            return redirect()->route('signin-render');
        }

        $webs = WebSetting::getSettings();

        // Ambil santri yang dibimbing oleh dosen ini (baik sebagai Pembimbing 1 maupun Pembimbing 2)
        $santriBimbingan = TugasAkhir::where(function ($q) use ($dosen) {
            $q->where('pembimbing_1_id', $dosen->id)
              ->orWhere('pembimbing_2_id', $dosen->id);
        })
        ->with(['mahasiswa.programStudi', 'bimbingans' => function ($q) use ($dosen) {
            $q->where('dosen_id', $dosen->id)->latest('tanggal_bimbingan');
        }])
        ->latest('id')
        ->get();

        $data = [
            'webs' => $webs,
            'menus' => 'Bimbingan',
            'pages' => 'Bimbingan Risalah Ilmiah',
            'dosen' => $dosen,
            'user' => $dosen,
            'santriBimbingan' => $santriBimbingan,
        ];

        return view('central.backpage.dosen.dosen-bimbingan-risalah-index', $data);
    }

    /**
     * Respon Logbook Konsultasi Santri oleh Dospem
     */
    public function responLogbook(Request $request, $id)
    {
        $dosen = $this->getAuthenticatedDosen();
        $bimbingan = BimbinganTugasAkhir::where('dosen_id', $dosen->id)->findOrFail($id);

        $request->validate([
            'status' => 'required|in:disetujui,revisi',
            'catatan_dosen' => 'required|string|min:5',
            'berkas_koreksi' => 'nullable|file|mimes:pdf,doc,docx|max:15360',
        ]);

        $berkasPath = $bimbingan->berkas_koreksi_dosen;
        if ($request->hasFile('berkas_koreksi')) {
            $file = $request->file('berkas_koreksi');
            $fileName = 'koreksi_dosen_' . $dosen->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $berkasPath = $file->storeAs('uploads/risalah/koreksi_dosen', $fileName, 'public');
        }

        $bimbingan->update([
            'status' => $request->status,
            'catatan_dosen' => trim($request->catatan_dosen),
            'berkas_koreksi_dosen' => $berkasPath,
        ]);

        // Kirim notifikasi in-app ke mahasantri atas respon dospem
        try {
            $ta = $bimbingan->tugasAkhir;
            if ($ta && $ta->mahasiswa_id) {
                \App\Models\InAppNotification::create([
                    'user_id' => $ta->mahasiswa_id,
                    'user_type' => 'App\Models\Mahasantri',
                    'target_role' => 'mahasiswa',
                    'type' => 'risalah_bimbingan_respon',
                    'title' => 'Respon Konsultasi Risalah dari Pembimbing',
                    'message' => 'Ustadz ' . $dosen->name . ' telah meninjau bimbingan tahap ' . $bimbingan->tahap . ' (' . ucfirst($request->status) . ').',
                    'url' => route('mahasiswa.tugas-akhir.index'),
                    'icon' => $request->status === 'disetujui' ? 'ti ti-message-check' : 'ti ti-message-dots',
                    'color' => $request->status === 'disetujui' ? 'green' : 'orange',
                    'data' => [
                        'bimbingan_id' => $bimbingan->id,
                        'tugas_akhir_id' => $ta->id,
                    ],
                ]);
            }
        } catch (\Exception $e) {}

        Alert::success('Respon Tersimpan', 'Catatan bimbingan dan koreksi naskah berhasil dikirim ke santri.');
        return back();
    }

    /**
     * Dospem Memberikan ACC Maju Sidang (Sempro / Munaqasyah)
     */
    public function accMajuSidang(Request $request, $id)
    {
        $dosen = $this->getAuthenticatedDosen();
        $tugasAkhir = TugasAkhir::findOrFail($id);

        $request->validate([
            'jenis_sidang' => 'required|in:sempro,munaqasyah',
        ]);

        $isPembimbing1 = $tugasAkhir->pembimbing_1_id == $dosen->id;
        $isPembimbing2 = $tugasAkhir->pembimbing_2_id == $dosen->id;

        if (!$isPembimbing1 && !$isPembimbing2) {
            Alert::error('Akses Ditolak', 'Anda bukan dosen pembimbing dari naskah risalah ini.');
            return back();
        }

        if ($request->jenis_sidang === 'sempro') {
            if ($isPembimbing1) $tugasAkhir->acc_sempro_pembimbing_1 = true;
            if ($isPembimbing2) $tugasAkhir->acc_sempro_pembimbing_2 = true;
            $tugasAkhir->save();
            Alert::success('ACC Sempro Diberikan', 'Rekomendasi maju Seminar Proposal berhasil dicatat.');
        } else {
            if ($isPembimbing1) $tugasAkhir->acc_munaqasyah_pembimbing_1 = true;
            if ($isPembimbing2) $tugasAkhir->acc_munaqasyah_pembimbing_2 = true;
            $tugasAkhir->save();
            Alert::success('ACC Munaqasyah Diberikan', 'Rekomendasi maju Sidang Munaqasyah Akhir berhasil dicatat.');
        }

        return back();
    }

    /**
     * 3. Halaman Manajemen Risalah Prodi (Khusus Dosen yang Menjabat Kaprodi)
     */
    public function indexKaprodi(Request $request)
    {
        $dosen = $this->getAuthenticatedDosen();
        if (!$dosen || !$dosen->is_kaprodi) {
            Alert::error('Akses Ditolak', 'Menu ini hanya dapat diakses oleh Dosen yang menjabat sebagai Ketua Program Studi.');
            return redirect()->route('dosen.dashboard-render');
        }

        $webs = WebSetting::getSettings();
        $prodi = $dosen->programStudiKaprodi;

        // Ambil mahasiswa di prodi ini
        $santriProdiIds = $prodi ? \App\Models\Mahasantri::where('prodi_id', $prodi->id)->pluck('id') : collect();

        $risalahProdi = TugasAkhir::whereIn('mahasiswa_id', $santriProdiIds)
            ->with(['mahasiswa', 'tahunAkademik', 'pembimbing1', 'pembimbing2'])
            ->latest('id')
            ->get();

        // Daftar seluruh dosen aktif untuk plotting pembimbing
        $dosens = Dosen::where('type', 1)->orderBy('name')->get();

        $data = [
            'webs' => $webs,
            'menus' => 'Kaprodi',
            'pages' => 'Manajemen Risalah Prodi',
            'dosen' => $dosen,
            'user' => $dosen,
            'prodi' => $prodi,
            'risalahProdi' => $risalahProdi,
            'dosens' => $dosens,
        ];

        return view('central.backpage.dosen.dosen-kaprodi-risalah-index', $data);
    }

    /**
     * Kaprodi Mengesahkan Judul & Menetapkan Plot Dospem 1 & 2
     */
    public function accDanPlotKaprodi(Request $request, $id)
    {
        $dosen = $this->getAuthenticatedDosen();
        if (!$dosen || !$dosen->is_kaprodi) {
            Alert::error('Akses Ditolak', 'Anda tidak memiliki hak akses Kaprodi.');
            return back();
        }

        $tugasAkhir = TugasAkhir::with('mahasiswa')->findOrFail($id);
        $prodi = $dosen->programStudiKaprodi;

        if (!$prodi || !$tugasAkhir->mahasiswa || (int) $tugasAkhir->mahasiswa->prodi_id !== (int) $prodi->id) {
            Alert::error('Akses Ditolak', 'Risalah ini bukan berasal dari Program Studi yang Anda pimpin.');
            return back();
        }

        $request->validate([
            'status_acc' => 'required|in:setuju,tolak',
            'pembimbing_1_id' => 'required_if:status_acc,setuju|nullable|exists:dosens,id',
            'pembimbing_2_id' => 'nullable|different:pembimbing_1_id|exists:dosens,id',
            'catatan' => 'nullable|string|max:500',
        ], [
            'pembimbing_1_id.required_if' => 'Dosen Pembimbing I (Materi) wajib dipilih jika judul disetujui.',
            'pembimbing_2_id.different' => 'Dosen Pembimbing II tidak boleh sama dengan Dosen Pembimbing I.',
        ]);

        if ($request->status_acc === 'setuju') {
            $tugasAkhir->update([
                'acc_kaprodi' => true,
                'acc_kaprodi_at' => now(),
                'acc_kaprodi_by' => $dosen->id,
                'acc_kaprodi_catatan' => $request->catatan,
                'pembimbing_1_id' => $request->pembimbing_1_id,
                'pembimbing_2_id' => $request->pembimbing_2_id,
                'status' => 'disetujui',
            ]);

            Alert::success('Pengesahan Berhasil', 'Judul risalah resmi disahkan dan Dosen Pembimbing berhasil ditetapkan.');
        } else {
            $tugasAkhir->update([
                'acc_kaprodi' => false,
                'status' => 'ditolak',
                'catatan_verifikasi' => 'Catatan Kaprodi: ' . $request->catatan,
            ]);
            Alert::warning('Usulan Ditolak', 'Usulan judul ditolak oleh Kaprodi.');
        }

        return back();
    }

    /**
     * 4. Halaman Dewan Penguji Munaqasyah
     */
    public function indexPenguji(Request $request)
    {
        $dosen = $this->getAuthenticatedDosen();
        if (!$dosen) {
            return redirect()->route('signin-render');
        }

        $webs = WebSetting::getSettings();

        // Ambil sidang di mana dosen ini bertugas sebagai Ketua, Sekretaris, Penguji 1, atau Penguji 2
        $jadwalSidang = SidangMunaqasyah::where(function ($q) use ($dosen) {
            $q->where('ketua_sidang_id', $dosen->id)
              ->orWhere('sekretaris_sidang_id', $dosen->id)
              ->orWhere('penguji_1_id', $dosen->id)
              ->orWhere('penguji_2_id', $dosen->id);
        })
        ->with(['tugasAkhir.mahasiswa.programStudi', 'ruang', 'penilaians' => function ($q) use ($dosen) {
            $q->where('dosen_id', $dosen->id);
        }])
        ->orderBy('tanggal_sidang', 'desc')
        ->get();

        $data = [
            'webs' => $webs,
            'menus' => 'Sidang Munaqasyah',
            'pages' => 'Dewan Penguji Munaqasyah',
            'dosen' => $dosen,
            'user' => $dosen,
            'jadwalSidang' => $jadwalSidang,
        ];

        return view('central.backpage.dosen.dosen-penguji-munaqasyah-index', $data);
    }

    /**
     * Simpan Nilai Rubrik Dewan Penguji Munaqasyah
     */
    public function simpanNilaiPenguji(Request $request, $sidang_id)
    {
        $dosen = $this->getAuthenticatedDosen();
        $sidang = SidangMunaqasyah::with('tugasAkhir')->findOrFail($sidang_id);

        $request->validate([
            'nilai_metodologi' => 'required|numeric|min:0|max:100',
            'nilai_penguasaan_materi' => 'required|numeric|min:0|max:100',
            'nilai_penyajian_bahasa' => 'required|numeric|min:0|max:100',
            'nilai_adab_sikap' => 'required|numeric|min:0|max:100',
            'catatan_revisi' => 'nullable|string',
        ]);

        // Tentukan peran dosen pada sidang ini
        $peran = null;
        if ($sidang->ketua_sidang_id == $dosen->id) $peran = 'ketua';
        elseif ($sidang->sekretaris_sidang_id == $dosen->id) $peran = 'sekretaris';
        elseif ($sidang->penguji_1_id == $dosen->id) $peran = 'penguji_1';
        elseif ($sidang->penguji_2_id == $dosen->id) $peran = 'penguji_2';

        if (!$peran) {
            Alert::error('Akses Ditolak', 'Anda tidak terdaftar sebagai anggota dewan penguji pada sidang munaqasyah ini.');
            return back();
        }

        $penilaian = PenilaianSidangMunaqasyah::firstOrNew([
            'sidang_id' => $sidang->id,
            'dosen_id' => $dosen->id,
        ]);

        $penilaian->peran = $peran;
        $penilaian->nilai_metodologi = $request->nilai_metodologi;
        $penilaian->nilai_penguasaan_materi = $request->nilai_penguasaan_materi;
        $penilaian->nilai_penyajian_bahasa = $request->nilai_penyajian_bahasa;
        $penilaian->nilai_adab_sikap = $request->nilai_adab_sikap;
        $penilaian->catatan_revisi = $request->catatan_revisi;
        $penilaian->is_locked = true;
        $penilaian->submitted_at = now();
        $penilaian->hitungNilaiTotal();
        $penilaian->save();

        // Hitung rata-rata nilai sidang jika seluruh dewan penguji sudah input
        $totalNilaiSidang = PenilaianSidangMunaqasyah::where('sidang_id', $sidang->id)->avg('nilai_total');
        $sidang->update(['nilai_rata_rata' => round($totalNilaiSidang, 2)]);

        Alert::success('Nilai Tersimpan', 'Lembar penilaian munaqasyah berhasil disimpan dan dikunci.');
        return back();
    }
}
