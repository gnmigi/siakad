<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;

class KrsRekapAbsensiExport implements WithMultipleSheets
{
    use Exportable;

    protected $sheetsData;
    protected $tahunAkademikName;

    public function __construct(array $sheetsData, string $tahunAkademikName)
    {
        $this->sheetsData = $sheetsData;
        $this->tahunAkademikName = $tahunAkademikName;
    }

    public function sheets(): array
    {
        $sheets = [];
        foreach ($this->sheetsData as $item) {
            $sheets[] = new KrsRekapAbsensiSheetExport(
                $item['kelasName'],
                $item['semester'],
                $item['students'],
                $this->tahunAkademikName
            );
        }
        return $sheets;
    }
}

class KrsRekapAbsensiSheetExport implements FromView, WithTitle, WithColumnWidths
{
    protected $kelasName;
    protected $semester;
    protected $students;
    protected $tahunAkademikName;

    public function __construct($kelasName, $semester, $students, $tahunAkademikName)
    {
        $this->kelasName = $kelasName;
        $this->semester = $semester;
        $this->students = $students;
        $this->tahunAkademikName = $tahunAkademikName;
    }

    public function view(): View
    {
        return view('master.akademik.excel-krs-absensi', [
            'kelasName' => $this->kelasName,
            'semester' => $this->semester,
            'students' => $this->students,
            'tahunAkademikName' => $this->tahunAkademikName,
        ]);
    }

    public function title(): string
    {
        $clean = str_replace(['*', ':', '/', '\\', '?', '[', ']'], '', $this->kelasName);
        return substr(trim($clean), 0, 31) ?: 'Kelas';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,   // No
            'B' => 35,  // Nama Mahasantri
            'C' => 18,  // NIM
            'D' => 4,   // 1
            'E' => 4,   // 2
            'F' => 4,   // 3
            'G' => 4,   // 4
            'H' => 4,   // 5
            'I' => 4,   // 6
            'J' => 4,   // 7
            'K' => 4,   // 8
            'L' => 4,   // 9
            'M' => 4,   // 10
            'N' => 4,   // 11
            'O' => 4,   // 12
            'P' => 4,   // 13
            'Q' => 4,   // 14
            'R' => 10,  // % Hadir
        ];
    }
}
