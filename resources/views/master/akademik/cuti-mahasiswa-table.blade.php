<div class="table-responsive">
    <table class="table table-vcenter card-table table-hover">
        <thead>
            <tr>
                <th width="40">No</th>
                <th>Status & No. SK</th>
                <th>Mahasantri</th>
                <th>Semester / TA</th>
                <th>Kategori & Alasan</th>
                <th>Tgl Pengajuan</th>
                <th class="text-center" width="160">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cutis as $index => $item)
                <tr>
                    <td class="text-muted">{{ $cutis->firstItem() + $index }}</td>
                    <td>
                        <div class="mb-1">
                            @if($item->status === 'pending')
                                <span class="badge bg-warning-lt px-2 py-1">⏳ Menunggu Verifikasi</span>
                            @elseif($item->status === 'disetujui')
                                <span class="badge bg-success-lt px-2 py-1">✓ Disetujui</span>
                            @elseif($item->status === 'ditolak')
                                <span class="badge bg-danger-lt px-2 py-1">✕ Ditolak</span>
                            @elseif($item->status === 'dibatalkan')
                                <span class="badge bg-secondary-lt px-2 py-1">Dibatalkan Mahasiswa</span>
                            @endif
                        </div>
                        @if($item->nomor_surat)
                            <span class="badge bg-blue-lt font-monospace px-2 py-1" style="font-size: 0.775rem;">
                                {{ $item->nomor_surat }}
                            </span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex py-1 align-items-center">
                            <span class="avatar avatar-sm me-2 rounded-circle" style="background-image: url({{ ($item->mahasiswa && $item->mahasiswa->photo) ? $item->mahasiswa->photo : asset('storage/images/profile/default.jpg') }})"></span>
                            <div class="flex-fill">
                                <div class="font-weight-medium fw-bold">{{ $item->mahasiswa->name ?? 'Mahasiswa Telah Dihapus' }}</div>
                                <div class="text-muted small">
                                    NIM: {{ $item->mahasiswa->numb_nim ?? '-' }} &bull; {{ $item->mahasiswa->programStudi->title ?? ($item->mahasiswa->programStudi->name ?? '-') }}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-azure-lt">Semester {{ $item->semester }}</span>
                        <div class="text-muted small mt-1">{{ $item->tahunAkademik->name ?? '-' }}</div>
                    </td>
                    <td>
                        <div class="fw-semibold text-truncate" style="max-width: 220px;" title="{{ $item->kategori_alasan }}">
                            {{ $item->kategori_alasan }}
                        </div>
                        <div class="text-muted small text-truncate" style="max-width: 220px;" title="{{ $item->alasan }}">
                            {{ $item->alasan }}
                        </div>
                        @if($item->file_pendukung)
                            <div class="mt-1">
                                <a href="{{ asset('storage/' . $item->file_pendukung) }}" target="_blank" class="badge bg-light text-primary border text-decoration-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline me-1" width="12" height="12" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4" /><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" /></svg>
                                    Berkas Pendukung
                                </a>
                            </div>
                        @endif
                        @if($item->catatan_admin)
                            <div class="text-danger small mt-1" style="font-size: 0.775rem;">
                                <em>Catatan: {{ $item->catatan_admin }}</em>
                            </div>
                        @endif
                    </td>
                    <td class="text-muted small">
                        <div>Diajukan: {{ $item->created_at->format('d/m/Y') }}</div>
                        @if($item->approved_at)
                            <div class="text-success" style="font-size: 0.75rem;">
                                Diproses: {{ \Carbon\Carbon::parse($item->approved_at)->format('d/m/Y') }}
                            </div>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="btn-group">
                            @if($item->status === 'pending')
                                <!-- Tombol Setujui -->
                                <button type="button" class="btn btn-sm btn-outline-success btn-approve-cuti" 
                                        data-id="{{ $item->id }}" 
                                        data-nama="{{ $item->mahasiswa->name ?? 'Mahasantri' }}" 
                                        data-nim="{{ $item->mahasiswa->numb_nim ?? '-' }}" 
                                        data-semester="{{ $item->semester }}"
                                        data-alasan="{{ $item->alasan }}"
                                        title="Setujui Cuti">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 12l5 5l10 -10" />
                                    </svg>
                                    <span class="d-none d-md-inline ms-1">Setujui</span>
                                </button>

                                <!-- Tombol Tolak -->
                                <button type="button" class="btn btn-sm btn-outline-danger btn-reject-cuti" 
                                        data-id="{{ $item->id }}" 
                                        data-nama="{{ $item->mahasiswa->name ?? 'Mahasantri' }}" 
                                        title="Tolak Cuti">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M18 6l-12 12" /><path d="M6 6l12 12" />
                                    </svg>
                                    <span class="d-none d-md-inline ms-1">Tolak</span>
                                </button>
                            @elseif($item->status === 'disetujui')
                                <a href="{{ route('akademik.cuti-mahasiswa-download', $item->id) }}" target="_blank" class="btn btn-sm btn-outline-success" title="Download SK Cuti PDF">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                        <polyline points="7 11 12 16 17 11" />
                                        <line x1="12" y1="4" x2="12" y2="16" />
                                    </svg>
                                    <span class="d-none d-md-inline ms-1">SK PDF</span>
                                </a>
                                @if($item->verification_url)
                                    <a href="{{ $item->verification_url }}" target="_blank" class="btn btn-sm btn-outline-primary" title="Cek Verifikasi QR">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M10 14a3.5 3.5 0 0 0 5 0l4 -4a3.5 3.5 0 0 0 -5 -5l-.5 .5" />
                                            <path d="M14 10a3.5 3.5 0 0 0 -5 0l-4 4a3.5 3.5 0 0 0 5 5l.5 -.5" />
                                        </svg>
                                    </a>
                                @endif
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-muted mb-2 opacity-50" width="36" height="36" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9" /><line x1="9" y1="12" x2="15" y2="12" />
                        </svg>
                        <div class="fw-medium">Tidak ada permohonan cuti yang sesuai dengan kriteria filter</div>
                        <div class="small text-muted mt-1">Coba ubah status atau kata kunci pencarian Anda</div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($cutis->hasPages())
    <div class="card-footer d-flex align-items-center justify-content-between">
        <p class="m-0 text-muted">Menampilkan {{ $cutis->firstItem() }} sampai {{ $cutis->lastItem() }} dari {{ $cutis->total() }} entri</p>
        <div class="cuti-pagination-wrapper">
            {{ $cutis->links() }}
        </div>
    </div>
@endif
