<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Akademik\SuratMahasiswa;
use App\Models\Pengaturan\WebSetting;

class PublicSuratController extends Controller
{
    /**
     * Halaman verifikasi publik keaslian dokumen via QR Code
     */
    public function verify($token)
    {
        $surat = SuratMahasiswa::with(['mahasiswa.programStudi', 'tahunAkademik'])
            ->where('token', $token)
            ->first();

        $cuti = null;
        if (!$surat) {
            $cuti = \App\Models\Akademik\PengajuanCuti::with(['mahasiswa.programStudi', 'tahunAkademik', 'approver'])
                ->where('token', $token)
                ->where('status', 'disetujui')
                ->first();
        }

        $webs = WebSetting::getSettings();

        return view('public.verifikasi-surat', compact('surat', 'cuti', 'webs', 'token'));
    }
}
