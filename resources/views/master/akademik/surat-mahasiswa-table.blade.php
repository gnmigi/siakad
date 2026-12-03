<div class="table-responsive">
    <table class="table table-vcenter card-table table-hover">
        <thead>
            <tr>
                <th width="40">No</th>
                <th>Nomor Surat</th>
                <th>Mahasiswa</th>
                <th>Jenis & Keperluan</th>
                <th>Semester / TA</th>
                <th>Tgl Terbit</th>
                <th>Unduhan</th>
                <th class="text-center" width="130">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($surats as $index => $item)
                <tr>
                    <td class="text-muted">{{ $surats->firstItem() + $index }}</td>
                    <td>
                        <span class="badge bg-blue-lt font-monospace px-2 py-1 surat-nomor-badge">{{ $item->nomor_surat }}</span>
                    </td>
                    <td>
                        <div class="d-flex py-1 align-items-center">
                            <span class="avatar avatar-sm me-2 rounded-circle" style="background-image: url({{ ($item->mahasiswa && $item->mahasiswa->photo) ? $item->mahasiswa->photo : asset('storage/images/profile/default.jpg') }})"></span>
                            <div class="flex-fill">
                                <div class="font-weight-medium surat-student-name fw-bold">{{ $item->mahasiswa->name ?? 'Mahasiswa Telah Dihapus' }}</div>
                                <div class="text-muted small">NIM: {{ $item->mahasiswa->numb_nim ?? '-' }} &bull; {{ $item->mahasiswa->programStudi->title ?? ($item->mahasiswa->programStudi->name ?? '-') }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="fw-bold text-success">{{ $item->jenis_surat_label }}</div>
                        <div class="text-muted small">{{ $item->keperluan ?? '-' }}</div>
                    </td>
                    <td>
                        <span class="badge bg-blue-lt">Sem. {{ $item->semester }}</span>
                        <div class="text-muted small mt-1">{{ $item->tahunAkademik->name ?? '-' }}</div>
                    </td>
                    <td class="text-muted small">
                        {{ $item->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td>
                        <span class="badge bg-secondary-lt">{{ $item->download_count }}x</span>
                    </td>
                    <td class="text-center">
                        <div class="btn-group">
                            <a href="{{ route('akademik.surat-mahasiswa-download', $item->id) }}" class="btn btn-sm btn-outline-success" title="Download PDF">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                    <polyline points="7 11 12 16 17 11" />
                                    <line x1="12" y1="4" x2="12" y2="16" />
                                </svg>
                            </a>
                            <a href="{{ $item->verification_url }}" target="_blank" class="btn btn-sm btn-outline-primary" title="Halaman Verifikasi Publik">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10 14a3.5 3.5 0 0 0 5 0l4 -4a3.5 3.5 0 0 0 -5 -5l-.5 .5" />
                                    <path d="M14 10a3.5 3.5 0 0 0 -5 0l-4 4a3.5 3.5 0 0 0 5 5l.5 -.5" />
                                </svg>
                            </a>
                            <form action="{{ route('akademik.surat-mahasiswa-delete', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus arsip surat ini?');" style="display: inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Arsip">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="4" y1="7" x2="20" y2="7" />
                                        <line x1="10" y1="11" x2="10" y2="17" />
                                        <line x1="14" y1="11" x2="14" y2="17" />
                                        <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                        <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-muted mb-2 opacity-50" width="36" height="36" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                            <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                            <line x1="9" y1="14" x2="15" y2="14" />
                        </svg>
                        <div class="fw-medium">Tidak ada dokumen surat yang sesuai dengan filter</div>
                        <div class="small text-muted mt-1">Coba ubah kriteria filter atau kata kunci pencarian Anda</div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($surats->hasPages())
    <div class="card-footer d-flex align-items-center justify-content-between">
        <p class="m-0 text-muted">Menampilkan {{ $surats->firstItem() }} sampai {{ $surats->lastItem() }} dari {{ $surats->total() }} entri</p>
        <div class="surat-pagination-wrapper">
            {{ $surats->links() }}
        </div>
    </div>
@endif
