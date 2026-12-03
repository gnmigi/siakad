@extends('core-themes.core-backpage')

@php
    $menus = 'Master Keuangan';
    $pages = 'Riwayat Pembayaran';
@endphp

@section('custom-css')
<style>
    .payment-history-table th {
        color: #94a3b8 !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        letter-spacing: 0.6px !important;
        text-transform: uppercase !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
        padding-top: 14px !important;
        padding-bottom: 14px !important;
    }
    .payment-history-table td {
        vertical-align: middle !important;
        padding-top: 14px !important;
        padding-bottom: 14px !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
    }
    .payment-history-table tr:hover {
        background-color: rgba(255, 255, 255, 0.03) !important;
    }
    .nominal-value {
        color: #2dd4bf !important;
        font-weight: 700 !important;
        font-family: inherit;
    }
    /* Pagination dark theme styling */
    .pagination {
        margin-bottom: 0 !important;
        gap: 4px;
    }
    .pagination .page-item .page-link {
        background-color: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        color: #e2e8f0 !important;
        border-radius: 8px !important;
        padding: 6px 12px !important;
        font-size: 0.85rem !important;
    }
    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%) !important;
        border-color: #14b8a6 !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        box-shadow: 0 4px 12px rgba(15, 118, 110, 0.4) !important;
    }
    .pagination .page-item.disabled .page-link {
        background-color: transparent !important;
        border-color: rgba(255, 255, 255, 0.06) !important;
        color: rgba(255, 255, 255, 0.25) !important;
    }
    .pagination .page-item .page-link:hover:not(.active) {
        background-color: rgba(255, 255, 255, 0.1) !important;
        color: #ffffff !important;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h3 class="card-title mb-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                        <path d="M3 12a9 9 0 1 0 9 -9a9.75 9.75 0 0 0 -6.74 2.74l-1.26 1.26" />
                        <path d="M3 3v6h6" />
                        <path d="M12 7v5l4 2" />
                    </svg>
                    Riwayat Pembayaran Manual
                </h3>
                <div class="btn-list">
                    <a href="{{ route('keuangan.pembayaran-manual-index') }}" class="btn btn-primary d-inline-flex align-items-center gap-1 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        <span>Input Pembayaran Baru</span>
                    </a>
                </div>
            </div>

            <div class="card-body p-3 p-md-4">
                <!-- Filter Section -->
                <form action="{{ route('keuangan.pembayaran-manual-history') }}" method="GET" class="mb-4">
                    <div class="row g-2">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold" style="color: #94a3b8;">Cari Data</label>
                            <input type="text" name="search" class="form-control" placeholder="Kode TRX / Nama / NIM..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold" style="color: #94a3b8;">Status</label>
                            <select name="status" class="form-select">
                                <option value="">Semua Status</option>
                                @foreach($statuses as $key => $label)
                                    <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold" style="color: #94a3b8;">Metode Pembayaran</label>
                            <select name="payment_method" class="form-select">
                                <option value="">Semua Metode</option>
                                @foreach($paymentMethods as $pm)
                                    <option value="{{ $pm->id }}" {{ request('payment_method') == $pm->id ? 'selected' : '' }}>{{ $pm->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold" style="color: #94a3b8;">Dari Tanggal</label>
                            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold" style="color: #94a3b8;">Sampai Tanggal</label>
                            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-secondary w-100" title="Filter Data">
                                <i class="fas fa-filter"></i>
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Data Table -->
                <div class="table-responsive">
                    <table class="table table-vcenter table-hover card-table payment-history-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Kode Transaksi</th>
                                <th>Mahasiswa</th>
                                <th>Tagihan</th>
                                <th>Nominal</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $p)
                                <tr>
                                    <td class="text-nowrap small" style="color: #cbd5e1;">
                                        {{ $p->created_at ? $p->created_at->format('d/m/Y H:i') : '-' }}
                                    </td>
                                    <td>
                                        <span class="font-monospace small fw-bold" style="color: #f1f5f9;">{{ $p->transaction_code }}</span>
                                    </td>
                                    <td>
                                        <div class="fw-bold" style="color: #f8fafc;">{{ $p->mahasiswa->name ?? '-' }}</div>
                                        <div class="small" style="color: #94a3b8;">{{ $p->mahasiswa->nim ?? $p->mahasiswa->numb_nim ?? '-' }}</div>
                                    </td>
                                    <td>
                                        <div class="text-wrap" style="max-width: 220px; color: #e2e8f0;">{{ $p->tagihan->desc ?? '-' }}</div>
                                    </td>
                                    <td class="text-nowrap nominal-value fs-5">
                                        Rp {{ number_format($p->paid_amount ?: $p->total_amount ?: $p->amount ?: 0, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        @if(str_contains(strtolower($p->paymentMethod->name ?? ''), 'transfer'))
                                            <span class="badge bg-teal-lt text-teal fw-semibold px-2 py-1">
                                                <i class="fas fa-university me-1"></i>{{ $p->paymentMethod->name ?? 'Transfer' }}
                                            </span>
                                        @else
                                            <span class="badge bg-cyan-lt text-cyan fw-semibold px-2 py-1">
                                                <i class="fas fa-money-bill-wave me-1"></i>{{ $p->paymentMethod->name ?? 'Tunai' }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if(in_array($p->status, ['verified', 'sukses', 'success']))
                                            <span class="badge bg-success text-white fw-semibold px-2 py-1">
                                                <i class="fas fa-check-circle me-1"></i>Terverifikasi
                                            </span>
                                        @elseif(in_array($p->status, ['paid', 'dibayar']))
                                            <span class="badge bg-info text-white fw-semibold px-2 py-1">
                                                <i class="fas fa-info-circle me-1"></i>Dibayar
                                            </span>
                                        @elseif(in_array($p->status, ['failed', 'gagal']))
                                            <span class="badge bg-danger text-white fw-semibold px-2 py-1">
                                                <i class="fas fa-times-circle me-1"></i>Gagal
                                            </span>
                                        @elseif(in_array($p->status, ['cancelled', 'dibatalkan', 'batal']))
                                            <span class="badge bg-danger-lt text-danger fw-semibold px-2 py-1">
                                                <i class="fas fa-ban me-1"></i>Dibatalkan
                                            </span>
                                        @elseif(in_array($p->status, ['pending', 'menunggu', 'waiting']))
                                            <span class="badge bg-warning text-dark fw-semibold px-2 py-1">
                                                <i class="fas fa-clock me-1"></i>Menunggu
                                            </span>
                                        @else
                                            <span class="badge bg-secondary text-white fw-semibold px-2 py-1">
                                                {{ ucfirst($p->status ?: 'Unknown') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end text-nowrap">
                                        @if(in_array($p->status, ['verified', 'paid', 'sukses', 'success']))
                                            <a href="{{ route('keuangan.pembayaran-manual-download-receipt', $p->id) }}" target="_blank" class="btn btn-sm btn-outline-teal me-1" title="Cetak Kwitansi">
                                                <i class="fas fa-print me-1"></i>Kwitansi
                                            </a>
                                        @endif
                                        <a href="{{ route('keuangan.pembayaran-manual-show', $p->id) }}" class="btn btn-sm btn-outline-secondary" title="Detail">
                                            <i class="fas fa-eye me-1"></i>Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="fas fa-receipt fa-2x mb-2 d-block opacity-50"></i>
                                        Tidak ada riwayat pembayaran yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($payments->hasPages())
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 pt-3 border-top border-secondary border-opacity-10">
                        <div class="small" style="color: #94a3b8;">
                            Menampilkan <span class="fw-bold text-light">{{ $payments->firstItem() }}</span> sampai <span class="fw-bold text-light">{{ $payments->lastItem() }}</span> dari <span class="fw-bold text-light">{{ $payments->total() }}</span> transaksi
                        </div>
                        <div>
                            {{ $payments->withQueryString()->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
