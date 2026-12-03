@extends('central.backpage.core-backpage-mahasiswa')

@section('title')
    Kwitansi Pembayaran - {{ config('app.name') }}
@endsection

@section('content')
<div class="page-content">
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-receipt text-primary me-1"></i> Kwitansi Pembayaran
                    </h4>
                    <div class="btn-group">
                        <a href="{{ route('mahasiswa.payment.show', $transaction->id) }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <a href="{{ route('mahasiswa.payment.receipt', $transaction->id) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-download me-1"></i> Download PDF
                        </a>
                    </div>
                </div>
                
                <div class="card-body p-0 receipt-wrapper-bg">
                    <!-- Receipt Content -->
                    <div id="receipt-content" class="receipt-web-view">
                        <style>
                            .receipt-wrapper-bg {
                                background: #f1f5f9;
                                padding: 25px 15px;
                            }

                            .receipt-web-view {
                                background: #ffffff !important;
                                padding: 35px 40px;
                                font-family: 'Times New Roman', serif;
                                color: #000000 !important;
                                line-height: 1.4;
                                font-size: 12px;
                                max-width: 210mm;
                                margin: 0 auto;
                                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
                                border: 1px solid #e2e8f0;
                                border-radius: 4px;
                            }
                            
                            .receipt-header {
                                text-align: center;
                                border-bottom: 2px solid #000000;
                                padding-bottom: 15px;
                                margin-bottom: 20px;
                            }
                            
                            .institution-name {
                                font-size: 18px;
                                font-weight: bold;
                                color: #000000;
                                margin-bottom: 5px;
                            }
                            
                            .institution-address {
                                font-size: 11px;
                                color: #000000;
                                margin-bottom: 3px;
                            }
                            
                            .receipt-title {
                                font-size: 16px;
                                font-weight: bold;
                                color: #000000;
                                margin-top: 15px;
                                text-transform: uppercase;
                                letter-spacing: 1px;
                                text-decoration: underline;
                            }
                            
                            .receipt-info {
                                display: grid;
                                grid-template-columns: 1fr 1fr;
                                gap: 20px;
                                margin-bottom: 20px;
                            }
                            
                            .info-section h5 {
                                color: #000000;
                                font-weight: bold;
                                margin-bottom: 10px;
                                border-bottom: 1px solid #000000;
                                padding-bottom: 3px;
                                font-size: 13px;
                            }
                            
                            .info-item {
                                display: flex;
                                margin-bottom: 6px;
                            }
                            
                            .info-label {
                                font-weight: bold;
                                width: 120px;
                                color: #000000;
                                font-size: 11px;
                            }
                            
                            .info-value {
                                flex: 1;
                                color: #000000;
                                font-size: 11px;
                            }
                            
                            .payment-table {
                                width: 100%;
                                border-collapse: collapse;
                                margin-bottom: 15px;
                                border: 1px solid #000000;
                            }
                            
                            .payment-table th {
                                background: #f0f0f0;
                                color: #000000;
                                padding: 8px;
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid #000000;
                                font-size: 11px;
                            }
                            
                            .payment-table td {
                                padding: 8px;
                                border: 1px solid #000000;
                                font-size: 11px;
                                color: #000000;
                            }
                            
                            .payment-table .amount {
                                text-align: right;
                                font-weight: bold;
                                font-family: 'Times New Roman', serif;
                            }
                            
                            .total-row {
                                background: #f0f0f0;
                                font-weight: bold;
                                font-size: 12px;
                            }
                            
                            .amount-words {
                                background: #f9f9f9;
                                border: 1px solid #000000;
                                padding: 10px;
                                text-align: center;
                                margin-bottom: 15px;
                                font-style: italic;
                                font-size: 11px;
                                color: #000000;
                            }
                            
                            .payment-method-info {
                                background: #f9f9f9;
                                border: 1px solid #000000;
                                padding: 10px;
                                margin-bottom: 15px;
                            }
                            
                            .payment-method-info h5 {
                                color: #000000;
                                margin-bottom: 8px;
                                font-size: 12px;
                            }
                            
                            .signatures {
                                display: grid;
                                grid-template-columns: 1fr 1fr;
                                gap: 30px;
                                margin-top: 15px;
                            }
                            
                            .signature-box {
                                text-align: center;
                            }
                            
                            .signature-title {
                                font-weight: bold;
                                margin-bottom: 5px;
                                color: #000000;
                                font-size: 11px;
                            }
                            
                            .signature-date {
                                font-size: 10px;
                                color: #000000;
                                margin-bottom: 30px;
                            }
                            
                            .signature-name {
                                font-weight: bold;
                                border-top: 1px solid #000000;
                                padding-top: 5px;
                                color: #000000;
                                font-size: 11px;
                            }
                            
                            .footer {
                                margin-top: 15px;
                                text-align: center;
                                font-size: 9px;
                                color: #666666;
                                border-top: 1px solid #cccccc;
                                padding-top: 10px;
                            }
                            
                            .footer p {
                                margin: 2px 0;
                                color: #666666;
                                font-weight: normal;
                            }
                            
                            .footer strong {
                                color: #222222;
                                font-weight: bold;
                            }
                            
                            .status-badge {
                                display: inline-block;
                                padding: 4px 8px;
                                border-radius: 3px;
                                font-size: 10px;
                                font-weight: bold;
                                text-transform: uppercase;
                            }
                            
                            .status-badge.badge-lunas {
                                background: #198754;
                                color: #ffffff !important;
                            }
                            
                            .status-badge.badge-cicilan {
                                background: #0d6efd;
                                color: #ffffff !important;
                            }
                            
                            @media (max-width: 768px) {
                                .receipt-wrapper-bg {
                                    padding: 12px 6px;
                                }
                                .receipt-web-view {
                                    padding: 18px 14px;
                                    font-size: 11px;
                                    box-shadow: none;
                                    border-radius: 0;
                                }
                                .receipt-info {
                                    grid-template-columns: 1fr;
                                    gap: 15px;
                                }
                                .signatures {
                                    grid-template-columns: 1fr;
                                    gap: 20px;
                                }
                                .card-header .btn-group {
                                    width: 100%;
                                    display: flex;
                                }
                                .card-header .btn-group .btn {
                                    flex: 1;
                                    justify-content: center;
                                }
                            }

                            /* Dark Mode Styling: Kwitansi TETAP BERSIH PUTIH sebagai bentuk kertas dokumen */
                            [data-bs-theme="dark"] .receipt-wrapper-bg {
                                background-color: #0b1320 !important;
                                padding: 25px 15px !important;
                            }

                            [data-bs-theme="dark"] .receipt-web-view {
                                background: #ffffff !important;
                                color: #000000 !important;
                                border: 1px solid #cbd5e1 !important;
                                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6) !important;
                            }

                            [data-bs-theme="dark"] .receipt-web-view * {
                                color: #000000 !important;
                                border-color: #000000 !important;
                            }

                            [data-bs-theme="dark"] .receipt-web-view .payment-table th,
                            [data-bs-theme="dark"] .receipt-web-view .total-row {
                                background: #f0f0f0 !important;
                                color: #000000 !important;
                                border-color: #000000 !important;
                            }

                            [data-bs-theme="dark"] .receipt-web-view .payment-table td {
                                background: transparent !important;
                                color: #000000 !important;
                                border-color: #000000 !important;
                            }

                            [data-bs-theme="dark"] .receipt-web-view .amount-words,
                            [data-bs-theme="dark"] .receipt-web-view .payment-method-info {
                                background: #f9f9f9 !important;
                                color: #000000 !important;
                                border: 1px solid #000000 !important;
                            }

                            [data-bs-theme="dark"] .receipt-web-view .info-section h5 {
                                color: #000000 !important;
                                border-bottom: 1px solid #000000 !important;
                            }

                            [data-bs-theme="dark"] .receipt-web-view .status-badge {
                                background: #000000 !important;
                                color: #ffffff !important;
                                border: none !important;
                            }

                            [data-bs-theme="dark"] .receipt-web-view .footer p,
                            [data-bs-theme="dark"] .receipt-web-view .footer strong {
                                color: #555555 !important;
                            }

                            [data-bs-theme="dark"] .receipt-web-view img {
                                background-color: transparent !important;
                                padding: 0 !important;
                                border-radius: 0 !important;
                            }

                            /* Print Styles */
                            @media print {
                                .receipt-wrapper-bg {
                                    background: transparent !important;
                                    padding: 0 !important;
                                }
                                .receipt-web-view, .receipt-web-view * {
                                    background: transparent !important;
                                    color: #000000 !important;
                                    border-color: #000000 !important;
                                    box-shadow: none !important;
                                }
                                .receipt-web-view img {
                                    background-color: transparent !important;
                                    padding: 0 !important;
                                }
                                .status-badge {
                                    background: #000000 !important;
                                    color: #ffffff !important;
                                    border: none !important;
                                }
                            }
                        </style>
                        
                        <!-- Header with Official Letterhead -->
                        <div class="receipt-header">
                            @php 
                                use Illuminate\Support\Facades\Storage; 
                                $webs = $webs ?? \App\Models\Pengaturan\WebSetting::getSettings();
                            @endphp

                            @if($webs && $webs->kop_surat)
                                @php
                                    $relPath = 'images/kop-surat/'.$webs->kop_surat;
                                    $kopSuratUrl = Storage::disk('public')->exists($relPath) ? asset('storage/' . $relPath) : null;
                                @endphp

                                @if($kopSuratUrl)
                                    <img src="{{ $kopSuratUrl }}" alt="Kop Surat" fetchpriority="high" decoding="async" style="max-width:100%;height:auto;margin-bottom:20px;">
                                @else
                                    {{-- Fallback: teks --}}
                                    <div style="text-align:center;margin-bottom:20px;">
                                        <h2 style="margin:5px 0;font-size:24px;color:#007bff;font-weight:bold;">{{ $webs->school_name ?? 'NAMA INSTITUSI' }}</h2>
                                        <p style="margin:2px 0;font-size:14px;color:#666;">{{ $webs->school_address ?? 'Alamat Institusi' }}</p>
                                        <p style="margin:2px 0;font-size:14px;color:#666;">
                                            @if($webs->school_phone)Telp: {{ $webs->school_phone }}@endif
                                            @if($webs->school_email) | Email: {{ $webs->school_email }}@endif
                                        </p>
                                    </div>
                                @endif
                            @else
                                {{-- Default header jika tidak ada kop surat --}}
                                <div style="text-align:center;margin-bottom:20px;">
                                    @php
                                        $logoUrl = null;
                                        if($webs && $webs->school_logo_vert){
                                            $logoRel = ltrim(str_replace(Storage::url(''), '', $webs->school_logo_vert), '/');
                                            if(Storage::disk('public')->exists($logoRel)){
                                                $logoUrl = asset('storage/' . $logoRel);
                                            }
                                        }
                                    @endphp

                                    @if($logoUrl)
                                        <img src="{{ $logoUrl }}" alt="Logo" fetchpriority="high" decoding="async" style="height:80px;margin-bottom:10px;">
                                    @endif

                                    <h2 style="margin:5px 0;font-size:24px;color:#007bff;font-weight:bold;">{{ $webs->school_name ?? 'NAMA INSTITUSI' }}</h2>
                                    <p style="margin:2px 0;font-size:14px;color:#666;">{{ $webs->school_address ?? 'Alamat Institusi' }}</p>
                                    <p style="margin:2px 0;font-size:14px;color:#666;">
                                        @if($webs->school_phone)Telp: {{ $webs->school_phone }}@endif
                                        @if($webs->school_email) | Email: {{ $webs->school_email }}@endif
                                    </p>
                                </div>
                            @endif
                            
                            <div class="receipt-title">KWITANSI PEMBAYARAN</div>
                        </div>
                        
                        @php
                            $isAccumulated = (bool) ($is_accumulated_installment ?? false);
                            $fee = (int) ($transaction->fee_amount ?? 0);
                            $paidAmount = $isAccumulated 
                                ? (int) ($receipt->amount ?? 0) 
                                : (int) ($transaction->paid_amount ?: $receipt->amount ?: $transaction->total_amount ?: $transaction->amount ?: 0);
                            $billTotal = (int) ($tagihan->amount ?? $transaction->total_amount ?? $paidAmount);
                            $tagihanRemaining = isset($tagihan->remaining_amount) ? (int) $tagihan->remaining_amount : max(0, $billTotal - $paidAmount);

                            $isCicilan = false;
                            if ($isAccumulated) {
                                $isCicilan = $tagihanRemaining > 0;
                            } else {
                                $isCicilan = (bool) data_get($transaction->metadata, 'is_installment', false)
                                    || (bool) ($tagihan->is_installment ?? false)
                                    || strtolower($tagihan->status ?? '') === 'cicilan'
                                    || ($paidAmount > 0 && $billTotal > $paidAmount && $tagihanRemaining > 0);
                            }

                            $receiptDate = (isset($transaction) && !empty($transaction->paid_at))
                                ? \Carbon\Carbon::parse($transaction->paid_at)
                                : ((isset($tagihan) && !empty($tagihan->paid_at)) ? \Carbon\Carbon::parse($tagihan->paid_at) : ($receipt->created_at ?? now()));
                            
                            $isBeasiswa = (isset($tagihan) && ($tagihan->potongan_beasiswa >= ($tagihan->original_amount ?: $tagihan->amount) || ($tagihan->beasiswa_persen >= 100)))
                                || (bool) data_get($receipt->receipt_data, 'is_beasiswa', false);
                        @endphp

                        <!-- Receipt Information -->
                        <div class="receipt-info">
                            <div class="info-section">
                                <h5>Informasi Kwitansi</h5>
                                <div class="info-item">
                                    <span class="info-label">Nomor Kwitansi:</span>
                                    <span class="info-value">{{ $receipt->receipt_number }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Kode Kwitansi:</span>
                                    <span class="info-value">{{ $receipt->receipt_code }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Tanggal:</span>
                                    <span class="info-value">{{ $receiptDate->locale('id')->translatedFormat('d F Y') }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Status:</span>
                                    <span class="info-value">
                                        @if($isBeasiswa)
                                            <span class="status-badge" style="background: #198754; color: #fff;">BEASISWA 100%</span>
                                        @elseif($isCicilan)
                                            <span class="status-badge badge-cicilan">CICILAN</span>
                                        @else
                                            <span class="status-badge badge-lunas">LUNAS</span>
                                        @endif
                                    </span>
                                </div>
                            </div>
                            
                            <div class="info-section">
                                <h5>Data Mahasiswa</h5>
                                <div class="info-item">
                                    <span class="info-label">Nama:</span>
                                    <span class="info-value">{{ $mahasiswa->name ?? '-' }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">NIM:</span>
                                    <span class="info-value">{{ $mahasiswa->numb_nim ?? '-' }}</span>
                                </div>
                                @if(isset($mahasiswa->program_studi) && $mahasiswa->program_studi)
                                <div class="info-item">
                                    <span class="info-label">Program Studi:</span>
                                    <span class="info-value">{{ $mahasiswa->program_studi }}</span>
                                </div>
                                @endif
                                @if(isset($mahasiswa->fakultas) && $mahasiswa->fakultas)
                                <div class="info-item">
                                    <span class="info-label">Fakultas:</span>
                                    <span class="info-value">{{ $mahasiswa->fakultas }}</span>
                                </div>
                                @endif
                                <div class="info-item">
                                    <span class="info-label">Kode Transaksi:</span>
                                    <span class="info-value">{{ $transaction->transaction_code ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Payment Details -->
                        <table class="payment-table">
                            <thead>
                                <tr>
                                    <th style="width: 50%">Keterangan</th>
                                    <th style="width: 25%">Jenis Tagihan</th>
                                    <th style="width: 25%">Jumlah (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        @php
                                            // Get the proper payment description using dynamic naming
                                            $paymentDescription = 'Pembayaran Akademik';
                                            if (isset($tagihan->desc) && !empty($tagihan->desc)) {
                                                $paymentDescription = 'Pembayaran ' . $tagihan->desc;
                                            } elseif (isset($tagihan->group->name)) {
                                                // Fallback to group name if desc is not available
                                                $groupName = $tagihan->group->name;
                                                $paymentDescription = 'Pembayaran ' . explode(' - ', $groupName)[0];
                                            } elseif (isset($receipt->description)) {
                                                $paymentDescription = $receipt->description;
                                            }
                                        @endphp
                                        {{ $paymentDescription }}
                                        @if($isCicilan)
                                            <div style="font-size: 10px; color: #555555; font-style: italic; margin-top: 2px;">
                                                (Pembayaran Cicilan)
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            // Extract only the main category for jenis tagihan
                                            $jenisTagihan = 'Akademik';
                                            if (isset($tagihan->desc) && !empty($tagihan->desc)) {
                                                $fullDesc = $tagihan->desc;
                                                // Extract main category (e.g., "SPP Semester" from "SPP-Semester 5 - 2026/2027 Ganjil")
                                                if (strpos($fullDesc, '-') !== false) {
                                                    $parts = explode('-', $fullDesc);
                                                    $jenisTagihan = trim($parts[0]);
                                                    // Add the type if it exists (e.g., "Semester" from "SPP-Semester")
                                                    if (count($parts) > 1) {
                                                        $secondPart = trim($parts[1]);
                                                        // Extract just the type without number/year (e.g., "Semester" from "Semester 5 - 2026/2027 Ganjil")
                                                        if (strpos($secondPart, ' ') !== false) {
                                                            $typeParts = explode(' ', $secondPart);
                                                            $jenisTagihan .= ' ' . $typeParts[0];
                                                        } else {
                                                            $jenisTagihan .= ' ' . $secondPart;
                                                        }
                                                    }
                                                } else {
                                                    // If no dash, try to extract first two words
                                                    $words = explode(' ', $fullDesc);
                                                    if (count($words) >= 2) {
                                                        $jenisTagihan = $words[0] . ' ' . $words[1];
                                                    } else {
                                                        $jenisTagihan = $words[0];
                                                    }
                                                }
                                            } elseif (isset($tagihan->group->name)) {
                                                // Fallback to group name if desc is not available
                                                $groupName = $tagihan->group->name;
                                                $jenisTagihan = explode(' - ', $groupName)[0];
                                                $jenisTagihan = str_replace('-', ' ', $jenisTagihan);
                                            }
                                        @endphp
                                        {{ $jenisTagihan }}
                                    </td>
                                    <td class="amount">{{ number_format($paidAmount, 0, ',', '.') }}</td>
                                </tr>
                                @if(isset($transaction->fee_amount) && $transaction->fee_amount > 0)
                                <tr>
                                    <td>Biaya Administrasi</td>
                                    <td>-</td>
                                    <td class="amount">{{ number_format($transaction->fee_amount, 0, ',', '.') }}</td>
                                </tr>
                                @endif
                                <tr class="total-row">
                                    <td colspan="2"><strong>TOTAL PEMBAYARAN</strong></td>
                                    <td class="amount"><strong>{{ number_format($paidAmount + $fee, 0, ',', '.') }}</strong></td>
                                </tr>
                            </tbody>
                        </table>
                        
                        <!-- Amount in Words -->
                        <div class="amount-words">
                            <strong>Terbilang:</strong><br>
                            {{ $receipt->getAmountInWords($paidAmount + $fee) }}
                        </div>

                        @if($isCicilan && isset($tagihan))
                        <div class="cicilan-info-box" style="margin: 12px 0 15px 0; padding: 10px 14px; background: #fafafa; border: 1px solid #d0d0d0; border-left: 3px solid #333333; border-radius: 2px; font-size: 11px;">
                            <div style="font-weight: bold; color: #222222; margin-bottom: 6px; text-transform: uppercase; font-size: 10px; letter-spacing: 0.5px;">
                                Rincian Status Tagihan (Cicilan)
                            </div>
                            <div style="display: flex; justify-content: space-between; padding: 2px 0;">
                                <span style="color: #495057;">Total Kewajiban Tagihan:</span>
                                <strong>Rp {{ number_format($billTotal, 0, ',', '.') }}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; padding: 2px 0;">
                                <span style="color: #495057;">Total Sudah Terbayar:</span>
                                <strong style="color: #198754;">Rp {{ number_format($tagihan->paid_amount ?: $paidAmount, 0, ',', '.') }}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; padding: 2px 0; border-top: 1px dashed #d0d0d0; margin-top: 4px; padding-top: 4px;">
                                <span style="color: #495057;">Sisa Tagihan Belum Dibayar:</span>
                                <strong style="color: #dc3545;">Rp {{ number_format($tagihanRemaining, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                        @endif
                        
                        <!-- Payment Method Information -->
                        @if(isset($transaction->paymentMethod))
                        <div class="payment-method-info">
                            <h5>Informasi Pembayaran</h5>
                            <div class="info-item">
                                <span class="info-label">Metode Pembayaran:</span>
                                <span class="info-value">{{ $transaction->paymentMethod->name }}</span>
                            </div>
                            @if(isset($transaction->bankAccount))
                            <div class="info-item">
                                <span class="info-label">Bank Tujuan:</span>
                                <span class="info-value">{{ $transaction->bankAccount->bank_name }} - {{ $transaction->bankAccount->account_number }}</span>
                            </div>
                            @endif
                            @if(isset($transaction->paid_at))
                        <div class="info-item">
                            <span class="info-label">Tanggal Pembayaran:</span>
                            <span class="info-value">
                                @php
                                    $paidAt = \Carbon\Carbon::parse($transaction->paid_at);
                                    $hasTime = $paidAt->format('H:i:s') !== '00:00:00';
                                    $formattedPaidAt = $paidAt->locale('id')->translatedFormat($hasTime ? 'd F Y H:i' : 'd F Y');
                                @endphp
                                {{ $formattedPaidAt }}
                            </span>
                        </div>
                        @endif
                        </div>
                        @endif
                        
                        <!-- Signatures -->
                        <div class="signatures">
                            <div class="signature-box">
                                <div class="signature-title">Yang Menerima</div>
                                <div class="signature-date">Telaga Langsat, {{ $receiptDate->locale('id')->translatedFormat('d F Y') }}</div>
                                <div class="signature-name">Bagian Keuangan</div>
                            </div>
                            
                            <div class="signature-box">
                                <div class="signature-title">Yang Membayar</div>
                                <div class="signature-date">Telaga Langsat, {{ $receiptDate->locale('id')->translatedFormat('d F Y') }}</div>
                                <div class="signature-name">{{ $mahasiswa->name ?? 'Mahasiswa' }}</div>
                            </div>
                        </div>
                        
                        <!-- Footer -->
                        <div class="footer">
                            <p><strong>KWITANSI RESMI</strong> - Dokumen ini sah untuk keperluan administrasi</p>
                            <p><strong>Kode Verifikasi:</strong> {{ $receipt->receipt_code }} | Dicetak: {{ $generated_at->locale('id')->translatedFormat('d/m/Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
