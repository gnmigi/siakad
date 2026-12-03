@if($risalahList->isEmpty())
    <div class="text-center py-5 text-muted">
        <i class="fas fa-folder-open fa-3x mb-3 text-secondary opacity-50"></i>
        <p class="mb-0">Tidak ditemukan data pengajuan risalah ilmiah sesuai filter.</p>
    </div>
@else
    <div class="table-responsive">
        <table class="table table-vcenter table-hover card-table">
            <thead class="table-light">
                <tr>
                    <th>Mahasantri</th>
                    <th>Judul Risalah</th>
                    <th>Verifikasi 3-Tier</th>
                    <th>Dosen Pembimbing</th>
                    <th>Status Risalah</th>
                    <th class="text-center">Aksi BAAK</th>
                </tr>
            </thead>
            <tbody>
                @foreach($risalahList as $ta)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $ta->mahasiswa->name ?? '-' }}</div>
                            <div class="text-muted small">NIM: {{ $ta->mahasiswa->numb_nim ?? '-' }}</div>
                            <div class="text-muted small">{{ $ta->mahasiswa->programStudi->nama_program_studi ?? '-' }}</div>
                        </td>
                        <td style="max-width: 320px;">
                            <div class="fw-bold mb-1">{{ $ta->judul }}</div>
                            @if($ta->judul_arab)
                                <div class="text-secondary small" style="direction: rtl;">{{ $ta->judul_arab }}</div>
                            @endif
                            <div class="small text-muted mt-1">
                                <i class="fas fa-tag me-1"></i>{{ $ta->bidang_kajian ?? 'Umum' }}
                            </div>
                        </td>
                        <td>
                            <div class="d-flex flex-column gap-1 small">
                                <div>
                                    <span class="badge {{ $ta->acc_dpa ? 'bg-success' : 'bg-warning' }} text-white me-1">DPA</span>
                                    @if($ta->acc_dpa)
                                        <span class="text-success small"><i class="fas fa-check"></i> ACC</span>
                                    @else
                                        <span class="text-muted small">Menunggu</span>
                                    @endif
                                </div>
                                <div>
                                    <span class="badge {{ $ta->acc_fakultas ? 'bg-success' : 'bg-secondary' }} text-white me-1">Fakultas</span>
                                    @if($ta->acc_fakultas)
                                        <span class="text-success small"><i class="fas fa-check"></i> ACC</span>
                                    @else
                                        <span class="text-muted small">Menunggu</span>
                                    @endif
                                </div>
                                <div>
                                    <span class="badge {{ $ta->acc_kaprodi ? 'bg-success' : ($ta->isFullyApproved() ? 'bg-teal' : 'bg-secondary') }} text-white me-1">Kaprodi</span>
                                    @if($ta->acc_kaprodi)
                                        <span class="text-success small"><i class="fas fa-check"></i> Sah</span>
                                    @elseif($ta->isFullyApproved())
                                        <span class="text-teal small"><i class="fas fa-check"></i> Sah (DPA+Fak)</span>
                                    @else
                                        <span class="text-muted small">Menunggu</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="small">
                                <strong>P1:</strong> {{ $ta->pembimbing1->nama_dosen ?? 'Belum Ditunjuk' }}<br>
                                <strong>P2:</strong> {{ $ta->pembimbing2->nama_dosen ?? 'Belum Ditunjuk' }}
                            </div>
                        </td>
                        <td>{!! $ta->status_badge !!}</td>
                        <td class="text-center text-nowrap">
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalVerifFakultas{{ $ta->id }}">
                                    <i class="fas fa-check-double me-1"></i>Verifikasi
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-teal" data-bs-toggle="modal" data-bs-target="#modalPlotBaak{{ $ta->id }}">
                                    <i class="fas fa-user-plus me-1"></i>Plot Dospem
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- MODAL VERIFIKASI FAKULTAS -->
                    <div class="modal fade" id="modalVerifFakultas{{ $ta->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <form action="{{ route('akademik.risalah-verifikasi-fakultas', $ta->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Verifikasi Administratif Fakultas / BAAK</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="mb-3">
                                            <div class="text-muted small">Mahasantri:</div>
                                            <div class="fw-bold fs-5">{{ $ta->mahasiswa->name }} ({{ $ta->mahasiswa->numb_nim }}) - {{ $ta->mahasiswa->programStudi->nama_program_studi ?? '-' }}</div>
                                        </div>

                                        <div class="mb-3">
                                            <div class="text-muted small">Judul Risalah:</div>
                                            <div class="p-2 border-box-preview fw-bold">{{ $ta->judul }}</div>
                                        </div>

                                        @if($ta->berkas_proposal)
                                            <div class="mb-3">
                                                <a href="{{ asset('storage/' . $ta->berkas_proposal) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-file-pdf me-1"></i>Unduh / Buka Berkas Proposal PDF
                                                </a>
                                            </div>
                                        @endif

                                        <div class="p-3 border-box-preview mb-3">
                                            <div class="small fw-bold mb-1">Status Verifikasi Lainnya:</div>
                                            <div class="small text-muted">
                                                DPA: <strong>{{ $ta->acc_dpa ? 'Disetujui (' . ($ta->acc_dpa_catatan ?? 'Tanpa catatan') . ')' : 'Belum Verifikasi' }}</strong><br>
                                                Kaprodi: <strong>{{ $ta->acc_kaprodi ? 'Disahkan (' . ($ta->acc_kaprodi_catatan ?? 'Tanpa catatan') . ')' : 'Belum Verifikasi' }}</strong>
                                            </div>
                                        </div>

                                        <hr>

                                        <div class="mb-3">
                                            <label class="form-label required fw-bold">Keputusan Verifikasi Fakultas:</label>
                                            <div class="d-flex gap-4">
                                                <label class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="status_acc" value="setuju" {{ $ta->acc_fakultas ? 'checked' : 'checked' }} required>
                                                    <span class="form-check-label text-success fw-bold">
                                                        <i class="fas fa-check-circle me-1"></i>Setujui / Lolos Syarat Administrasi
                                                    </span>
                                                </label>
                                                <label class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="status_acc" value="tolak" {{ $ta->status === 'ditolak' ? 'checked' : '' }} required>
                                                    <span class="form-check-label text-danger fw-bold">
                                                        <i class="fas fa-times-circle me-1"></i>Tolak Pengajuan
                                                    </span>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Catatan Fakultas / BAAK:</label>
                                            <textarea name="catatan" rows="2" class="form-control" placeholder="Catatan kelengkapan berkas/syarat...">{{ $ta->acc_fakultas_catatan }}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                        <button type="submit" class="btn btn-primary fw-bold">Simpan Verifikasi</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- MODAL PLOT PEMBIMBING BAAK -->
                    <div class="modal fade" id="modalPlotBaak{{ $ta->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-md modal-dialog-centered">
                            <div class="modal-content">
                                <form action="{{ route('akademik.risalah-plot-pembimbing', $ta->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Penetapan Pembimbing (BAAK Override)</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <div class="text-muted small">Mahasantri:</div>
                                            <div class="fw-bold">{{ $ta->mahasiswa->name }} ({{ $ta->mahasiswa->numb_nim }})</div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label required fw-bold">Dosen Pembimbing I (Materi)</label>
                                            <select name="pembimbing_1_id" class="form-select" required>
                                                <option value="">-- Pilih Pembimbing I --</option>
                                                @foreach($dosens as $d)
                                                    <option value="{{ $d->id }}" {{ $ta->pembimbing_1_id == $d->id ? 'selected' : '' }}>
                                                        {{ $d->nama_dosen }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Dosen Pembimbing II (Metodologi/Bahasa)</label>
                                            <select name="pembimbing_2_id" class="form-select">
                                                <option value="">-- Pilih Pembimbing II (Opsional) --</option>
                                                @foreach($dosens as $d)
                                                    <option value="{{ $d->id }}" {{ $ta->pembimbing_2_id == $d->id ? 'selected' : '' }}>
                                                        {{ $d->nama_dosen }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                        <button type="submit" class="btn btn-teal fw-bold">Simpan Penetapan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
        <div class="small text-muted">
            Menampilkan {{ $risalahList->firstItem() ?? 0 }} sampai {{ $risalahList->lastItem() ?? 0 }} dari {{ $risalahList->total() }} entri
        </div>
        <div class="risalah-pagination">
            {{ $risalahList->onEachSide(1)->links('pagination::bootstrap-4') }}
        </div>
    </div>
@endif
