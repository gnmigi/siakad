@extends('central.backpage.core-backpage-mahasiswa')

@section('title')
    Dashboard Pembayaran - {{ config('app.name') }}
@endsection

@section('custom-css')
<style>
    /* Islamic Academic Palette & Tokens */
    :root {
        --pay-primary: #0f766e;
        --pay-primary-hover: #0d9488;
        --pay-gold: #fde047;
        --pay-gold-amber: #f59e0b;
        --pay-surface: #182234;
        --pay-surface-card: rgba(24, 34, 52, 0.85);
        --pay-border: rgba(255, 255, 255, 0.08);
    }

    /* Hero Banner */
    .payment-hero-banner {
        background: linear-gradient(135deg, #064e3b 0%, #0f766e 45%, #1e3a8a 100%);
        color: #ffffff;
        border-radius: 18px;
        box-shadow: 0 12px 30px -6px rgba(15, 118, 110, 0.35);
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.15);
    }
    .payment-hero-banner::before {
        content: "";
        position: absolute;
        top: -60px;
        right: -40px;
        width: 220px;
        height: 220px;
        background: radial-gradient(circle, rgba(253, 224, 71, 0.18) 0%, rgba(255, 255, 255, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .hero-tag-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 9999px;
        font-size: 0.775rem;
        font-weight: 600;
        background: rgba(0, 0, 0, 0.28);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #fde047;
    }

    /* Modern Metric Cards */
    .metric-card {
        background: var(--tblr-card-bg, #ffffff);
        border-radius: 16px;
        border: 1px solid var(--tblr-border-color, #e2e8f0);
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
        transition: all 0.25s ease;
        position: relative;
        overflow: hidden;
    }
    .metric-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(0, 0, 0, 0.08);
    }
    .metric-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }
    .metric-icon-box.emerald {
        background: rgba(16, 185, 129, 0.12);
        color: #10b981;
    }
    .metric-icon-box.amber {
        background: rgba(245, 158, 11, 0.12);
        color: #f59e0b;
    }
    .metric-icon-box.rose {
        background: rgba(244, 63, 94, 0.12);
        color: #f43f5e;
    }
    .metric-icon-box.teal {
        background: rgba(15, 118, 110, 0.12);
        color: #0f766e;
    }
    .metric-label {
        font-size: 0.725rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--tblr-muted, #94a3b8);
        margin-bottom: 2px;
    }
    .metric-value {
        font-size: 1.25rem;
        font-weight: 800;
        line-height: 1.2;
        color: var(--tblr-body-color, #1e293b);
        font-variant-numeric: tabular-nums;
    }

    /* Surface Card */
    .modern-surface-card {
        background: var(--tblr-card-bg, #ffffff);
        border-radius: 16px;
        border: 1px solid var(--tblr-border-color, #e2e8f0);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
        overflow: hidden;
    }
    .modern-surface-header {
        background: transparent;
        border-bottom: 1px solid var(--tblr-border-color, rgba(0, 0, 0, 0.06));
        padding: 1.1rem 1.35rem;
    }

    /* Tagihan Item Card (Mobile & Compact) */
    .tagihan-item-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid var(--tblr-border-color, rgba(0, 0, 0, 0.08));
        border-radius: 14px;
        padding: 1.15rem;
        margin-bottom: 0.85rem;
        transition: all 0.2s ease;
    }
    .tagihan-item-card:hover {
        border-color: rgba(15, 118, 110, 0.35);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
    }
    .btn-pay-now {
        background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%);
        color: #ffffff !important;
        font-weight: 700;
        border-radius: 10px;
        padding: 0.6rem 1.25rem;
        border: none;
        box-shadow: 0 4px 14px rgba(15, 118, 110, 0.3);
        transition: all 0.2s ease;
    }
    .btn-pay-now:hover {
        background: linear-gradient(135deg, #115e59 0%, #0f766e 100%);
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(15, 118, 110, 0.45);
    }

    /* Timeline in Recent Payments */
    .payment-timeline-item {
        position: relative;
        padding-left: 28px;
        padding-bottom: 1.25rem;
    }
    .payment-timeline-item:last-child {
        padding-bottom: 0;
    }
    .payment-timeline-item::before {
        content: "";
        position: absolute;
        left: 7px;
        top: 14px;
        bottom: 0;
        width: 2px;
        background: rgba(15, 118, 110, 0.25);
    }
    .payment-timeline-item:last-child::before {
        display: none;
    }
    .payment-timeline-dot {
        position: absolute;
        left: 0;
        top: 4px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 3px solid #10b981;
        background: var(--tblr-card-bg, #ffffff);
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
    }

    /* Dark Mode Polish */
    [data-bs-theme="dark"] .modern-surface-card,
    [data-bs-theme="dark"] .metric-card {
        background: #182234 !important;
        border-color: #283548 !important;
    }
    [data-bs-theme="dark"] .modern-surface-header {
        border-bottom-color: #283548 !important;
    }
    [data-bs-theme="dark"] .tagihan-item-card {
        background: rgba(255, 255, 255, 0.02) !important;
        border-color: #283548 !important;
    }
    [data-bs-theme="dark"] .metric-value {
        color: #f8fafc !important;
    }
    [data-bs-theme="dark"] .payment-timeline-dot {
        background: #182234 !important;
    }

    /* Responsive adjustments */
    @media (max-width: 575.98px) {
        .metric-value {
            font-size: 1rem;
        }
        .metric-icon-box {
            width: 38px;
            height: 38px;
            font-size: 1rem;
        }
        .payment-hero-banner {
            border-radius: 14px;
        }
    }
</style>
@endsection

@section('content')
<div class="page-body mt-2">
    <!-- Welcome Hero Banner -->
    <div class="row mb-3 mb-md-4">
        <div class="col-12">
            <div class="payment-hero-banner p-3 p-md-4">
                <div class="row align-items-center g-3">
                    <div class="col-12 col-md-8 text-center text-md-start">
                        <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-start gap-2 mb-2">
                            <span class="hero-tag-badge">
                                <i class="fas fa-landmark text-warning"></i> Layanan Keuangan Mahasantri
                            </span>
                        </div>
                        <h2 class="mb-1 text-white fw-bold fs-3">
                            Informasi & Pembayaran Tagihan
                        </h2>
                        <p class="mb-0 text-white text-opacity-85 small">
                            Pantau tagihan perkuliahan, riwayat transaksi pembayaran, dan bukti verifikasi resmi secara transparan.
                        </p>
                    </div>
                    <div class="col-12 col-md-4 text-center text-md-end">
                        <a href="{{ route('mahasiswa.payment.history') }}" class="btn btn-sm btn-outline-light px-3 py-2 fw-semibold shadow-sm" style="border-radius: 10px; backdrop-filter: blur(4px);">
                            <i class="fas fa-receipt me-1"></i> Riwayat Lengkap
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(isset($mahasiswa) && $mahasiswa->hasActiveBeasiswa())
        @php
            $activeBeasiswa = $mahasiswa->getActiveBeasiswa();
        @endphp
        <div class="row mb-3">
            <div class="col-12">
                <div class="alert alert-success d-flex align-items-center shadow-sm p-3 border-0" style="background: rgba(16, 185, 129, 0.12); border-left: 5px solid #10b981 !important; border-radius: 12px;">
                    <div class="me-3">
                        <span class="avatar avatar-md bg-success text-white rounded-circle shadow-sm">
                            <i class="fas fa-award fa-lg"></i>
                        </span>
                    </div>
                    <div class="flex-fill">
                        <h5 class="alert-title mb-1 fw-bold text-success">
                            Penerima {{ $activeBeasiswa->label_publik ?: 'Beasiswa' }}
                        </h5>
                        <div class="text-secondary small">
                            @if((float)$activeBeasiswa->nilai_potongan >= 100)
                                Anda mendapatkan pembebasan biaya kuliah <strong>100% (Bebas Biaya / Gratis Penuh)</strong> untuk <strong>Semester {{ $activeBeasiswa->berlaku_mulai_semester }} s.d. {{ $activeBeasiswa->berlaku_sampai_semester }}</strong>.
                            @else
                                Anda mendapatkan potongan biaya kuliah sebesar <strong>{{ (int)$activeBeasiswa->nilai_potongan }}%</strong> untuk <strong>Semester {{ $activeBeasiswa->berlaku_mulai_semester }} s.d. {{ $activeBeasiswa->berlaku_sampai_semester }}</strong>.
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Statistics Grid (4 Cards) -->
    <div class="row g-2 g-md-3 mb-3 mb-md-4">
        <!-- 1. Total Tagihan -->
        <div class="col-6 col-lg-3">
            <div class="metric-card p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="metric-icon-box teal me-2 me-md-3">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <div class="overflow-hidden">
                        <div class="metric-label text-truncate">Total Tagihan</div>
                        <div class="metric-value">{{ $stats['total_tagihan'] }} <span class="small text-muted fw-normal fs-6">Tagihan</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Sudah Dibayar -->
        <div class="col-6 col-lg-3">
            <div class="metric-card p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="metric-icon-box emerald me-2 me-md-3">
                        <i class="fas fa-check-double"></i>
                    </div>
                    <div class="overflow-hidden">
                        <div class="metric-label text-truncate">Sudah Lunas</div>
                        <div class="metric-value text-success">{{ $stats['paid_tagihan'] }} <span class="small text-muted fw-normal fs-6">Lunas</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Belum Dibayar -->
        <div class="col-6 col-lg-3">
            <div class="metric-card p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="metric-icon-box rose me-2 me-md-3">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div class="overflow-hidden">
                        <div class="metric-label text-truncate">Belum Dibayar</div>
                        <div class="metric-value text-danger text-truncate">
                            Rp {{ number_format($stats['pending_amount'], 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Total Dibayar -->
        <div class="col-6 col-lg-3">
            <div class="metric-card p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="metric-icon-box amber me-2 me-md-3">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="overflow-hidden">
                        <div class="metric-label text-truncate">Total Terbayar</div>
                        <div class="metric-value text-teal text-truncate">
                            Rp {{ number_format($stats['total_paid'], 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Row -->
    <div class="row g-3">
        <!-- Left: Tagihan Belum Dibayar -->
        <div class="col-12 col-lg-8">
            <div class="modern-surface-card">
                <div class="modern-surface-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <h5 class="fw-bold m-0 d-flex align-items-center text-teal">
                            <i class="fas fa-money-check-alt me-2"></i> Tagihan Belum Dibayar
                        </h5>
                        <span class="badge bg-teal-lt fw-semibold">{{ $unpaidTagihan->count() }} Menunggu</span>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="refreshStatusBtn" title="Perbarui Status Pembayaran">
                        <i class="fas fa-sync-alt me-1" id="refreshStatusIcon"></i> Refresh
                    </button>
                </div>

                <div class="card-body p-3 p-md-4">
                    @forelse($unpaidTagihan as $tagihan)
                        @php
                            $tagihanName = 'Tagihan Akademik';
                            if (isset($tagihan->desc) && !empty($tagihan->desc)) {
                                $tagihanName = $tagihan->desc;
                            } elseif (isset($tagihan->group->name) && !empty($tagihan->group->name)) {
                                $tagihanName = $tagihan->group->name;
                            } elseif (isset($tagihan->name) && !empty($tagihan->name)) {
                                $tagihanName = $tagihan->name;
                            }

                            $isCicilan = in_array(strtolower($tagihan->status), ['cicilan', 'CICILAN']);
                            $remaining = $isCicilan ? ($tagihan->remaining_amount ?? ($tagihan->amount - ($tagihan->paid_amount ?? 0))) : $tagihan->amount;
                        @endphp

                        <div class="tagihan-item-card">
                            <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-2 pb-2 border-bottom border-secondary border-opacity-10">
                                <div>
                                    <h6 class="fw-bold mb-1 fs-5 text-reset">{{ $tagihanName }}</h6>
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <code class="px-2 py-0 rounded bg-dark bg-opacity-25">{{ $tagihan->code }}</code>
                                        @if($tagihan->due_date)
                                            @php
                                                $isUrgent = $tagihan->due_date->isPast();
                                                $isWarning = $tagihan->due_date->diffInDays() <= 3;
                                            @endphp
                                            <span class="badge {{ $isUrgent ? 'bg-danger-lt' : ($isWarning ? 'bg-warning-lt' : 'bg-info-lt') }}">
                                                <i class="fas fa-clock me-1"></i> Tempo: {{ $tagihan->due_date->format('d M Y') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div>
                                    @if($isCicilan)
                                        <span class="badge bg-warning-lt py-1 px-2 fw-semibold">Cicilan Aktif</span>
                                    @else
                                        <span class="badge bg-danger-lt py-1 px-2 fw-semibold">Belum Dibayar</span>
                                    @endif
                                </div>
                            </div>

                            <div class="row align-items-center g-3 mt-1">
                                <div class="col-12 col-sm-7">
                                    <div class="small text-muted mb-1 font-monospace">Nominal Yang Harus Dibayar:</div>
                                    <div class="fs-2 fw-bold text-danger font-monospace">
                                        Rp {{ number_format($remaining, 0, ',', '.') }}
                                    </div>
                                    @if($isCicilan && $tagihan->paid_amount > 0)
                                        <div class="small text-muted mt-1">
                                            Total: Rp {{ number_format($tagihan->amount, 0, ',', '.') }} &bull; 
                                            <span class="text-success"><i class="fas fa-check-circle me-1"></i>Terbayar: Rp {{ number_format($tagihan->paid_amount, 0, ',', '.') }}</span>
                                        </div>
                                    @endif
                                    @if($tagihan->hasBeasiswa() && $tagihan->original_amount > 0)
                                        <div class="small text-success mt-1">
                                            <i class="fas fa-tag me-1"></i> Potongan Beasiswa ({{ $tagihan->beasiswa_persen }}%): -Rp {{ number_format($tagihan->potongan_beasiswa, 0, ',', '.') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-12 col-sm-5 text-sm-end">
                                    <a href="{{ route('mahasiswa.payment.create', $tagihan->id) }}" class="btn btn-pay-now w-100 py-2 d-inline-flex align-items-center justify-content-center gap-2">
                                        <i class="fas fa-credit-card"></i>
                                        <span>Bayar Sekarang</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <div class="avatar avatar-xl bg-success-lt rounded-circle mb-3 mx-auto shadow-sm">
                                <i class="fas fa-check-circle fa-2x text-success"></i>
                            </div>
                            <h4 class="fw-bold mb-1">Alhamdulillah, Semua Tagihan Lunas</h4>
                            <p class="text-muted small mb-0">Tidak ada tanggungan tagihan akademik yang menunggu pembayaran.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right: Pembayaran Terbaru -->
        <div class="col-12 col-lg-4">
            <div class="modern-surface-card h-100">
                <div class="modern-surface-header d-flex align-items-center justify-content-between">
                    <h5 class="fw-bold m-0 d-flex align-items-center text-teal">
                        <i class="fas fa-history me-2"></i> Pembayaran Terbaru
                    </h5>
                    <a href="{{ route('mahasiswa.payment.history') }}" class="small text-decoration-none fw-semibold">
                        Lihat Semua <i class="fas fa-chevron-right ms-1"></i>
                    </a>
                </div>

                <div class="card-body p-3 p-md-4">
                    @forelse($paymentHistory->take(5) as $payment)
                        @php
                            $paymentName = 'Tagihan';
                            if (isset($payment->tagihan)) {
                                if (isset($payment->tagihan->desc) && !empty($payment->tagihan->desc)) {
                                    $paymentName = $payment->tagihan->desc;
                                } elseif (isset($payment->tagihan->group->name) && !empty($payment->tagihan->group->name)) {
                                    $paymentName = $payment->tagihan->group->name;
                                } elseif (isset($payment->tagihan->name) && !empty($payment->tagihan->name)) {
                                    $paymentName = $payment->tagihan->name;
                                }
                            }
                            $paidAmt = (float)($payment->paid_amount ?: $payment->total_amount ?: 0);
                            $isCicilan = $payment->paid_amount > 0 && $payment->paid_amount < $payment->total_amount;
                        @endphp

                        <div class="payment-timeline-item">
                            <div class="payment-timeline-dot"></div>
                            <div class="p-2 rounded" style="background: rgba(255, 255, 255, 0.02); border: 1px solid var(--tblr-border-color, rgba(0,0,0,0.06));">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <div class="fw-bold small text-truncate pe-2">{{ $paymentName }}</div>
                                    <div class="fw-bold text-success small font-monospace">
                                        Rp {{ number_format($paidAmt, 0, ',', '.') }}
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center text-muted" style="font-size: 0.75rem;">
                                    <span>
                                        <i class="far fa-clock me-1"></i>{{ $payment->created_at->format('d M Y H:i') }}
                                    </span>
                                    <div>
                                        @if($isCicilan)
                                            <span class="badge bg-info-lt py-0 px-2">Cicilan</span>
                                        @elseif(in_array($payment->status, ['verified', 'paid', 'sukses']))
                                            <span class="badge bg-success-lt py-0 px-2">Lunas</span>
                                        @elseif($payment->status === 'pending')
                                            <span class="badge bg-warning-lt py-0 px-2">Pending</span>
                                        @else
                                            <span class="badge bg-secondary-lt py-0 px-2">{{ ucfirst($payment->status) }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-receipt fa-2x mb-2 opacity-50"></i>
                            <div class="small">Belum ada riwayat pembayaran tercatat.</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('custom-js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const refreshBtn = document.getElementById('refreshStatusBtn');
    const refreshIcon = document.getElementById('refreshStatusIcon');

    if (refreshBtn) {
        refreshBtn.addEventListener('click', function() {
            if (refreshIcon) refreshIcon.classList.add('fa-spin');
            refreshBtn.disabled = true;

            setTimeout(function() {
                window.location.reload();
            }, 500);
        });
    }
});
</script>
@endsection
