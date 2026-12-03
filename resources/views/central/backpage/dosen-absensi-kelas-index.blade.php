@extends('central.backpage.core-backpage-dosen')

@section('custom-css')
<style>
/* Search Bar & Matkul Card Styling */
.matkul-search-box {
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.08);
}
[data-bs-theme="dark"] .matkul-search-box {
    background: #141f2d !important;
    border-color: rgba(255, 255, 255, 0.1) !important;
}
[data-bs-theme="dark"] .form-control-search {
    background-color: #101c2c !important;
    border-color: rgba(255, 255, 255, 0.15) !important;
    color: #f8fafc !important;
}
[data-bs-theme="dark"] .form-control-search:focus {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25) !important;
}
.filter-pill {
    cursor: pointer;
    transition: all 0.15s ease-in-out;
    user-select: none;
    font-size: 0.8rem;
    padding: 5px 9px;
}
.filter-pill.active {
    background-color: #2563eb !important;
    color: #ffffff !important;
    border-color: #2563eb !important;
}
.mata-kuliah-card {
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}
.mata-kuliah-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}
</style>
@endsection

@section('content')
<div class="page-header d-print-none mb-3">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">{{ $menus }}</div>
                <h1 class="page-title"><i class="fas fa-clipboard-list me-2 text-primary"></i>{{ $pages }}</h1>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <a href="{{ route('dosen.absensi-kelas.rekap') }}" class="btn btn-info shadow-sm">
                    <i class="fas fa-chart-line me-1"></i> Lihat Semua Rekap
                </a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <!-- Live Search & Filter Bar -->
        <div class="card matkul-search-box mb-3 shadow-sm">
            <div class="card-body p-3">
                <div class="input-icon mb-2 position-relative">
                    <span class="input-icon-addon">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" id="searchMatkulInput" class="form-control form-control-search" placeholder="Ketik nama mata kuliah, semester, atau prodi..." aria-label="Ketik nama mata kuliah, semester, atau prodi" autocomplete="off">
                    <span class="input-icon-addon" id="clearSearchBtn" style="cursor: pointer; display: none;" title="Hapus pencarian">
                        <i class="fas fa-times-circle text-muted"></i>
                    </span>
                </div>

                <!-- Filter Semester Quick Pills -->
                <div class="d-flex flex-wrap align-items-center gap-1 mt-2">
                    <span class="text-muted small me-1"><i class="fas fa-filter me-1"></i>Filter:</span>
                    <span class="badge bg-secondary-lt border filter-pill active" data-filter="all">Semua</span>
                    @for($s = 1; $s <= 8; $s++)
                        <span class="badge bg-secondary-lt border filter-pill" data-filter="semester-{{ $s }}">Smt {{ $s }}</span>
                    @endfor
                </div>

                <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top border-light-subtle">
                    <div class="text-muted small" id="searchCountText">
                        Menampilkan <strong id="visibleCount" class="text-primary">{{ count($mataKuliah) }}</strong> dari <strong>{{ count($mataKuliah) }}</strong> mata kuliah
                    </div>
                </div>
            </div>
        </div>

        <!-- Grid Kartu Mata Kuliah -->
        <div class="row row-cards" id="matkulGrid">
            @forelse($mataKuliah as $mk)
                @php
                    $searchKeywords = strtolower($mk->name . ' semester ' . ($mk->semester ?? '') . ' smt ' . ($mk->semester ?? '') . ' ' . ($mk->programStudi->name ?? '') . ' ' . ($mk->bsks ?? $mk->sks) . ' sks');
                @endphp
                <div class="col-md-6 col-lg-4 mb-3 matkul-item" 
                     data-name="{{ strtolower($mk->name) }}"
                     data-semester="semester-{{ $mk->semester ?? '' }}"
                     data-search="{{ $searchKeywords }}">
                    <div class="card mata-kuliah-card h-100 shadow-sm">
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div>
                                <div class="row align-items-center mb-2">
                                    <div class="col-auto">
                                        <div class="avatar avatar-md bg-primary-lt text-primary rounded">
                                            <i class="fas fa-book-open"></i>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="fw-bold fs-4 text-primary text-truncate" title="{{ $mk->name }}">{{ $mk->name }}</div>
                                        <div class="text-muted small mt-1">
                                            <span class="badge bg-blue-lt me-1">Semester {{ $mk->semester ?? '-' }}</span> 
                                            {{ $mk->bsks ?? $mk->sks }} SKS
                                        </div>
                                    </div>  
                                </div>
                                <div class="text-secondary small mb-3">
                                    <i class="fas fa-graduation-cap me-1"></i>{{ $mk->programStudi->name ?? 'Program Studi' }}
                                </div>
                            </div>
                            <div>
                                <a href="{{ route('dosen.absensi-kelas.show', $mk->id) }}" class="btn btn-primary w-100">
                                    <i class="fas fa-edit me-1"></i> Isi Absensi Kelas
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12" id="initialEmpty">
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-folder-open fs-1 text-secondary mb-3 d-block"></i>
                            <h3 class="empty-title">Belum ada mata kuliah</h3>
                            <p class="empty-subtitle text-secondary">
                                Belum ada mata kuliah yang aktif untuk absensi.
                            </p>
                        </div>
                    </div>
                </div>
            @endforelse

            <!-- Empty Search State (Muncul jika pencarian tidak menemukan hasil) -->
            <div class="col-12" id="searchEmptyState" style="display: none;">
                <div class="card shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-search-minus fs-1 text-secondary mb-3 d-block"></i>
                        <h3 class="empty-title mb-1">Mata kuliah tidak ditemukan</h3>
                        <p class="empty-subtitle text-muted mb-3" id="searchEmptyKeyword">
                            Tidak ada mata kuliah yang cocok dengan kata kunci pencarian.
                        </p>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="btnResetSearch">
                            <i class="fas fa-undo me-1"></i> Reset Pencarian
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchMatkulInput');
    const clearBtn = document.getElementById('clearSearchBtn');
    const resetBtn = document.getElementById('btnResetSearch');
    const filterPills = document.querySelectorAll('.filter-pill');
    const matkulItems = document.querySelectorAll('.matkul-item');
    const visibleCountEl = document.getElementById('visibleCount');
    const emptyState = document.getElementById('searchEmptyState');
    const emptyKeywordText = document.getElementById('searchEmptyKeyword');

    let currentSemesterFilter = 'all';

    function applyFilter() {
        const query = searchInput.value.trim().toLowerCase();
        const keywords = query ? query.split(/\s+/).filter(Boolean) : [];
        let visibleCount = 0;

        // Toggle clear button
        if (clearBtn) {
            clearBtn.style.display = query.length > 0 ? 'inline-flex' : 'none';
        }

        matkulItems.forEach(item => {
            const searchData = item.getAttribute('data-search') || '';
            const semesterData = item.getAttribute('data-semester') || '';

            // Check semester pill match
            const matchesSemester = (currentSemesterFilter === 'all') || (semesterData === currentSemesterFilter);

            // Check text search keywords match (all keywords must exist in item)
            let matchesText = true;
            if (keywords.length > 0) {
                matchesText = keywords.every(kw => searchData.includes(kw));
            }

            if (matchesSemester && matchesText) {
                item.style.display = '';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        // Update counter
        if (visibleCountEl) {
            visibleCountEl.textContent = visibleCount;
        }

        // Show/hide empty state
        if (emptyState) {
            if (visibleCount === 0 && matkulItems.length > 0) {
                emptyState.style.display = 'block';
                if (emptyKeywordText) {
                    emptyKeywordText.textContent = query 
                        ? `Tidak ada mata kuliah yang cocok dengan kata kunci "${query}".`
                        : `Tidak ada mata kuliah pada filter semester yang dipilih.`;
                }
            } else {
                emptyState.style.display = 'none';
            }
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFilter);
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', function () {
            searchInput.value = '';
            searchInput.focus();
            applyFilter();
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            searchInput.value = '';
            currentSemesterFilter = 'all';
            filterPills.forEach(p => p.classList.remove('active'));
            const allPill = document.querySelector('.filter-pill[data-filter="all"]');
            if (allPill) allPill.classList.add('active');
            applyFilter();
        });
    }

    filterPills.forEach(pill => {
        pill.addEventListener('click', function () {
            filterPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currentSemesterFilter = this.getAttribute('data-filter');
            applyFilter();
        });
    });
});
</script>
@endsection
