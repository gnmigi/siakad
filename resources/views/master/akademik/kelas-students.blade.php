@extends('core-themes.core-backpage')

@section('custom-css')
    <style>
        .student-item-card {
            background: var(--tblr-card-bg, #ffffff);
            border: 1px solid var(--tblr-border-color, #e6e8eb);
            border-radius: var(--tblr-border-radius, 8px);
            padding: 0.85rem 1rem;
            margin-bottom: 0.65rem;
            cursor: pointer;
            user-select: none;
            transition: all 0.15s ease-in-out;
            color: inherit;
        }

        .student-item-card:hover {
            border-color: var(--tblr-primary, #206bc4) !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
            transform: translateY(-1px);
        }

        .student-item-card.selected {
            background-color: rgba(32, 107, 196, 0.12) !important;
            border-color: var(--tblr-primary, #206bc4) !important;
            box-shadow: 0 0 0 1px var(--tblr-primary, #206bc4);
        }

        /* Dark mode overrides */
        [data-bs-theme="dark"] .student-item-card {
            background: #182234;
            border-color: #2b3a4a;
            color: #dce1e7;
        }

        [data-bs-theme="dark"] .student-item-card:hover {
            border-color: #206bc4 !important;
            background: #1e2c42;
        }

        [data-bs-theme="dark"] .student-item-card.selected {
            background-color: rgba(32, 107, 196, 0.25) !important;
            border-color: #206bc4 !important;
            box-shadow: 0 0 0 1px #206bc4;
        }

        [data-bs-theme="dark"] .card-footer {
            background: #151f2e !important;
            border-top-color: #2b3a4a !important;
            color: #dce1e7;
        }

        [data-bs-theme="dark"] .filter-bar-custom {
            background: #151f2e !important;
            border-color: #2b3a4a !important;
        }

        .student-avatar-thumb {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--tblr-border-color, #e6e8eb);
        }

        .students-scroll-container {
            max-height: 560px;
            overflow-y: auto;
            padding-right: 4px;
        }

        .students-scroll-container::-webkit-scrollbar {
            width: 6px;
        }

        .students-scroll-container::-webkit-scrollbar-thumb {
            background: rgba(125, 125, 125, 0.3);
            border-radius: 3px;
        }

        .checkbox-custom-lg {
            width: 1.25rem;
            height: 1.25rem;
            cursor: pointer;
        }
    </style>
@endsection

@section('content')
    <!-- Page Header (Tabler Standard) -->
    <div class="page-header d-print-none mb-3">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <div class="page-pretitle">MASTER AKADEMIK</div>
                    <h2 class="page-title d-flex align-items-center gap-2">
                        <i class="fas fa-chalkboard-teacher text-primary"></i>
                        Kelola Mahasiswa Kelas: <span class="text-primary">{{ $kelas->name }}</span>
                    </h2>
                    <div class="text-muted mt-1">
                        {{ $kelas->programStudi->name ?? 'Program Studi Tidak Ditemukan' }} • 
                        {{ $kelas->tahunAkademik->name ?? '-' }} ({{ $kelas->jenisKelas->name ?? '-' }})
                    </div>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <a href="{{ route($spref . 'akademik.kelas-render') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Kelas
                    </a>
                </div>
            </div>
        </div>
    </div>

    @php
        $unassignedCount = $available_students->filter(function($s) {
            return $s->kelas_id == 0 || is_null($s->kelas_id);
        })->count();
        $assignedOtherCount = $available_students->filter(function($s) {
            return $s->kelas_id > 0;
        })->count();
        $remainingCapacity = max(0, $kelas->capacity - $current_students->count());
    @endphp

    <!-- Stat Cards Row -->
    <div class="row row-cards mb-3">
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-primary text-white avatar">
                                <i class="fas fa-users"></i>
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium">Mahasiswa Terdaftar</div>
                            <div class="text-muted h3 m-0">{{ $current_students->count() }} Orang</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-info text-white avatar">
                                <i class="fas fa-chair"></i>
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium">Kapasitas Maksimal</div>
                            <div class="text-muted h3 m-0">{{ $kelas->capacity }} Orang</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="{{ $remainingCapacity > 0 ? 'bg-teal' : 'bg-danger' }} text-white avatar">
                                <i class="fas fa-user-check"></i>
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium">Sisa Kuota Kelas</div>
                            <div class="text-muted h3 m-0">{{ $remainingCapacity }} Kursi</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-success text-white avatar">
                                <i class="fas fa-user-plus"></i>
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium">Belum Punya Kelas</div>
                            <div class="text-muted h3 m-0 text-success fw-bold">{{ $unassignedCount }} Orang</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="row g-3">
        <!-- Kolom Kiri: Tambah Mahasiswa ke Kelas -->
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title m-0">
                        <i class="fas fa-user-plus text-primary me-2"></i>
                        Pilih Mahasiswa untuk Ditambahkan
                    </h3>
                    <span class="badge bg-primary-lt">{{ $available_students->count() }} Tersedia</span>
                </div>

                <div class="card-body pb-2">
                    <!-- Search Input -->
                    <div class="input-icon mb-3">
                        <span class="input-icon-addon">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control" id="searchStudent" placeholder="Cari nama, NIM, atau program studi mahasiswa...">
                    </div>

                    <!-- Filter Tabs & Quick Action Bar -->
                    <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3 p-2 rounded" style="background: rgba(125, 125, 125, 0.05); border: 1px solid var(--tblr-border-color, #e6e8eb);">
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-primary active filter-btn" data-filter="all">
                                Semua ({{ $available_students->count() }})
                            </button>
                            <button type="button" class="btn btn-outline-success filter-btn" data-filter="unassigned">
                                <i class="fas fa-star text-success me-1"></i> Belum Punya Kelas ({{ $unassignedCount }})
                            </button>
                            <button type="button" class="btn btn-outline-secondary filter-btn" data-filter="assigned">
                                <i class="fas fa-exchange-alt me-1"></i> Kelas Lain ({{ $assignedOtherCount }})
                            </button>
                        </div>

                        @if($unassignedCount > 0)
                            <button type="button" class="btn btn-sm btn-success shadow-sm" id="selectOnlyUnassignedBtn">
                                <i class="fas fa-check-double me-1"></i> Centang Semua Tanpa Kelas ({{ $unassignedCount }})
                            </button>
                        @endif
                    </div>

                    <!-- Notice: Click Row Hint -->
                    <div class="text-muted small mb-2 d-flex align-items-center justify-content-between">
                        <span><i class="fas fa-info-circle me-1"></i> Tip: <strong>Klik pada nama atau baris mahasiswa</strong> untuk langsung menandai.</span>
                        <span id="visibleCountText" class="fw-medium text-primary"></span>
                    </div>

                    <!-- Available Students Form & List -->
                    <form action="{{ route($spref . 'akademik.kelas-students-add', $kelas->code) }}" method="POST" id="addStudentsForm">
                        @csrf
                        <div class="students-scroll-container" id="availableStudentsList">
                            @forelse ($available_students as $student)
                                @php
                                    $isUnassigned = ($student->kelas_id == 0 || is_null($student->kelas_id));
                                    $otherKelasName = $student->kelas->name ?? 'Kelas Lain';
                                    $nimDisplay = $student->numb_nim ?? $student->nim ?? '-';
                                @endphp
                                <div class="student-item-card student-card {{ $isUnassigned ? 'border-success' : '' }}" 
                                     data-student-name="{{ strtolower($student->name) }}" 
                                     data-student-nim="{{ strtolower($nimDisplay) }}"
                                     data-student-prodi="{{ strtolower($student->prodi->name ?? '') }}"
                                     data-has-class="{{ $isUnassigned ? '0' : '1' }}">
                                    <div class="d-flex align-items-center gap-3">
                                        <!-- Checkbox -->
                                        <div>
                                            <input type="checkbox" class="form-check-input checkbox-custom-lg student-checkbox" 
                                                   name="student_ids[]" value="{{ $student->id }}" 
                                                   data-unassigned="{{ $isUnassigned ? '1' : '0' }}">
                                        </div>

                                        <!-- Avatar -->
                                        <div>
                                            <img src="{{ $student->photo }}" 
                                                 alt="{{ $student->name }}" 
                                                 class="student-avatar-thumb"
                                                 onerror="this.src='{{ asset('storage/images/profile/default.jpg') }}'">
                                        </div>

                                        <!-- Details -->
                                        <div class="flex-grow-1 min-width-0">
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <div class="fw-bold text-truncate" style="font-size: 0.95rem;">{{ $student->name }}</div>
                                                @if($isUnassigned)
                                                    <span class="badge bg-success-lt fw-bold" style="font-size: 0.72rem; padding: 2px 6px;">
                                                        <i class="fas fa-check-circle me-1"></i>Tanpa Kelas
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="text-muted small mt-1 d-flex flex-wrap gap-2 align-items-center">
                                                <span><strong>NIM:</strong> {{ $nimDisplay }}</span>
                                                <span>•</span>
                                                <span class="text-truncate">{{ $student->prodi->name ?? 'Prodi Tidak Diset' }}</span>
                                                <span>•</span>
                                                <span>Semester {{ $student->semester ?? '1' }}</span>
                                            </div>
                                        </div>

                                        <!-- Status Badge -->
                                        <div class="text-end ps-2">
                                            @if($isUnassigned)
                                                <span class="badge bg-success text-white px-2 py-1">
                                                    Siap Masuk
                                                </span>
                                            @else
                                                <span class="badge bg-warning-lt px-2 py-1" title="Saat ini di {{ $otherKelasName }}">
                                                    <i class="fas fa-exchange-alt me-1"></i>{{ $otherKelasName }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5 text-muted">
                                    <i class="fas fa-users-slash fa-3x mb-3 opacity-50"></i>
                                    <h5>Tidak ada mahasiswa yang tersedia</h5>
                                    <p class="small">Semua mahasiswa aktif sudah terdaftar di kelas ini atau belum ada data mahasiswa aktif.</p>
                                </div>
                            @endforelse
                        </div>

                        <!-- Sticky Action Bar inside card -->
                        <div class="card-footer mt-3 p-3 d-flex justify-content-between align-items-center">
                            <div class="form-check m-0">
                                <input type="checkbox" class="form-check-input checkbox-custom-lg" id="selectAll">
                                <label for="selectAll" class="form-check-label fw-medium ms-1" style="cursor: pointer;">
                                    Pilih Semua yang Ditampilkan
                                </label>
                            </div>
                            <button type="button" class="btn btn-success px-3 shadow-sm" id="addSelectedStudents" disabled>
                                <i class="fas fa-user-plus me-1"></i> Tambah Mahasiswa Terpilih
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Mahasiswa di Kelas Ini -->
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title m-0">
                        <i class="fas fa-users text-success me-2"></i>
                        Mahasiswa di Kelas Ini
                    </h3>
                    <span class="badge bg-success-lt">{{ $current_students->count() }} Mahasiswa</span>
                </div>

                <div class="card-body pb-2">
                    @if($current_students->count() > 0)
                        <!-- Search Current Students -->
                        <div class="input-icon mb-3">
                            <span class="input-icon-addon">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" class="form-control" id="searchCurrentStudent" placeholder="Cari mahasiswa di kelas ini...">
                        </div>

                        <div class="text-muted small mb-2">
                            <i class="fas fa-info-circle me-1"></i> Klik baris untuk menandai mahasiswa yang ingin dikeluarkan secara massal.
                        </div>

                        <!-- Current Students List -->
                        <div class="students-scroll-container current-students-list">
                            @foreach($current_students as $student)
                                @php
                                    $nimCurr = $student->numb_nim ?? $student->nim ?? '-';
                                @endphp
                                <div class="student-item-card current-student-card" 
                                     data-current-student-name="{{ strtolower($student->name) }}" 
                                     data-current-student-nim="{{ strtolower($nimCurr) }}">
                                    <div class="d-flex align-items-center gap-3">
                                        <div>
                                            <input type="checkbox" class="form-check-input checkbox-custom-lg current-student-checkbox" 
                                                   name="remove_student_ids[]" value="{{ $student->id }}">
                                        </div>

                                        <div>
                                            <img src="{{ $student->photo }}" 
                                                 alt="{{ $student->name }}" 
                                                 class="student-avatar-thumb"
                                                 onerror="this.src='{{ asset('storage/images/profile/default.jpg') }}'">
                                        </div>

                                        <div class="flex-grow-1 min-width-0">
                                            <div class="fw-bold text-truncate" style="font-size: 0.95rem;">{{ $student->name }}</div>
                                            <div class="text-muted small">NIM: {{ $nimCurr }}</div>
                                        </div>

                                        <div>
                                            <form action="{{ route($spref . 'akademik.kelas-student-remove', [$kelas->code, $student->id]) }}" 
                                                  method="POST" class="d-inline" id="remove-form-{{ $student->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-outline-danger" 
                                                        onclick="confirmRemove('{{ $student->id }}', '{{ addslashes($student->name) }}')"
                                                        title="Keluarkan dari kelas">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Bulk Remove Action Footer -->
                        <div class="card-footer mt-3 p-3 d-flex justify-content-between align-items-center">
                            <div class="form-check m-0">
                                <input type="checkbox" class="form-check-input checkbox-custom-lg" id="selectAllCurrent">
                                <label for="selectAllCurrent" class="form-check-label fw-medium ms-1" style="cursor: pointer;">
                                    Pilih Semua
                                </label>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm px-3 shadow-sm" id="removeSelectedStudents" disabled>
                                <i class="fas fa-trash me-1"></i> Keluarkan Terpilih
                            </button>
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-user-slash fa-3x mb-3 opacity-50"></i>
                            <h5>Belum ada mahasiswa di kelas ini</h5>
                            <p class="small">Pilih mahasiswa di kolom sebelah kiri untuk menambahkannya ke kelas {{ $kelas->name }}.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Detail Info Card -->
            <div class="card mt-3">
                <div class="card-header">
                    <h4 class="card-title m-0">
                        <i class="fas fa-info-circle text-info me-2"></i>
                        Informasi Kelas
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="text-muted small">Kode Kelas:</div>
                            <div class="fw-bold">{{ $kelas->code }}</div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted small">Jenis Kelas:</div>
                            <div class="fw-bold">{{ $kelas->jenisKelas->name ?? '-' }}</div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted small">Tahun Akademik:</div>
                            <div class="fw-bold">{{ $kelas->tahunAkademik->name ?? '-' }}</div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted small">Program Studi:</div>
                            <div class="fw-bold">{{ $kelas->programStudi->name ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-js')
    <script src="{{ asset('dist') }}/assets/extensions/jquery/jquery.min.js"></script>
    <script src="{{ asset('dist/assets/extensions/sweetalert2/sweetalert2.all.min.js') }}"></script>

    <script>
        const kelasCapacity = {{ $kelas->capacity ?? 0 }};
        const currentStudentsCount = {{ $current_students->count() ?? 0 }};

        $(document).ready(function() {
            let currentFilter = 'all';

            // 1. FILTER TABS (Semua / Belum Punya Kelas / Kelas Lain)
            $('.filter-btn').on('click', function() {
                $('.filter-btn').removeClass('active');
                $(this).addClass('active');
                currentFilter = $(this).data('filter');
                applyAvailableFilters();
            });

            // 2. QUICK BUTTON: Centang Semua yang Belum Punya Kelas
            $('#selectOnlyUnassignedBtn').on('click', function() {
                $('.filter-btn[data-filter="unassigned"]').click();
                $('#availableStudentsList .student-item-card[data-has-class="0"]:visible').each(function() {
                    $(this).find('.student-checkbox').prop('checked', true);
                    $(this).addClass('selected');
                });
                updateAddButton();
                updateSelectAllState();
            });

            // 3. SEARCH ON AVAILABLE STUDENTS
            $('#searchStudent').on('input keyup', function() {
                applyAvailableFilters();
            });

            function applyAvailableFilters() {
                const searchTerm = ($('#searchStudent').val() || '').toLowerCase().trim();
                let visibleCount = 0;

                $('#availableStudentsList .student-item-card').each(function() {
                    const $card = $(this);
                    const name = ($card.data('student-name') || '').toString().toLowerCase();
                    const nim = ($card.data('student-nim') || '').toString().toLowerCase();
                    const prodi = ($card.data('student-prodi') || '').toString().toLowerCase();
                    const hasClass = ($card.data('has-class') !== undefined ? $card.data('has-class') : '').toString();
                    const cardText = $card.text().toLowerCase();

                    let matchesFilter = true;
                    if (currentFilter === 'unassigned' && hasClass !== '0') {
                        matchesFilter = false;
                    } else if (currentFilter === 'assigned' && hasClass !== '1') {
                        matchesFilter = false;
                    }

                    let matchesSearch = (
                        searchTerm === '' ||
                        name.indexOf(searchTerm) !== -1 ||
                        nim.indexOf(searchTerm) !== -1 ||
                        prodi.indexOf(searchTerm) !== -1 ||
                        cardText.indexOf(searchTerm) !== -1
                    );

                    if (matchesFilter && matchesSearch) {
                        $card.show();
                        visibleCount++;
                    } else {
                        $card.hide();
                    }
                });

                $('#visibleCountText').text('Menampilkan ' + visibleCount + ' mahasiswa');
                updateSelectAllState();
            }

            // Inisialisasi hitungan awal
            applyAvailableFilters();

            // 4. CLICK ANYWHERE ON ROW/CARD TO SELECT (MAHASISWA TERSEDIA)
            $(document).on('click', '#availableStudentsList .student-item-card', function(e) {
                // Hindari toggle jika klik tombol/link khusus
                if ($(e.target).is('input[type="checkbox"]')) {
                    return; // sudah ditangani oleh change event checkbox
                }
                const $cb = $(this).find('.student-checkbox');
                $cb.prop('checked', !$cb.prop('checked')).trigger('change');
            });

            // 5. CLICK ANYWHERE ON ROW/CARD TO SELECT (MAHASISWA DI KELAS SAAT INI)
            $(document).on('click', '.current-students-list .current-student-card', function(e) {
                if ($(e.target).is('input[type="checkbox"], button, a, i') || $(e.target).closest('button, a, form').length) {
                    return;
                }
                const $cb = $(this).find('.current-student-checkbox');
                $cb.prop('checked', !$cb.prop('checked')).trigger('change');
            });

            // 6. CHECKBOX CHANGE HANDLERS
            $(document).on('change', '.student-checkbox', function() {
                const $card = $(this).closest('.student-item-card');
                if ($(this).is(':checked')) {
                    $card.addClass('selected');
                } else {
                    $card.removeClass('selected');
                }
                updateSelectAllState();
                updateAddButton();
            });

            $(document).on('change', '.current-student-checkbox', function() {
                const $card = $(this).closest('.current-student-card');
                if ($(this).is(':checked')) {
                    $card.addClass('selected');
                } else {
                    $card.removeClass('selected');
                }
                updateSelectAllCurrentState();
                updateRemoveButton();
            });

            // 7. SELECT ALL (MAHASISWA TERSEDIA)
            $('#selectAll').on('change', function() {
                const isChecked = $(this).is(':checked');
                $('#availableStudentsList .student-item-card:visible').each(function() {
                    $(this).find('.student-checkbox').prop('checked', isChecked);
                    $(this).toggleClass('selected', isChecked);
                });
                updateAddButton();
            });

            // 8. SELECT ALL (MAHASISWA KELAS INI)
            $('#selectAllCurrent').on('change', function() {
                const isChecked = $(this).is(':checked');
                $('.current-students-list .current-student-card:visible').each(function() {
                    $(this).find('.current-student-checkbox').prop('checked', isChecked);
                    $(this).toggleClass('selected', isChecked);
                });
                updateRemoveButton();
            });

            // 9. SEARCH ON CURRENT STUDENTS
            $('#searchCurrentStudent').on('input keyup', function() {
                const term = $(this).val().toLowerCase().trim();
                $('.current-students-list .current-student-card').each(function() {
                    const name = ($(this).data('current-student-name') || '').toString().toLowerCase();
                    const nim = ($(this).data('current-student-nim') || '').toString().toLowerCase();
                    const cardText = $(this).text().toLowerCase();
                    if (term === '' || name.indexOf(term) !== -1 || nim.indexOf(term) !== -1 || cardText.indexOf(term) !== -1) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
                updateSelectAllCurrentState();
            });

            function updateSelectAllState() {
                const totalVisible = $('#availableStudentsList .student-checkbox:visible').length;
                const checkedVisible = $('#availableStudentsList .student-checkbox:visible:checked').length;
                $('#selectAll').prop('indeterminate', checkedVisible > 0 && checkedVisible < totalVisible);
                $('#selectAll').prop('checked', checkedVisible === totalVisible && totalVisible > 0);
            }

            function updateSelectAllCurrentState() {
                const totalVisible = $('.current-student-checkbox:visible').length;
                const checkedVisible = $('.current-student-checkbox:visible:checked').length;
                $('#selectAllCurrent').prop('indeterminate', checkedVisible > 0 && checkedVisible < totalVisible);
                $('#selectAllCurrent').prop('checked', checkedVisible === totalVisible && totalVisible > 0);
            }

            function updateAddButton() {
                const checkedCount = $('.student-checkbox:checked').length;
                const btn = $('#addSelectedStudents');
                btn.prop('disabled', checkedCount === 0);
                if (checkedCount > 0) {
                    btn.html('<i class="fas fa-user-plus me-1"></i> Tambah ' + checkedCount + ' Mahasiswa Terpilih');
                } else {
                    btn.html('<i class="fas fa-user-plus me-1"></i> Tambah Mahasiswa Terpilih');
                }
            }

            function updateRemoveButton() {
                const checkedCount = $('.current-student-checkbox:checked').length;
                const btn = $('#removeSelectedStudents');
                btn.prop('disabled', checkedCount === 0);
                if (checkedCount > 0) {
                    btn.html('<i class="fas fa-trash me-1"></i> Keluarkan ' + checkedCount + ' Mahasiswa');
                } else {
                    btn.html('<i class="fas fa-trash me-1"></i> Keluarkan Terpilih');
                }
            }

            // 10. SUBMIT TAMBAH MAHASISWA
            $('#addSelectedStudents').on('click', function(e) {
                e.preventDefault();
                const checkedCount = $('.student-checkbox:checked').length;
                if (checkedCount === 0) return;

                const remaining = kelasCapacity - currentStudentsCount;

                if (kelasCapacity > 0 && checkedCount > remaining) {
                    Swal.fire({
                        title: 'Kapasitas Tidak Mencukupi!',
                        text: 'Anda memilih ' + checkedCount + ' mahasiswa, tetapi kuota kelas hanya tersisa ' + remaining + ' kursi.',
                        icon: 'warning',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#d63939'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Konfirmasi Penambahan',
                    text: 'Tambahkan ' + checkedCount + ' mahasiswa yang dipilih ke dalam kelas {{ $kelas->name }}?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#2fb344',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Tambahkan!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#addStudentsForm').submit();
                    }
                });
            });

            // 11. SUBMIT HAPUS MAHASISWA MASSAL
            $('#removeSelectedStudents').on('click', function() {
                const checkedCount = $('.current-student-checkbox:checked').length;
                const selectedIds = [];
                $('.current-student-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                if (checkedCount === 0) return;

                Swal.fire({
                    title: 'Konfirmasi Pengeluaran',
                    text: 'Keluarkan ' + checkedCount + ' mahasiswa terpilih dari kelas {{ $kelas->name }}?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d63939',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Keluarkan!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const form = $('<form>', {
                            method: 'POST',
                            action: '{{ route($spref . "akademik.kelas-students-remove", $kelas->code) }}'
                        });
                        form.append($('<input>', { type: 'hidden', name: '_token', value: '{{ csrf_token() }}' }));
                        form.append($('<input>', { type: 'hidden', name: '_method', value: 'DELETE' }));
                        selectedIds.forEach(function(id) {
                            form.append($('<input>', { type: 'hidden', name: 'student_ids[]', value: id }));
                        });
                        $('body').append(form);
                        form.submit();
                    }
                });
            });
        });

        // 12. HAPUS SATUAN
        function confirmRemove(studentId, studentName) {
            Swal.fire({
                title: 'Keluarkan Mahasiswa?',
                text: 'Keluarkan ' + studentName + ' dari kelas {{ $kelas->name }}?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d63939',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Keluarkan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('remove-form-' + studentId).submit();
                }
            });
        }
    </script>
@endsection
