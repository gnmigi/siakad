<?php

namespace App\Exports;

use App\Models\Akademik\ProgramStudi;
use App\Models\Akademik\Kelas;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class MahasiswaTemplateExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function headings(): array
    {
        return [
            'NIM',
            'Nama',
            'Email',
            'No Telepon',
            'Program Studi',
            'Kelas',
            'Semester',
            'Takhasus',
            'Status',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Agama',
            'Kewarganegaraan',
            'No KTP/NIK',
            'No KK',
            'NISN',
            'Alamat KTP',
            'Kota/Kabupaten',
            'Provinsi',
            'Nama Ayah',
            'No Telepon Ayah',
            'Pekerjaan Ayah',
            'Nama Ibu',
            'No Telepon Ibu',
            'Pekerjaan Ibu',
        ];
    }

    public function array(): array
    {
        // Ambil prodi dan kelas pertama yang ada di database agar contohnya valid
        $sampleProdi = ProgramStudi::first()?->name ?? 'Pendidikan Bahasa Arab';
        $sampleKelas = Kelas::first()?->name ?? 'BAS-01 REG A';

        return [
            [
                '202601001',
                'Ahmad Fauzi (Contoh dengan Kelas)',
                'ahmad.fauzi@example.com',
                '081234567890',
                $sampleProdi,
                $sampleKelas,
                1,
                'Bahasa dan Sastra Arab',
                'Aktif',
                'Laki-laki',
                'Surabaya',
                '2005-08-17',
                'Islam',
                'WNI',
                '3578012345670001',
                '3578012345670002',
                '0051234567',
                'Jl. Pesantren No. 10',
                'Kota Surabaya',
                'Jawa Timur',
                'Bambang S.',
                '081298765432',
                'Wiraswasta',
                'Siti Aminah',
                '081298765433',
                'Ibu Rumah Tangga',
            ],
            [
                '202601002',
                'Fatimah Azzahra (Contoh Tanpa Kelas & Email)',
                '', // Boleh dikosongkan, sistem akan generate otomatis
                '085678901234',
                $sampleProdi,
                '', // Boleh dikosongkan jika santri belum dibagi kelas
                1,
                '',
                'Aktif',
                'Perempuan',
                'Malang',
                '2005-11-20',
                'Islam',
                'WNI',
                '',
                '',
                '',
                'Jl. Mawar No. 5',
                'Kota Malang',
                'Jawa Timur',
                'Ahmad H.',
                '085612345678',
                'PNS',
                'Nurul K.',
                '',
                'Guru',
            ],
        ];
    }

    public function title(): string
    {
        return 'Template Mahasantri Baru';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => 'FFFFFFFF'],
                    'size' => 11,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF1E40AF'], // Royal Blue
                ],
            ],
            2 => [
                'font' => ['italic' => true, 'color' => ['argb' => 'FF4B5563']],
            ],
            3 => [
                'font' => ['italic' => true, 'color' => ['argb' => 'FF4B5563']],
            ],
        ];
    }
}
