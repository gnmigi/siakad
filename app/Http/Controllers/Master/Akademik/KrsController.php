<?php

namespace App\Http\Controllers\Master\Akademik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Mahasantri\KrsMahasiswa;
use App\Models\Mahasantri\KrsDetailMahasiswa;
use App\Models\Pengaturan\WebSetting;
use App\Models\Mahasantri;
use App\Models\Akademik\TahunAkademik;
use App\Models\Akademik\Kelas;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use RealRashid\SweetAlert\Facades\Alert;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Exports\KrsRekapAbsensiExport;
use Maatwebsite\Excel\Facades\Excel;

class KrsController extends Controller
{
    public function index()
    {
        $data['webs'] = WebSetting::getSettings();
        $data['user'] = Auth::user();
        $data['pages'] = "KRS Mahasantri";
        $data['menus'] = "Kartu Rencana Studi";
        $data['academy'] = $data['webs']->school_apps . ' oleh ' . $data['webs']->school_name;
        $user = Auth::user();
        $prefix = ($user && !empty($user->prefix)) 
            ? str_replace('.', '', $user->prefix) 
            : 'web-admin';
        $data['spref'] = $prefix . '.';

        // Get all KRS with mahasiswa data
        $krsData = KrsMahasiswa::with(['mahasiswa.prodi', 'tahunAkademik', 'details'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Group by status for better organization
        $data['krsSubmitted'] = $krsData->where('status', 'submitted');
        $data['krsApproved'] = $krsData->where('status', 'approved');
        $data['krsRejected'] = $krsData->where('status', 'rejected');
        $data['krsDraft'] = $krsData->where('status', 'draft');
        $data['krsAll'] = $krsData;

        // Statistics
        $data['totalKrs'] = $krsData->count();
        $data['pendingApproval'] = $krsData->where('status', 'submitted')->count();
        $data['approved'] = $krsData->where('status', 'approved')->count();
        $data['rejected'] = $krsData->where('status', 'rejected')->count();
        $data['draft'] = $krsData->where('status', 'draft')->count();

        // Data pendukung untuk filter export absensi kelas
        $data['kelasList'] = Kelas::orderBy('name')->get();
        $data['tahunAkademikList'] = TahunAkademik::orderBy('id', 'desc')->get();
        $data['activeTahunAkademik'] = TahunAkademik::getActive() 
            ?? TahunAkademik::latest()->first();

        return view('master.akademik.krs-index', $data);
    }

    public function show($id)
    {
        $data['webs'] = WebSetting::getSettings();
        $data['user'] = Auth::user();
        $data['pages'] = "Detail KRS";
        $data['menus'] = "Kartu Rencana Studi";
        $data['academy'] = $data['webs']->school_apps . ' oleh ' . $data['webs']->school_name;
        $user = Auth::user();
        $prefix = ($user && !empty($user->prefix)) 
            ? str_replace('.', '', $user->prefix) 
            : 'web-admin';
        $data['spref'] = $prefix . '.';

        $krs = KrsMahasiswa::with(['mahasiswa.prodi', 'tahunAkademik', 'details.mataKuliah.dosen1', 'approvedBy', 'rejectedBy'])
            ->findOrFail($id);

        $data['krs'] = $krs;

        return view('master.akademik.krs-show', $data);
    }

    public function approve($id)
    {
        try {
            $krs = KrsMahasiswa::findOrFail($id);

            if ($krs->status !== 'submitted') {
                Alert::error('Error', 'KRS tidak dapat disetujui. Status harus submitted.');
                return redirect()->back();
            }

            $krs->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now()
            ]);

            try {
                app(\App\Services\NotificationService::class)->notifyStudentKrsApproved($krs);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('KRS Approved InApp Notification Failed: ' . $e->getMessage());
            }

            Alert::success('Berhasil', 'KRS berhasil disetujui.');
            return redirect()->back();
        } catch (\Exception $e) {
            Alert::error('Error', 'Terjadi kesalahan: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    public function reject($id, Request $request)
    {
        try {
            $request->validate([
                'rejection_reason' => 'required|string|max:500'
            ]);

            $krs = KrsMahasiswa::findOrFail($id);

            if ($krs->status !== 'submitted') {
                Alert::error('Error', 'KRS tidak dapat ditolak. Status harus submitted.');
                return redirect()->back();
            }

            $krs->update([
                'status' => 'rejected',
                'rejected_by' => Auth::id(),
                'rejected_at' => now(),
                'rejection_reason' => $request->rejection_reason
            ]);

            try {
                app(\App\Services\NotificationService::class)->notifyStudentKrsRejected($krs, $request->rejection_reason);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('KRS Rejected InApp Notification Failed: ' . $e->getMessage());
            }

            Alert::success('Berhasil', 'KRS berhasil ditolak.');
            return redirect()->back();
        } catch (\Exception $e) {
            Alert::error('Error', 'Terjadi kesalahan: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    public function bulkApprove(Request $request)
    {
        $request->validate([
            'krs_ids' => 'required|array',
            'krs_ids.*' => 'exists:krs_mahasiswa,id'
        ]);

        $approvedCount = 0;
        foreach ($request->krs_ids as $krsId) {
            $krs = KrsMahasiswa::find($krsId);
            if ($krs && $krs->status === 'submitted') {
                $krs->update([
                    'status' => 'approved',
                    'approved_by' => Auth::id(),
                    'approved_at' => now()
                ]);
                try {
                    app(\App\Services\NotificationService::class)->notifyStudentKrsApproved($krs);
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Bulk KRS Approved InApp Notification Failed: ' . $e->getMessage());
                }
                $approvedCount++;
            }
        }

        Alert::success('Berhasil', "Berhasil menyetujui {$approvedCount} KRS.");
        return redirect()->back();
    }

    public function reopen($id)
    {
        $krs = KrsMahasiswa::findOrFail($id);

        if ($krs->status !== 'rejected') {
            Alert::error('Error', 'Hanya KRS yang ditolak yang dapat dibuka kembali.');
            return redirect()->back();
        }

        $krs->update([
            'status' => 'draft',
            'rejected_by' => null,
            'rejected_at' => null,
            'rejection_reason' => null,
            'reopened_by' => Auth::id(),
            'reopened_at' => now()
        ]);

        Alert::success('Berhasil', 'KRS berhasil dibuka kembali. Mahasantri dapat mengajukan ulang.');
        return redirect()->back();
    }

    public function remindDraft($id, Request $request)
    {
        try {
            $krs = KrsMahasiswa::with(['mahasiswa.prodi', 'details'])->findOrFail($id);

            if ($krs->status !== 'draft') {
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Hanya KRS berstatus draft yang dapat diingatkan.'], 422);
                }
                Alert::error('Error', 'Hanya KRS berstatus draft yang dapat diingatkan.');
                return redirect()->back();
            }

            $mhs = $krs->mahasiswa;
            if (!$mhs) {
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Data mahasantri tidak ditemukan.'], 404);
                }
                Alert::error('Error', 'Data mahasantri tidak ditemukan.');
                return redirect()->back();
            }

            $totalSks = $krs->details->sum('sks');
            $totalMk = $krs->details->count();
            $webs = WebSetting::getSettings();

            // 1. In-App Notification
            try {
                \App\Models\InAppNotification::create([
                    'user_id' => $mhs->id,
                    'user_type' => get_class($mhs),
                    'target_role' => 'mahasiswa',
                    'type' => 'krs_reminder',
                    'title' => 'Peringatan: Segera Ajukan KRS Semester ' . $krs->semester,
                    'message' => "KRS Anda untuk Semester {$krs->semester} ({$totalSks} SKS, {$totalMk} Mata Kuliah) saat ini masih berstatus Draft. Mohon segera klik 'Ajukan KRS' di portal agar dapat disetujui Dosen Penasehat / Bagian Akademik.",
                    'url' => route('mahasiswa.krs.index'),
                    'icon' => 'fas fa-file-signature',
                    'color' => 'warning',
                    'data' => [
                        'krs_id' => $krs->id,
                        'semester' => $krs->semester,
                        'total_sks' => $totalSks,
                        'total_mk' => $totalMk
                    ]
                ]);
            } catch (\Exception $ne) {
                Log::warning('In-App Notification Draft KRS reminder error: ' . $ne->getMessage());
            }

            // 2. Email Notification (if email is set and valid)
            $emailSent = false;
            if (!empty($mhs->email) && filter_var($mhs->email, FILTER_VALIDATE_EMAIL)) {
                try {
                    $subject = "[SIAKAD] Pengingat Pengajuan KRS Semester {$krs->semester} - {$mhs->name}";
                    $krsUrl = route('mahasiswa.krs.index');
                    $htmlContent = view('emails.krs-draft-reminder', [
                        'mahasiswa' => $mhs,
                        'krs' => $krs,
                        'totalSks' => $totalSks,
                        'totalMk' => $totalMk,
                        'webs' => $webs,
                        'krsUrl' => $krsUrl
                    ])->render();

                    Mail::send([], [], function ($message) use ($mhs, $subject, $htmlContent) {
                        $message->to($mhs->email, $mhs->name)
                                ->subject($subject)
                                ->html($htmlContent);
                    });
                    $emailSent = true;
                } catch (\Exception $me) {
                    Log::warning("Gagal mengirim email pengingat KRS ke {$mhs->email}: " . $me->getMessage());
                }
            }

            $infoMsg = "Pengingat berhasil dikirim ke portal {$mhs->name}";
            if ($emailSent) {
                $infoMsg .= " dan ke email ({$mhs->email}).";
            } else if (!empty($mhs->email)) {
                $infoMsg .= ". (Email santri terdaftar namun gagal dikirim/sedang antre).";
            } else {
                $infoMsg .= ". (Santri belum mengatur email di profilnya).";
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $infoMsg,
                    'email_sent' => $emailSent
                ]);
            }

            Alert::success('Berhasil', $infoMsg);
            return redirect()->back();

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
            }
            Alert::error('Error', 'Terjadi kesalahan: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    public function bulkRemindDraft(Request $request)
    {
        try {
            $draftKrsList = KrsMahasiswa::with(['mahasiswa', 'details'])
                ->where('status', 'draft')
                ->whereHas('details')
                ->get();

            if ($draftKrsList->isEmpty()) {
                $msg = 'Tidak ada KRS draft dengan mata kuliah yang perlu diingatkan.';
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'message' => $msg], 422);
                }
                Alert::info('Informasi', $msg);
                return redirect()->back();
            }

            $webs = WebSetting::getSettings();
            $notifCount = 0;
            $emailCount = 0;

            foreach ($draftKrsList as $krs) {
                $mhs = $krs->mahasiswa;
                if (!$mhs) continue;

                $totalSks = $krs->details->sum('sks');
                $totalMk = $krs->details->count();

                // In-App Notification
                try {
                    \App\Models\InAppNotification::create([
                        'user_id' => $mhs->id,
                        'user_type' => get_class($mhs),
                        'target_role' => 'mahasiswa',
                        'type' => 'krs_reminder',
                        'title' => 'Peringatan: Segera Ajukan KRS Semester ' . $krs->semester,
                        'message' => "KRS Anda untuk Semester {$krs->semester} ({$totalSks} SKS, {$totalMk} Mata Kuliah) masih tersimpan sebagai Draft. Mohon segera klik 'Ajukan KRS' di portal agar dapat disetujui Dosen Penasehat / Bagian Akademik.",
                        'url' => route('mahasiswa.krs.index'),
                        'icon' => 'fas fa-file-signature',
                        'color' => 'warning',
                        'data' => [
                            'krs_id' => $krs->id,
                            'semester' => $krs->semester,
                            'total_sks' => $totalSks,
                            'total_mk' => $totalMk
                        ]
                    ]);
                    $notifCount++;
                } catch (\Exception $ne) {}

                // Email
                if (!empty($mhs->email) && filter_var($mhs->email, FILTER_VALIDATE_EMAIL)) {
                    try {
                        $subject = "[SIAKAD] Pengingat Pengajuan KRS Semester {$krs->semester} - {$mhs->name}";
                        $krsUrl = route('mahasiswa.krs.index');
                        $htmlContent = view('emails.krs-draft-reminder', [
                            'mahasiswa' => $mhs,
                            'krs' => $krs,
                            'totalSks' => $totalSks,
                            'totalMk' => $totalMk,
                            'webs' => $webs,
                            'krsUrl' => $krsUrl
                        ])->render();

                        Mail::send([], [], function ($message) use ($mhs, $subject, $htmlContent) {
                            $message->to($mhs->email, $mhs->name)
                                    ->subject($subject)
                                    ->html($htmlContent);
                        });
                        $emailCount++;
                    } catch (\Exception $me) {}
                }
            }

            $summary = "Pengingat berhasil dikirim ke {$notifCount} mahasantri di portal";
            if ($emailCount > 0) {
                $summary .= " dan {$emailCount} mahasantri via email.";
            } else {
                $summary .= ".";
            }

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => $summary]);
            }

            Alert::success('Berhasil', $summary);
            return redirect()->back();

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
            }
            Alert::error('Error', 'Terjadi kesalahan: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    public function forceSubmit($id, Request $request)
    {
        try {
            $krs = KrsMahasiswa::with(['mahasiswa', 'details'])->findOrFail($id);

            if ($krs->status !== 'draft') {
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Hanya KRS berstatus draft yang dapat diajukan.'], 422);
                }
                Alert::error('Error', 'Hanya KRS berstatus draft yang dapat diajukan.');
                return redirect()->back();
            }

            $krs->update([
                'status' => 'submitted',
                'submitted_at' => now()
            ]);

            try {
                app(\App\Services\NotificationService::class)->notifyAdminKrsSubmitted($krs);
            } catch (\Exception $e) {}

            $msg = "KRS {$krs->mahasiswa->name} (Semester {$krs->semester}) berhasil diajukan (status kini Menunggu Persetujuan).";

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => $msg]);
            }

            Alert::success('Berhasil', $msg);
            return redirect()->back();

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
            }
            Alert::error('Error', 'Terjadi kesalahan: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    public function bulkSubmitDraft(Request $request)
    {
        try {
            $query = KrsMahasiswa::where('status', 'draft')->whereHas('details');
            if ($request->has('krs_ids') && is_array($request->krs_ids) && count($request->krs_ids) > 0) {
                $query->whereIn('id', $request->krs_ids);
            }

            $drafts = $query->get();
            if ($drafts->isEmpty()) {
                $msg = 'Tidak ada KRS draft yang dapat diajukan.';
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'message' => $msg], 422);
                }
                Alert::info('Informasi', $msg);
                return redirect()->back();
            }

            $count = 0;
            foreach ($drafts as $krs) {
                $krs->update([
                    'status' => 'submitted',
                    'submitted_at' => now()
                ]);
                $count++;
            }

            $msg = "Berhasil mengajukan {$count} KRS mahasantri dari Draft ke Menunggu Persetujuan.";

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => $msg]);
            }

            Alert::success('Berhasil', $msg);
            return redirect()->back();

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
            }
            Alert::error('Error', 'Terjadi kesalahan: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    public function export(Request $request)
    {
        $type = $request->query('type', 'all');

        // Pastikan relasi details dan mataKuliah di-load agar bisa ditarik datanya
        $krsData = KrsMahasiswa::with(['mahasiswa.prodi', 'mahasiswa.kelas', 'tahunAkademik', 'approvedBy', 'details.mataKuliah'])
            ->orderBy('created_at', 'desc')
            ->get();

        if ($krsData->isEmpty()) {
            Alert::warning('Peringatan', 'Tidak ada data KRS untuk diexport.');
            return redirect()->back();
        }

        $sheets = new \Rap2hpoutre\FastExcel\SheetCollection();

        // =========================================================================
        // 1. LOGIKA RINGKASAN: PER KELAS ATAU PER SEMESTER
        // =========================================================================
        if ($type === 'kelas' || $type === 'semester') {
            
            // Pisahkan ke dalam tab-tab sheet
            $groupedData = $krsData->groupBy(function($krs) use ($type) {
                if ($type === 'kelas') return $krs->mahasiswa->kelas->name ?? 'Tanpa Kelas';
                return 'Semester ' . ($krs->semester ?? $krs->mahasiswa->semester ?? 'Unknown');
            });

            foreach ($groupedData as $groupName => $data) {
                // Di dalam sheet tersebut, kumpulkan data per Mahasiswa (Biar Ringkas)
                $summaryPerStudent = $data->groupBy('mahasiswa_id')->map(function($studentKrs) {
                    $mhs = $studentKrs->first()->mahasiswa;
                    
                    // Hitung rekap status KRS anak ini
                    $totalKrs = $studentKrs->count();
                    $acc = $studentKrs->where('status', 'approved')->count();
                    $submitted = $studentKrs->where('status', 'submitted')->count();
                    $draft = $studentKrs->where('status', 'draft')->count();
                    $rejected = $studentKrs->where('status', 'rejected')->count();
                    
                    // Hitung total SKS yang VALID (Hanya yang di-Approve)
                    $sksAcc = $studentKrs->where('status', 'approved')->sum('total_sks');

                    return [
                        'NIM' => $mhs->numb_nim ?? $mhs->nim ?? '-',
                        'Nama Mahasantri' => $mhs->name ?? '-',
                        'Program Studi' => $mhs->prodi->name ?? '-',
                        'Total Pengajuan KRS' => $totalKrs . ' Kali',
                        'Rincian Status' => "{$acc} Disetujui, {$submitted} Menunggu, {$draft} Draft, {$rejected} Ditolak",
                        'Total SKS Disetujui' => $sksAcc . ' SKS'
                    ];
                })->values()->toArray(); // Reset index array

                $safeSheetName = substr(str_replace(['*', ':', '/', '\\', '?', '[', ']'], '', $groupName), 0, 31);
                $sheets[$safeSheetName] = $summaryPerStudent;
            }
            
            $fileName = $type === 'kelas' ? 'Ringkasan_KRS_Per_Kelas.xlsx' : 'Ringkasan_KRS_Per_Semester.xlsx';
            return (new FastExcel($sheets))->download($fileName);

        // =========================================================================
        // 2. LOGIKA IDEAL: PER SHEET = 1 KELAS, ISI = DAFTAR MATKUL & TOTAL MHS
        // =========================================================================
        } elseif ($type === 'matkul') {
            
            $summaryData = [];
            
            // HANYA AMBIL YANG VALID (Submitted & Approved) Biar SINKRON dengan Dosen
            foreach ($krsData as $krs) {
                if (in_array($krs->status, ['submitted', 'approved'])) {
                    $kelasName = $krs->mahasiswa->kelas->name ?? 'Tanpa Kelas';
                    
                    foreach ($krs->details as $detail) {
                        if ($detail->mataKuliah) {
                            $matkulName = $detail->mataKuliah->name;
                            
                            // Bikin kunci unik: Kelas + Matkul
                            $key = $kelasName . '_' . $matkulName;
                            
                            if (!isset($summaryData[$key])) {
                                $summaryData[$key] = [
                                    'kelas' => $kelasName,
                                    'matkul' => $matkulName,
                                    'sks' => $detail->sks ?? 0,
                                    'total_mhs' => 0
                                ];
                            }
                            
                            // Tambah hitungan mahasiswanya
                            $summaryData[$key]['total_mhs']++;
                        }
                    }
                }
            }

            // Kelompokkan data yang sudah dihitung berdasarkan KELAS
            $groupedByKelas = collect($summaryData)->groupBy('kelas');
            
            // Siapkan Sheet Collection
            $sheets = new \Rap2hpoutre\FastExcel\SheetCollection();

            foreach ($groupedByKelas as $kelas => $matkuls) {
                
                // Urutkan daftar matkul sesuai abjad di dalam sheet tersebut
                $sortedMatkuls = $matkuls->sortBy('matkul')->values();

                // Format tampilan kolom di Excel
                $formattedData = $sortedMatkuls->map(function($item, $index) {
                    return [
                        'No' => $index + 1,
                        'Mata Kuliah' => $item['matkul'],
                        'Bobot' => $item['sks'] . ' SKS',
                        'Total Mahasantri' => $item['total_mhs'] . ' Orang (KRS Aktif)'
                    ];
                })->toArray();

                // Amankan nama sheet sesuai nama kelas
                $safeSheetName = substr(str_replace(['*', ':', '/', '\\', '?', '[', ']'], '', $kelas), 0, 31);
                
                // Masukkan ke Sheet
                $sheets[$safeSheetName] = $formattedData;
            }

            // Download!
            return (new FastExcel($sheets))->download('Ringkasan_Matkul_Per_Kelas.xlsx');

        // =========================================================================
        // 3. LOGIKA DEFAULT: SEMUA DATA (GLOBAL)
        // =========================================================================
        } else {
            $formatRow = function ($krs) {
                return [
                    'ID KRS' => $krs->id,
                    'Nama Mahasantri' => $krs->mahasiswa->name ?? '-',
                    'NIM' => $krs->mahasiswa->numb_nim ?? $krs->mahasiswa->nim ?? '-',
                    'Kelas' => $krs->mahasiswa->kelas->name ?? 'Tanpa Kelas',
                    'Semester' => 'Semester ' . ($krs->semester ?? $krs->mahasiswa->semester ?? '-'),
                    'Program Studi' => $krs->mahasiswa->prodi->name ?? '-',
                    'Tahun Akademik' => $krs->tahunAkademik->name ?? '-',
                    'Total SKS' => $krs->total_sks ?? 0,
                    'Status' => strtoupper($krs->status),
                    'Tanggal Submit' => $krs->created_at ? $krs->created_at->format('d/m/Y H:i') : '-',
                    'Disetujui Oleh' => $krs->approvedBy->name ?? '-'
                ];
            };
            return (new FastExcel($krsData))->download('Data_KRS_Mahasantri_Global.xlsx', $formatRow);
        }
    }

    /**
     * Export rekap KRS untuk absensi kelas (Strict by Semester & Kelas - Hanya KRS Terkini)
     */
    public function exportAbsensi(Request $request)
    {
        $semester = $request->query('semester', 'all');
        $tahunAkademikId = $request->query('tahun_akademik_id');
        $kelasId = $request->query('kelas_id', 'all');
        $statusFilter = $request->query('status_krs', 'approved_submitted');
        $format = $request->query('format', 'presensi_16'); // 'presensi_16' atau 'daftar_peserta'

        $allowedStatuses = $statusFilter === 'approved_only' 
            ? ['approved'] 
            : ['approved', 'submitted'];

        // =========================================================================
        // KUNCI UTAMA (STRICT LATEST KRS PER MAHASISWA):
        // Ambil ID KRS TERAKHIR (MAX id) untuk setiap mahasiswa agar riwayat 
        // semester lama (misal sem 1-4) TIDAK PERNAH ikut ke rekap semester 5.
        // =========================================================================
        $subQuery = DB::table('krs_mahasiswa')
            ->select(DB::raw('MAX(id) as id'))
            ->whereIn('status', $allowedStatuses);

        if (!empty($tahunAkademikId) && $tahunAkademikId !== 'all') {
            $subQuery->where('tahun_akademik_id', $tahunAkademikId);
        }

        if (!empty($semester) && $semester !== 'all') {
            // Jika memilih semester spesifik (misal semester 5), hanya ambil KRS di semester tersebut
            $subQuery->where('semester', (int) $semester);
        }

        // Group by mahasiswa_id agar setiap mahasiswa HANYA muncul 1 kali
        $subQuery->groupBy('mahasiswa_id');
        $krsIds = $subQuery->pluck('id');

        if ($krsIds->isEmpty()) {
            Alert::warning('Peringatan', 'Tidak ditemukan data pengisian KRS yang sesuai dengan filter yang dipilih.');
            return redirect()->back();
        }

        // Ambil data KRS lengkap dengan relasi
        $krsList = KrsMahasiswa::whereIn('id', $krsIds)
            ->with(['mahasiswa.prodi', 'mahasiswa.kelas', 'tahunAkademik', 'details.mataKuliah'])
            ->get();

        // Filter kelas jika dipilih spesifik
        if (!empty($kelasId) && $kelasId !== 'all') {
            $krsList = $krsList->filter(function($krs) use ($kelasId) {
                return $krs->mahasiswa && (string)$krs->mahasiswa->kelas_id === (string)$kelasId;
            });
        }

        if ($krsList->isEmpty()) {
            Alert::warning('Peringatan', 'Tidak ada mahasiswa pada kelas yang dipilih untuk kriteria KRS ini.');
            return redirect()->back();
        }

        // Kelompokkan data per Kelas untuk dijadikan Multi-Sheet (1 Sheet per Kelas)
        $groupedByKelas = $krsList->groupBy(function($krs) {
            return $krs->mahasiswa && $krs->mahasiswa->kelas 
                ? $krs->mahasiswa->kelas->name 
                : 'Tanpa Kelas';
        });

        // Dapatkan nama Tahun Akademik untuk Kop Excel
        $takaName = '2026/2027';
        if (!empty($tahunAkademikId) && $tahunAkademikId !== 'all') {
            $taka = TahunAkademik::find($tahunAkademikId);
            if ($taka) {
                $takaName = $taka->name;
            }
        } else {
            $activeTaka = TahunAkademik::where('status', 'Aktif')->first() ?? TahunAkademik::latest()->first();
            if ($activeTaka) {
                $takaName = $activeTaka->name;
            }
        }

        // FORMAT 1: FORMAT RESMI LEMBAR ABSENSI KAMPUS (14 PERTEMUAN) MENGGUNAKAN TEMPLATE BLADE EXCEL
        if ($format === 'presensi_14' || $format === 'presensi_16') {
            $sheetsData = [];
            foreach ($groupedByKelas as $kelasName => $items) {
                // Urutkan mahasiswa di dalam kelas: berdasarkan NIM / Nama
                $sortedItems = $items->sortBy(function($krs) {
                    $mhs = $krs->mahasiswa;
                    return $mhs->numb_nim ?? ($mhs->nim ?? '9999999999');
                })->values();

                $students = $sortedItems->map(function($krs) {
                    $mhs = $krs->mahasiswa;
                    return (object)[
                        'name' => $mhs->name ?? '-',
                        'nim' => $mhs->numb_nim ?? ($mhs->nim ?? '-'),
                        'semester' => $krs->semester ?? ($mhs->semester ?? '-'),
                    ];
                });

                $sheetsData[] = [
                    'kelasName' => $kelasName,
                    'semester' => $semester,
                    'students' => $students,
                ];
            }

            $semSuffix = (!empty($semester) && $semester !== 'all') ? '_Semester_' . $semester : '_Terkini';
            $fileName = 'Absen_Perkuliahan_KRS' . $semSuffix . '_' . date('Ymd_His') . '.xlsx';

            return Excel::download(
                new KrsRekapAbsensiExport($sheetsData, $takaName),
                $fileName
            );
        }

        // FORMAT 2: DAFTAR PESERTA KELAS SEDERHANA (FASTEXCEL)
        $sheets = new \Rap2hpoutre\FastExcel\SheetCollection();
        $usedSheetNames = [];

        foreach ($groupedByKelas as $kelasName => $items) {
            $sortedItems = $items->sortBy(function($krs) {
                $mhs = $krs->mahasiswa;
                $sem = str_pad($krs->semester ?? ($mhs->semester ?? 0), 2, '0', STR_PAD_LEFT);
                $nim = $mhs->numb_nim ?? ($mhs->nim ?? '9999999999');
                return $sem . '_' . $nim;
            })->values();

            $sheetRows = [];
            foreach ($sortedItems as $index => $krs) {
                $mhs = $krs->mahasiswa;
                $gender = '-';
                if (!empty($mhs->bio_gender)) {
                    $gender = in_array(strtolower($mhs->bio_gender), ['perempuan', 'p', 'female', 'wanita']) ? 'P' : 'L';
                }

                $sheetRows[] = [
                    'No' => $index + 1,
                    'NIM' => $mhs->numb_nim ?? ($mhs->nim ?? '-'),
                    'Nama Mahasantri' => $mhs->name ?? '-',
                    'L/P' => $gender,
                    'Program Studi' => $mhs->prodi->name ?? '-',
                    'Kelas' => $kelasName,
                    'Semester KRS' => 'Semester ' . ($krs->semester ?? ($mhs->semester ?? '-')),
                    'Total SKS' => ($krs->total_sks ?? 0) . ' SKS',
                    'Status KRS' => strtoupper($krs->status),
                    'Tanggal Pengisian' => $krs->created_at ? $krs->created_at->format('d/m/Y') : '-',
                    'Tahun Akademik' => $krs->tahunAkademik->name ?? '-'
                ];
            }

            $cleanName = substr(trim(str_replace(['*', ':', '/', '\\', '?', '[', ']'], '', $kelasName)), 0, 28);
            if (empty($cleanName)) {
                $cleanName = 'Kelas';
            }

            $uniqueName = $cleanName;
            $counter = 1;
            while (in_array(strtolower($uniqueName), $usedSheetNames)) {
                $uniqueName = substr($cleanName, 0, 25) . '_' . $counter;
                $counter++;
            }
            $usedSheetNames[] = strtolower($uniqueName);

            $sheets[$uniqueName] = $sheetRows;
        }

        $semSuffix = (!empty($semester) && $semester !== 'all') ? '_Semester_' . $semester : '_Terkini';
        $fileName = 'Rekap_Peserta_KRS' . $semSuffix . '_' . date('Ymd_His') . '.xlsx';

        return (new FastExcel($sheets))->download($fileName);
    }

    /**
     * Kunci atau Buka Pengisian KRS untuk Mahasantri
     */
    public function toggleLock(Request $request)
    {
        try {
            $webs = WebSetting::getSettings();
            if (!$webs) {
                $webs = new WebSetting();
            }

            $currentLock = (bool) $webs->krs_locked;
            $newLockState = $request->has('lock_status') ? filter_var($request->lock_status, FILTER_VALIDATE_BOOLEAN) : !$currentLock;
            
            $webs->krs_locked = $newLockState;
            if ($newLockState) {
                $webs->krs_lock_message = $request->input('lock_message', 'Silahkan tunggu sampai pemberitahuan bisa isi KRS.');
                $webs->krs_locked_at = now();
                $webs->krs_locked_by = Auth::id();

                $lockAll = $request->has('lock_all_semesters') ? filter_var($request->lock_all_semesters, FILTER_VALIDATE_BOOLEAN) : false;
                $inputSemesters = $request->input('locked_semesters', []);

                if ($lockAll || empty($inputSemesters)) {
                    $webs->krs_locked_semesters = []; // empty array means all semesters
                } else {
                    $webs->krs_locked_semesters = array_values(array_filter(array_map('intval', (array) $inputSemesters)));
                }
            } else {
                $webs->krs_locked_semesters = null;
            }
            $webs->save();

            // Clear cache
            \Illuminate\Support\Facades\Cache::forget('app_web_settings');

            $semesterLabel = $newLockState ? ' (' . $webs->getLockedSemestersLabel() . ')' : '';
            $statusText = $newLockState ? "dikunci{$semesterLabel}" : 'dibuka';
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Pengisian KRS berhasil {$statusText}.",
                    'is_locked' => $newLockState,
                    'locked_semesters' => $webs->getLockedSemesters(),
                    'locked_semesters_label' => $webs->getLockedSemestersLabel(),
                    'lock_message' => $webs->krs_lock_message
                ]);
            }

            Alert::success('Berhasil', "Pengisian KRS mahasantri berhasil {$statusText}.");
            return redirect()->back();

        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengubah status kunci KRS: ' . $e->getMessage()
                ], 500);
            }
            Alert::error('Gagal', 'Terjadi kesalahan: ' . $e->getMessage());
            return redirect()->back();
        }
    }
}
