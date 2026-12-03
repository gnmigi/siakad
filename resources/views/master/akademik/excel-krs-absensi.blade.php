<table>
    <thead>
        <tr>
            <th colspan="18" style="text-align: center; font-weight: bold; font-size: 14px;">Absen Perkuliahan MahaSantri Ma'had Aly Al Baladul Amin</th>
        </tr>
        <tr>
            <th colspan="18" style="text-align: center; font-weight: bold; font-size: 12px;">Tahun Ajaran {{ $tahunAkademikName }}</th>
        </tr>
        <tr>
            <th colspan="3" style="font-weight: bold;">Nama Dosen:</th>
            <th colspan="15" style="text-align: left;"></th>
        </tr>
        <tr>
            <th colspan="3" style="font-weight: bold;">Mata Kuliah:</th>
            <th colspan="15" style="text-align: left;"></th>
        </tr>
        <tr>
            <th colspan="3" style="font-weight: bold;">Kelas:</th>
            <th colspan="15" style="text-align: left;">{{ $kelasName }}@if(!empty($semester) && $semester !== 'all') (Semester Aktif {{ $semester }})@endif</th>
        </tr>
        <tr>
            <th colspan="18"></th>
        </tr>
        <tr>
            <th style="border: 1px solid #000; font-weight: bold; text-align: center; background-color: #d9d9d9;">No</th>
            <th style="border: 1px solid #000; font-weight: bold; text-align: center; background-color: #d9d9d9;">Nama Mahasantri</th>
            <th style="border: 1px solid #000; font-weight: bold; text-align: center; background-color: #d9d9d9;">NIM</th>
            @for($i = 1; $i <= 14; $i++)
            <th style="border: 1px solid #000; font-weight: bold; text-align: center; background-color: #d9d9d9;">{{ $i }}</th>
            @endfor
            <th style="border: 1px solid #000; font-weight: bold; text-align: center; background-color: #d9d9d9;">% Hadir</th>
        </tr>
    </thead>
    <tbody>
        @php $no = 1; @endphp
        @forelse($students as $mhs)
        <tr>
            <td style="border: 1px solid #000; text-align: center;">{{ $no++ }}</td>
            <td style="border: 1px solid #000;">{{ $mhs->name }}</td>
            <td style="border: 1px solid #000; text-align: center;">{{ $mhs->nim }}</td>
            @for($i = 1; $i <= 14; $i++)
            <td style="border: 1px solid #000; text-align: center;"></td>
            @endfor
            <td style="border: 1px solid #000; text-align: center;">100%</td>
        </tr>
        @empty
        <tr>
            <td colspan="18" style="border: 1px solid #000; text-align: center;">Tidak ada data mahasiswa di kelas ini.</td>
        </tr>
        @endforelse
    </tbody>
</table>
