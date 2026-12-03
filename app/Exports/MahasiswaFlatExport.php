<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class MahasiswaFlatExport implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    protected $mahasiswas;

    public function __construct($mahasiswas)
    {
        $this->mahasiswas = $mahasiswas;
    }

    public function collection()
    {
        return $this->mahasiswas->map(function ($item) {
            $kelasName = 'Tanpa Kelas';
            if ($item->kelas) {
                $jenisKelas = $item->kelas->jenisKelas ? $item->kelas->jenisKelas->name : 'Reguler';
                $kelasName = $item->kelas->name . ' - ' . $jenisKelas;
            }

            return [
                'NIM' => $item->numb_nim ?? '',
                'Nama' => $item->name ?? '',
                'Email' => $item->email ?? '',
                'No Telepon' => $item->phone ?? '',
                'Program Studi' => $item->prodi->name ?? '',
                'Kelas' => $kelasName,
                'Semester' => $item->semester ?? '',
                'Takhasus' => $item->takhasus ?? '',
                'Status' => $this->formatStatus($item),
                'Jenis Kelamin' => $item->bio_gender ?? '',
                'Tempat Lahir' => $item->bio_placebirth ?? '',
                'Tanggal Lahir' => $item->bio_datebirth ? date('Y-m-d', strtotime($item->bio_datebirth)) : '',
                'Agama' => $item->bio_religion ?? '',
                'Kewarganegaraan' => $item->bio_nationality ?? '',
                'No KTP/NIK' => $item->numb_ktp ?? '',
                'No KK' => $item->numb_kk ?? '',
                'NISN' => $item->numb_nisn ?? '',
                'Alamat KTP' => $item->ktp_addres ?? '',
                'Kota/Kabupaten' => $item->ktp_city ?? '',
                'Provinsi' => $item->ktp_province ?? '',
                'Nama Ayah' => $item->father_name ?? '',
                'No Telepon Ayah' => $item->father_phone ?? '',
                'Pekerjaan Ayah' => $item->father_occupation ?? '',
                'Nama Ibu' => $item->mother_name ?? '',
                'No Telepon Ibu' => $item->mother_phone ?? '',
                'Pekerjaan Ibu' => $item->mother_occupation ?? '',
            ];
        });
    }

    protected function formatStatus($item)
    {
        if (!empty($item->is_terminated)) {
            return 'Terminal';
        }

        $rawType = $item->getRawOriginal('type') ?? $item->raw_type;

        if ($rawType !== null) {
            return match ((int)$rawType) {
                0 => 'Calon Mahasantri',
                1 => 'Aktif',
                2 => 'Non-Aktif / Cuti',
                3 => 'Alumni / Lulus',
                default => 'Aktif',
            };
        }

        $type = $item->type;
        if (is_string($type)) {
            if (stripos($type, 'calon') !== false) return 'Calon Mahasantri';
            if (stripos($type, 'non-aktif') !== false || stripos($type, 'cuti') !== false) return 'Non-Aktif / Cuti';
            if (stripos($type, 'alumni') !== false || stripos($type, 'lulus') !== false) return 'Alumni / Lulus';
            if (stripos($type, 'aktif') !== false) return 'Aktif';
        }

        return match ((int)$type) {
            0 => 'Calon Mahasantri',
            1 => 'Aktif',
            2 => 'Non-Aktif / Cuti',
            3 => 'Alumni / Lulus',
            default => 'Aktif',
        };
    }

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

    public function title(): string
    {
        return 'Data Mahasantri';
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
                    'startColor' => ['argb' => 'FF15803D'], // Emerald Green
                ],
            ],
        ];
    }
}
