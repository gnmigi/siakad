<?php

namespace App\Http\Controllers\Private\Asdos;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Pengaturan\WebSetting;
use App\Models\Akademik\JadwalKuliah;
use App\Models\Akademik\MataKuliah;
use App\Models\Akademik\PertemuanKuliah;
use App\Models\Akademik\AbsensiMahasiswa;
use App\Services\LogAktivitasService;

class AsdosController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = Auth::guard('dosen')->user();
        $data['webs'] = WebSetting::getSettings();
        $data['spref'] = 'asdos.';
        $data['menus'] = "Dashboard";
        $data['pages'] = "Tugas Asisten Dosen";
        $data['academy'] = $data['webs']->school_apps . ' oleh ' . $data['webs']->school_name;

        $hariIndonesia = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];

        $hariIni = $hariIndonesia[date('l')] ?? 'Senin';
        $selectedHari = $request->query('hari', $hariIni);
        $selectedTanggal = $request->query('tanggal', date('Y-m-d'));

        $data['hariIni'] = $hariIni;
        $data['selectedHari'] = $selectedHari;
        $data['selectedTanggal'] = $selectedTanggal;
        $data['hariList'] = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

        // Ambil seluruh jadwal kuliah di hari yang dipilih (Multi-universal / seperti staff)
        $jadwals = JadwalKuliah::with(['mataKuliah.programStudi', 'dosen', 'ruang', 'kelas', 'waktuKuliah'])
            ->where('hari', $selectedHari)
            ->get()
            ->sortBy(function ($j) {
                return $j->waktuKuliah ? $j->waktuKuliah->time_start : '00:00';
            });

        // Cek absensi yang sudah tercatat pada tanggal terpilih
        $pertemuansHariIni = PertemuanKuliah::with('dosen')
            ->where('tanggal', $selectedTanggal)
            ->get();

        $data['jadwals'] = $jadwals;
        $data['pertemuansHariIni'] = $pertemuansHariIni;

        // Statistik Tugas Asdos
        $data['totalJadwalHariIni'] = count($jadwals);
        $data['sudahDiabsenHariIni'] = $jadwals->filter(function ($j) use ($pertemuansHariIni) {
            return $pertemuansHariIni->where('mata_kuliah_id', $j->matkul_id)->isNotEmpty();
        })->count();

        $data['tugasSayaBulanIni'] = PertemuanKuliah::where(function($q) use ($user) {
                $q->where('asdos_id', $user->id)->orWhere('dosen_id', $user->id);
            })
            ->whereMonth('tanggal', date('m'))
            ->whereYear('tanggal', date('Y'))
            ->count();

        $data['totalTugasAll'] = PertemuanKuliah::where(function($q) use ($user) {
                $q->where('asdos_id', $user->id)->orWhere('dosen_id', $user->id);
            })->count();

        return view('central.backpage.asdos.dashboard', $data, compact('user'));
    }

    public function rekapTugas(Request $request)
    {
        $user = Auth::guard('dosen')->user();
        $data['webs'] = WebSetting::getSettings();
        $data['spref'] = 'asdos.';
        $data['menus'] = "Rekap Tugas";
        $data['pages'] = "Rekap Pelaksanaan Tugas Asisten Dosen";
        $data['academy'] = $data['webs']->school_apps . ' oleh ' . $data['webs']->school_name;

        $bulan = $request->query('bulan', date('m'));
        $tahun = $request->query('tahun', date('Y'));

        $query = PertemuanKuliah::with(['mataKuliah.programStudi', 'mataKuliah.dosen1', 'dosen', 'absensi'])
            ->where(function($q) use ($user) {
                $q->where('asdos_id', $user->id)->orWhere('dosen_id', $user->id);
            });

        if ($bulan && $bulan !== 'all') {
            $query->whereMonth('tanggal', $bulan);
        }
        if ($tahun && $tahun !== 'all') {
            $query->whereYear('tanggal', $tahun);
        }

        // Hitung akumulasi dari seluruh data di periode terpilih (tidak terpotong pagination)
        $allTugas = (clone $query)->get();
        $data['totalSesi'] = $allTugas->count();
        $data['totalHadir'] = AbsensiMahasiswa::whereIn('pertemuan_id', $allTugas->pluck('id'))
            ->where('status', 'Hadir')
            ->count();
        $data['totalMatkul'] = $allTugas->pluck('mata_kuliah_id')->unique()->count();

        // Paginate untuk tampilan tabel web (default 10 data per halaman)
        $perPage = (int) $request->query('per_page', 10);
        $tugasList = $query->orderBy('tanggal', 'desc')->orderBy('pertemuan_ke', 'desc')->paginate($perPage)->withQueryString();

        $data['tugasList'] = $tugasList;
        $data['bulan'] = $bulan;
        $data['tahun'] = $tahun;

        return view('central.backpage.asdos.rekap-tugas', $data, compact('user'));
    }

    public function printRekapTugas(Request $request)
    {
        $user = Auth::guard('dosen')->user();
        $webs = WebSetting::getSettings();
        $data['webs'] = $webs;
        $data['user'] = $user;

        $bulan = $request->query('bulan', date('m'));
        $tahun = $request->query('tahun', date('Y'));

        $query = PertemuanKuliah::with(['mataKuliah.programStudi', 'mataKuliah.dosen1', 'dosen', 'absensi'])
            ->where(function($q) use ($user) {
                $q->where('asdos_id', $user->id)->orWhere('dosen_id', $user->id);
            });

        if ($bulan && $bulan !== 'all') {
            $query->whereMonth('tanggal', $bulan);
        }
        if ($tahun && $tahun !== 'all') {
            $query->whereYear('tanggal', $tahun);
        }

        // Ambil semua tugas untuk dicetak (tanpa limit pagination)
        $tugasList = $query->orderBy('tanggal', 'asc')->orderBy('pertemuan_ke', 'asc')->get();

        $data['tugasList'] = $tugasList;
        $data['bulan'] = $bulan;
        $data['tahun'] = $tahun;

        $namaBulan = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
            '04' => 'April', '05' => 'Mei', '06' => 'Juni',
            '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
            '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];
        $data['namaBulan'] = $namaBulan;

        if ($bulan === 'all') {
            $data['periodeText'] = 'Semua Bulan - Tahun ' . $tahun;
        } else {
            $data['periodeText'] = ($namaBulan[str_pad($bulan, 2, '0', STR_PAD_LEFT)] ?? $bulan) . ' ' . $tahun;
        }

        $data['totalSesi'] = $tugasList->count();
        $data['totalHadir'] = AbsensiMahasiswa::whereIn('pertemuan_id', $tugasList->pluck('id'))
            ->where('status', 'Hadir')
            ->count();
        $data['totalMatkul'] = $tugasList->pluck('mata_kuliah_id')->unique()->count();

        return view('central.backpage.asdos.rekap-tugas-print', $data);
    }

    /**
     * Edit cepat detail sesi pertemuan (tanggal, metode, pertemuan ke, materi) dari rekap tugas Asdos.
     */
    public function updatePertemuan(Request $request, $id)
    {
        $user = Auth::guard('dosen')->user();

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'pertemuan_ke' => 'required|integer|min:1|max:14',
            'metode' => 'required|in:Offline,Online,Tugas',
            'materi' => 'nullable|string|max:500',
        ], [
            'tanggal.required' => 'Tanggal pertemuan wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'pertemuan_ke.required' => 'Pertemuan ke wajib dipilih.',
            'pertemuan_ke.min' => 'Pertemuan minimal 1.',
            'pertemuan_ke.max' => 'Pertemuan maksimal 14.',
            'metode.required' => 'Metode pertemuan wajib dipilih.',
            'metode.in' => 'Metode pertemuan tidak valid.',
            'materi.max' => 'Topik / materi maksimal 500 karakter.',
        ]);

        $pertemuan = PertemuanKuliah::with('mataKuliah')
            ->where('id', $id)
            ->where(function ($q) use ($user) {
                $q->where('asdos_id', $user->id)
                  ->orWhere('dosen_id', $user->id);
            })
            ->firstOrFail();

        $newPertemuanKe = (int) $validated['pertemuan_ke'];
        $cleanKelompok = explode(' (', (string) ($pertemuan->kelompok ?? ''))[0];

        if ($newPertemuanKe !== (int) $pertemuan->pertemuan_ke) {
            $hasConflict = PertemuanKuliah::where('mata_kuliah_id', $pertemuan->mata_kuliah_id)
                ->where('pertemuan_ke', $newPertemuanKe)
                ->where('id', '!=', $pertemuan->id)
                ->where(function ($q) use ($pertemuan, $cleanKelompok) {
                    $q->where('kelompok', $pertemuan->kelompok)
                      ->orWhere('kelompok', 'like', $cleanKelompok . ' %')
                      ->orWhere('kelompok', $cleanKelompok);
                })
                ->exists();

            if ($hasConflict) {
                $message = "Pertemuan ke-{$newPertemuanKe} untuk kelas {$pertemuan->kelompok} sudah tercatat sebelumnya.";
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json(['success' => false, 'message' => $message], 422);
                }
                return back()->withErrors(['pertemuan_ke' => $message]);
            }
        }

        $newData = [
            'tanggal' => date('Y-m-d', strtotime($validated['tanggal'])),
            'pertemuan_ke' => $newPertemuanKe,
            'metode' => $validated['metode'],
            'materi' => isset($validated['materi']) && trim($validated['materi']) !== '' ? trim($validated['materi']) : null,
        ];

        $oldValues = [];
        $newValues = [];
        foreach ($newData as $field => $newVal) {
            $oldVal = $field === 'pertemuan_ke'
                ? (int) $pertemuan->{$field}
                : ($field === 'tanggal' && $pertemuan->{$field} ? date('Y-m-d', strtotime($pertemuan->{$field})) : $pertemuan->{$field});

            if ($oldVal !== $newVal) {
                $oldValues[$field] = $oldVal;
                $newValues[$field] = $newVal;
            }
        }

        if (!empty($newValues)) {
            $pertemuan->update($newValues);
            $mkName = $pertemuan->mataKuliah->name ?? ('MK #' . $pertemuan->mata_kuliah_id);
            $kelasName = $pertemuan->kelompok ?: '-';
            LogAktivitasService::logEntry(
                'update',
                $pertemuan,
                "Edit cepat sesi absensi {$mkName} ({$kelasName}) Pertemuan ke-{$pertemuan->pertemuan_ke}",
                ['old' => $oldValues, 'new' => $newValues]
            );
        }

        $message = 'Detail sesi pertemuan berhasil diperbarui.';
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return back()->with('success', $message);
    }

    /**
     * Batalkan / hapus sesi pertemuan milik Asdos beserta data kehadiran santri dan sinkronisasi nilai.
     */
    public function deletePertemuan(Request $request, $id)
    {
        $user = Auth::guard('dosen')->user();

        $pertemuan = PertemuanKuliah::where('id', $id)
            ->where(function ($q) use ($user) {
                $q->where('asdos_id', $user->id)
                  ->orWhere('dosen_id', $user->id);
            })
            ->firstOrFail();

        $summary = PertemuanKuliah::cancelSessionAndSyncGrades((int) $pertemuan->id);
        $message = "Sesi {$summary['mata_kuliah']} ({$summary['kelompok']}) Pertemuan ke-{$summary['pertemuan_ke']} berhasil dibatalkan.";

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'summary' => $summary,
            ]);
        }

        return back()->with('success', $message);
    }
}

