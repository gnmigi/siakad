<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Models\Mahasantri;
use App\Models\Keuangan\TagihanKuliah;
use App\Models\Keuangan\PaymentTransaction;
use App\Models\Keuangan\PaymentMethod;
use App\Models\Keuangan\BankAccount;
use App\Services\GeminiOcrService;
use App\Services\PaymentVerificationService;
use App\Models\Pengaturan\WebSetting;
use Carbon\Carbon;
use Exception;

class WhatsAppWebhookController extends Controller
{
    protected $geminiOcr;
    protected $verificationService;

    public function __construct(GeminiOcrService $geminiOcr, PaymentVerificationService $verificationService)
    {
        $this->geminiOcr = $geminiOcr;
        $this->verificationService = $verificationService;
    }

    /**
     * Handle incoming WhatsApp Webhook
     */
    public function handle(Request $request)
    {
        Log::info('📞 WhatsApp Webhook Received', [
            'ip' => $request->ip(),
            'headers' => $request->headers->all(),
            'body_preview' => substr($request->getContent(), 0, 500)
        ]);

        // 1. Authenticate webhook request
        $webhookToken = config('services.whatsapp.webhook_key') ?: config('services.wa_webhook_token');
        // Accept token from X-Webhook-Token header or 'token' query param
        $requestToken = $request->header('X-Webhook-Token') ?? $request->query('token');

        if (empty($webhookToken) || !is_string($requestToken) || !hash_equals((string) $webhookToken, $requestToken)) {
            Log::warning('⚠️ Unauthorized WhatsApp Webhook attempt', [
                'received_token' => $requestToken
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Invalid webhook token.'
            ], 401);
        }

        try {
            // 2. Parse payload fields (Flexible handling for direct payloads or Evolution API)
            $parsedPayload = $this->parsePayload($request);
            $senderPhone = $parsedPayload['sender'];
            $senderClean = explode(':', explode('@', $senderPhone)[0])[0];
            $senderClean = preg_replace('/[^0-9]/', '', $senderClean);

            // Extract potential NIM in message text (6-15 digits)
            $detectedNim = null;
            $mhsByNim = null;
            if (!empty($parsedPayload['text'])) {
                if (preg_match('/\b[0-9]{6,15}\b/', $parsedPayload['text'], $matches)) {
                    $detectedNim = $matches[0];
                    $mhsByNim = Mahasantri::where('numb_nim', $detectedNim)->first();
                    if ($mhsByNim && !empty($senderClean)) {
                        Cache::put("wa_active_student_{$senderClean}", $mhsByNim->id, now()->addMinutes(10));
                        Log::info("📌 Cached active student {$mhsByNim->name} ({$detectedNim}) for sender {$senderClean}");
                    }
                }
            }

            // Handle billing query request
            if ($request->input('is_query') || ($parsedPayload['is_query'] ?? false)) {
                $mahasiswa = $this->findMahasiswa($parsedPayload['sender'], $parsedPayload['text'] ?? '');
                
                if (!$mahasiswa) {
                    // Check if NIM is present in query to provide helpful security instructions
                    if ($detectedNim && $mhsByNim) {
                        $this->sendWhatsAppReply(
                            $parsedPayload['sender_jid'] ?? $parsedPayload['sender'], 
                            'Untuk keamanan tautan baru, silakan kirim ulang dengan format: cek tagihan [NIM] [4 digit terakhir nomor HP Anda yang terdaftar di SIAKAD] (contoh: cek tagihan ' . $detectedNim . ' 6763).'
                        );
                        return response()->json([
                            'success' => false,
                            'message' => 'NIM match found but PIN verification required.'
                        ], 422);
                    }

                    $this->sendWhatsAppReply(
                        $parsedPayload['sender_jid'] ?? $parsedPayload['sender'], 
                        'Maaf, sistem tidak dapat mengidentifikasi data mahasiswa Anda dari nomor WhatsApp ini. Silakan kirim ulang pesan cek tagihan dengan mencantumkan NIM Anda (contoh: cek tagihan NIM 12345678).'
                    );
                    return response()->json([
                        'success' => false,
                        'message' => 'Student not identified for query'
                    ], 422);
                }

                // Query bills
                $tagihans = TagihanKuliah::where('mahasiswa_id', $mahasiswa->id)
                    ->whereIn('status', [TagihanKuliah::PAYMENT_PENDING, 'Cicilan', 'cicilan', 'CICILAN'])
                    ->orderBy('due_date', 'asc')
                    ->get();

                $reply = "🕌 *INFORMASI TAGIHAN & DEPOSIT*\n\n" .
                         "👤 *Nama:* {$mahasiswa->name}\n" .
                         "🆔 *NIM:* " . ($mahasiswa->numb_nim ?? '-') . "\n" .
                         "💼 *Deposit Saldo:* Rp " . number_format($mahasiswa->deposit_balance ?? 0, 0, ',', '.') . "\n\n";

                if ($tagihans->isEmpty()) {
                    $reply .= "✅ *Status:* Alhamdulillah, Anda tidak memiliki tagihan aktif yang perlu dibayar saat ini.";
                } else {
                    $reply .= "📋 *Daftar Tagihan Aktif:*\n";
                    $totalPending = 0;
                    foreach ($tagihans as $index => $t) {
                        $remaining = (float)($t->remaining_amount ?? $t->amount);
                        $totalPending += $remaining;
                        $tagihanTitle = !empty(trim($t->desc ?? '')) 
                            ? trim($t->desc) 
                            : ($t->group->billingTemplate->name ?? $t->group->name ?? 'Tagihan Kuliah');
                        
                        $reply .= ($index + 1) . ". *{$tagihanTitle}*\n" .
                                  "   • Sisa Tagihan: Rp " . number_format($remaining, 0, ',', '.') . "\n";
                    }
                    $reply .= "\n💵 *Total Harus Dibayar:* Rp " . number_format($totalPending, 0, ',', '.') . "\n\n" .
                              "_Untuk konfirmasi bayar, silakan kirim foto/screenshot struk bukti transfer._";
                }

                $this->sendWhatsAppReply($parsedPayload['sender_jid'] ?? $parsedPayload['sender'], $reply);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Billing query processed.'
                ]);
            }

            // A. Pesan TANPA Media Gambar (Teks Biasa)
            if (!$parsedPayload['has_media']) {
                // 0. Perintah verifikasi pembayaran langsung dari Admin Keuangan via WA (ACC / TOLAK)
                $rawText = trim((string)($parsedPayload['text'] ?? ''));
                if ($request->boolean('is_admin_verification') || preg_match('/^(ACC|SETUJU|KONFIRMASI|APPROVE|TOLAK|REJECT)(?:\s+|$)/i', $rawText)) {
                    return $this->handleAdminVerificationCommand($parsedPayload, $request);
                }

                // 1. Cek apakah ada bukti transfer tertunda (pending receipt) dari pengirim ini yang menunggu NIM
                $pendingReceipt = !empty($senderClean) ? Cache::get("wa_pending_receipt_{$senderClean}") : null;
                if ($pendingReceipt) {
                    if ($detectedNim && !empty($mhsByNim)) {
                        Cache::forget("wa_pending_receipt_{$senderClean}");
                        Cache::put("wa_active_student_{$senderClean}", $mhsByNim->id, now()->addMinutes(10));

                        $imageContent = null;
                        if (!empty($pendingReceipt['temp_path']) && Storage::disk('local')->exists($pendingReceipt['temp_path'])) {
                            $imageContent = Storage::disk('local')->get($pendingReceipt['temp_path']);
                            Storage::disk('local')->delete($pendingReceipt['temp_path']);
                        } elseif (!empty($pendingReceipt['image_content'])) {
                            $imageContent = $pendingReceipt['image_content'];
                        }

                        if (!empty($imageContent)) {
                            Log::info("🔗 Paired pending receipt with student {$mhsByNim->name} ({$detectedNim}) for sender {$senderClean}");
                            return $this->processVerification(
                                $mhsByNim, 
                                $imageContent, 
                                $pendingReceipt['proof_hash'], 
                                $parsedPayload
                            );
                        }
                    } else {
                        $this->sendWhatsAppReply(
                            $parsedPayload['sender_jid'] ?? $parsedPayload['sender'],
                            "📸 Bukti transfer Anda sebelumnya sudah kami simpan.\n\nNamun NIM *" . ($detectedNim ?: 'yang Anda kirimkan') . "* tidak ditemukan di SIAKAD. Mohon kirimkan nomor NIM mahasiswa yang terdaftar (contoh: 25030610905)."
                        );
                        return response()->json([
                            'success' => false,
                            'message' => 'Pending receipt exists, but valid student NIM was not found.'
                        ], 422);
                    }
                }

                // 2. Jika pengirim mengirimkan NIM terlebih dahulu (sebelum meneruskan struk)
                if ($detectedNim && !empty($mhsByNim)) {
                    $reply = "👤 *Data Mahasiswa Ditemukan:*\n" .
                             "• *Nama:* {$mhsByNim->name}\n" .
                             "• *NIM:* {$mhsByNim->numb_nim}\n\n" .
                             "Silakan kirimkan atau teruskan foto/struk bukti transfer sekarang untuk memproses verifikasi pembayarannya.";
                    $this->sendWhatsAppReply($parsedPayload['sender_jid'] ?? $parsedPayload['sender'], $reply);
                    return response()->json([
                        'success' => true,
                        'message' => 'Student identified via NIM. Waiting for receipt image.'
                    ]);
                }

                Log::info('ℹ️ Webhook message has no image media attachment and no pending receipt. Ignoring.');
                return response()->json([
                    'success' => true,
                    'message' => 'Message ignored: no image media attachment found.'
                ]);
            }

            // B. Pesan DENGAN Media Gambar (Struk Transfer)
            Log::info('📥 Parsed Webhook Payload with media', [
                'sender' => $parsedPayload['sender'],
                'message_text' => $parsedPayload['text'],
                'media_type' => $parsedPayload['media_type']
            ]);

            // 1. Download konten gambar
            $imageContent = $this->downloadMedia($parsedPayload);
            if (empty($imageContent)) {
                Log::error('❌ Failed to download or retrieve image content from webhook');
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to retrieve image content or empty image'
                ], 422);
            }

            // Hitung hash bukti transfer untuk idempotency check
            $proofHash = hash('sha256', $imageContent);

            // 2. Idempotency Check: Tolak pengunggahan ganda
            $recentDuplicate = \App\Models\Keuangan\PaymentVerification::where('proof_hash', $proofHash)->first();

            if ($recentDuplicate) {
                Log::warning('⚠️ Duplicate receipt upload rejected via Idempotency check', [
                    'proof_hash' => $proofHash,
                    'existing_verification_code' => $recentDuplicate->verification_code,
                    'existing_id' => $recentDuplicate->id
                ]);

                $replyMsg = "⚠️ *BUKTI TRANSFER SUDAH PERNAH DIGUNAKAN*\n\n" .
                           "Struk bukti transfer yang Anda kirimkan sudah pernah tercatat dan diproses di sistem (Kode Verifikasi: *{$recentDuplicate->verification_code}*).\n\n" .
                           "Sistem otomatis menolak pengunggahan ganda untuk mencegah pencatatan berulang.";
                $this->sendWhatsAppReply($parsedPayload['sender_jid'] ?? $parsedPayload['sender'], $replyMsg);

                return response()->json([
                    'success' => false,
                    'error_code' => 'DUPLICATE_SUBMISSION',
                    'message' => 'Duplicate submission detected: identical receipt already uploaded.',
                    'verification_code' => $recentDuplicate->verification_code
                ], 422);
            }

            // 3. Cari identitas mahasiswa
            $mahasiswa = $this->findMahasiswa($parsedPayload['sender'], $parsedPayload['text']);

            // Jika mahasiswa belum dapat diidentifikasi (misal: diteruskan tanpa caption oleh admin/pihak luar):
            // Simpan gambar bukti sementara di cache dan minta pengirim mengirimkan NIM pada pesan berikutnya!
            if (!$mahasiswa) {
                $tempPath = 'temp_receipts/' . $proofHash . '.jpg';
                Storage::disk('local')->put($tempPath, $imageContent);

                if (!empty($senderClean)) {
                    Cache::put("wa_pending_receipt_{$senderClean}", [
                        'temp_path' => $tempPath,
                        'proof_hash' => $proofHash,
                        'received_at' => now()->toIso8601String()
                    ], now()->addMinutes(5));
                }

                Log::info("⏳ Stored pending receipt for sender {$senderClean}, waiting for NIM in follow-up message", [
                    'proof_hash' => $proofHash,
                    'temp_path' => $tempPath
                ]);

                $this->sendWhatsAppReply(
                    $parsedPayload['sender_jid'] ?? $parsedPayload['sender'],
                    "📸 *Bukti transfer berhasil diterima!*\n\nSilakan kirimkan *NIM Mahasiswa* dalam pesan berikutnya untuk melanjutkan proses verifikasi pembayaran."
                );

                return response()->json([
                    'success' => true,
                    'status' => 'waiting_for_nim',
                    'message' => 'Receipt stored temporarily. Awaiting student NIM.'
                ]);
            }

            // Mahasiswa sudah teridentifikasi -> Lanjutkan pemrosesan verifikasi
            return $this->processVerification($mahasiswa, $imageContent, $proofHash, $parsedPayload);

        } catch (Exception $e) {
            Log::error('❌ WhatsApp Webhook Processing Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Internal server error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Process payment verification from receipt image and identified student
     */
    private function processVerification(Mahasantri $mahasiswa, string $imageContent, string $proofHash, array $parsedPayload)
    {
        $senderPhone = $parsedPayload['sender'];
        $senderClean = explode(':', explode('@', $senderPhone)[0])[0];
        $senderClean = preg_replace('/[^0-9]/', '', $senderClean);

        Log::info('🎓 Processing verification for Mahasiswa', [
            'id' => $mahasiswa->id,
            'name' => $mahasiswa->name,
            'nim' => $mahasiswa->numb_nim
        ]);

        // 1. Cari tagihan belum lunas mahasiswa
        $tagihans = TagihanKuliah::where('mahasiswa_id', $mahasiswa->id)
            ->whereIn('status', [TagihanKuliah::PAYMENT_PENDING, 'Cicilan', 'cicilan', 'CICILAN'])
            ->orderBy('due_date', 'asc')
            ->get();

        if ($tagihans->isEmpty()) {
            Log::info('ℹ️ No active pending tagihans found for student', [
                'mahasiswa_id' => $mahasiswa->id
            ]);
            $this->sendWhatsAppReply(
                $parsedPayload['sender_jid'] ?? $parsedPayload['sender'], 
                "Halo {$mahasiswa->name}, saat ini Anda tidak memiliki tagihan pembayaran aktif yang perlu dilunasi. Terima kasih."
            );
            return response()->json([
                'success' => true,
                'message' => 'No active tagihan found for this student.'
            ]);
        }

        // 2. Jalankan Gemini OCR untuk mengekstrak detail struk transfer
        $ocrResult = $this->geminiOcr->extractReceiptDetails($imageContent);

        if (!$ocrResult['success'] || empty($ocrResult['data'])) {
            Log::warning('❌ Gemini API failed to extract details from receipt image', [
                'error' => $ocrResult['message'] ?? 'Unknown'
            ]);
            $isServerError = $ocrResult['is_server_error'] ?? false;
            $statusCode = $isServerError ? 503 : 422;

            return response()->json([
                'success' => false,
                'message' => 'OCR extraction failed: ' . ($ocrResult['message'] ?? 'Unknown API error')
            ], $statusCode);
        }

        $ocrData = $ocrResult['data'];
        $ocrAmount = (float)($ocrData['amount'] ?? 0);
        $ocrSuccess = (bool)($ocrData['is_success'] ?? false);

        if (!$ocrSuccess || $ocrAmount <= 0) {
            Log::warning('❌ Receipt status is not successful or amount is invalid', [
                'ocr_data' => $ocrData
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Receipt does not show successful transfer or amount is invalid.'
            ], 422);
        }

        // Safeguard Idempotency: Cek apakah nomor referensi transaksi / ID bank sudah pernah tercatat
        if (!empty($ocrData['reference_number'])) {
            $duplicateRef = \App\Models\Keuangan\PaymentVerification::where('bank_reference', $ocrData['reference_number'])
                ->where('status', '!=', 'rejected')
                ->first();
            if ($duplicateRef) {
                Log::warning('⚠️ Duplicate bank reference detected', [
                    'reference_number' => $ocrData['reference_number'],
                    'existing_code' => $duplicateRef->verification_code
                ]);
                $this->sendWhatsAppReply(
                    $parsedPayload['sender_jid'] ?? $parsedPayload['sender'],
                    "⚠️ *NOMOR REFERENSI TRANSAKSI SUDAH PERNAH DIGUNAKAN*\n\n" .
                    "Nomor referensi transaksi *{$ocrData['reference_number']}* dari struk ini sudah pernah tercatat pada verifikasi sebelumnya (Kode: *{$duplicateRef->verification_code}*).\n\n" .
                    "Sistem otomatis menolak untuk mencegah pembayaran ganda."
                );
                return response()->json([
                    'success' => false,
                    'error_code' => 'DUPLICATE_REFERENCE',
                    'message' => 'Duplicate bank reference number: transaction already recorded.'
                ], 422);
            }
        }

        // Safeguard: Jika AI melaporkan total_paid sama dengan nominal dan admin_fee > 0, kurangi biaya admin
        if (!empty($ocrData['admin_fee']) && (float)$ocrData['admin_fee'] > 0) {
            if (isset($ocrData['total_paid']) && $ocrAmount == (float)$ocrData['total_paid']) {
                $ocrAmount = $ocrAmount - (float)$ocrData['admin_fee'];
                $ocrData['amount'] = $ocrAmount;
                Log::info('🔧 Adjusted OCR amount by subtracting admin fee', [
                    'admin_fee' => $ocrData['admin_fee'],
                    'adjusted_amount' => $ocrAmount
                ]);
            }
        }

        // 3. Cocokkan nominal hasil OCR dengan tagihan mahasiswa
        $selectedTagihan = null;
        foreach ($tagihans as $tagihan) {
            $remainingAmount = (float)($tagihan->remaining_amount ?? $tagihan->amount);
            if (abs($remainingAmount - $ocrAmount) <= 100) {
                $selectedTagihan = $tagihan;
                Log::info('🎯 Matched invoice amount exactly with OCR nominal', [
                    'tagihan_id' => $tagihan->id,
                    'amount' => $remainingAmount,
                    'ocr_amount' => $ocrAmount
                ]);
                break;
            }
            if (!empty($ocrData['admin_fee']) && abs($remainingAmount - ($ocrAmount - (float)$ocrData['admin_fee'])) <= 100) {
                $ocrAmount = $remainingAmount;
                $ocrData['amount'] = $ocrAmount;
                $selectedTagihan = $tagihan;
                Log::info('🎯 Matched invoice amount after admin fee deduction', [
                    'tagihan_id' => $tagihan->id,
                    'amount' => $remainingAmount,
                    'adjusted_ocr_amount' => $ocrAmount
                ]);
                break;
            }
        }

        // Fallback ke tagihan terlama jika tidak ada yang cocok pas
        if (!$selectedTagihan) {
            $selectedTagihan = $tagihans->first();
            Log::info('⚠️ No exact invoice match. Defaulted to the oldest pending tagihan', [
                'tagihan_id' => $selectedTagihan->id,
                'amount' => $selectedTagihan->amount,
                'ocr_amount' => $ocrAmount
            ]);
        }

        // 4. Simpan gambar bukti transfer secara aman di private storage (disk: local)
        $filename = 'whatsapp_payment_' . time() . '_' . uniqid() . '.jpg';
        Storage::disk('local')->put('payment_proofs/' . $filename, $imageContent);
        $localProofPath = 'payment_proofs/' . $filename;

        // 5. Database Transaction: Buat payment_transaction dan antrean payment_verification
        $verificationResult = DB::transaction(function () use ($mahasiswa, $selectedTagihan, $ocrAmount, $ocrData, $localProofPath, $parsedPayload, $proofHash) {
            $paymentMethod = PaymentMethod::where('type', 'bank_transfer')->first() ?: PaymentMethod::first();
            $bankAccount = BankAccount::where('is_active', true)->first();

            $transaction = PaymentTransaction::create([
                'transaction_code' => PaymentTransaction::generateTransactionCode(),
                'invoice_number' => PaymentTransaction::generateInvoiceNumber(),
                'mahasiswa_id' => $mahasiswa->id,
                'tagihan_id' => $selectedTagihan->id,
                'payment_method_id' => $paymentMethod?->id,
                'bank_account_id' => $bankAccount?->id,
                'amount' => $selectedTagihan->amount,
                'fee_amount' => 0,
                'total_amount' => $selectedTagihan->amount,
                'paid_amount' => $ocrAmount,
                'status' => PaymentTransaction::STATUS_PROCESSING,
                'payment_proof' => $localProofPath,
                'is_manual' => true,
                'notes' => 'Konfirmasi pembayaran otomatis melalui WhatsApp Bot. Pembacaan OCR sukses.',
                'metadata' => [
                    'whatsapp_incoming' => true,
                    'sender_jid' => $parsedPayload['sender_jid'] ?? $parsedPayload['sender'],
                    'ocr_extracted' => $ocrData,
                    'payment_date' => $ocrData['date'] ?? now()->format('Y-m-d')
                ]
            ]);

            $verificationData = [
                'amount' => $ocrAmount,
                'payment_date' => $ocrData['date'] ? Carbon::parse($ocrData['date']) : now(),
                'sender_name' => $ocrData['sender_name'] ?? $mahasiswa->name,
                'sender_account' => $ocrData['sender_account'] ?? null,
                'bank_reference' => $ocrData['reference_number'] ?? null,
                'notes' => 'Otomatis diunggah via WA. Struk berhasil dideteksi AI Gemini.',
                'proof_file' => $localProofPath,
                'proof_hash' => $proofHash,
            ];

            $res = $this->verificationService->createManualVerification($transaction->id, $verificationData);

            if (!$res['success']) {
                throw new Exception('Failed to insert verification queue: ' . $res['message']);
            }

            return [
                'transaction' => $transaction,
                'verification' => $res['verification']
            ];
        });

        // Hapus session sementara untuk pengirim ini agar transaksi berikutnya bersih
        if (!empty($senderClean)) {
            Cache::forget("wa_active_student_{$senderClean}");
            Cache::forget("wa_pending_receipt_{$senderClean}");
        }

        // 6. Cek apakah pengirim adalah Admin Keuangan (berdasarkan nomor wa_finance_numbers di WebSetting)
        $tagihanTitle = !empty(trim($selectedTagihan->desc ?? '')) 
            ? trim($selectedTagihan->desc) 
            : ($selectedTagihan->group->billingTemplate->name ?? $selectedTagihan->group->name ?? 'Tagihan Kuliah');
        $amountFormatted = 'Rp ' . number_format($ocrAmount, 0, ',', '.');

        if ($this->isFinanceAdminSender($parsedPayload['sender'])) {
            $adminUser = \App\Models\User::whereIn('type', ['admin', 'superadmin', 'keuangan'])->first() ?? \App\Models\User::first();
            $adminUserId = $adminUser ? $adminUser->id : 1;

            $approveRes = $this->verificationService->approveVerification(
                $verificationResult['verification']->id,
                $adminUserId,
                'Otomatis disetujui (Auto-Accept) karena diunggah langsung oleh Admin Keuangan via WhatsApp.'
            );

            if ($approveRes['success']) {
                Log::info('⚡ Payment AUTO-ACCEPTED because sender is Finance Admin', [
                    'sender' => $parsedPayload['sender'],
                    'verification_code' => $verificationResult['verification']->verification_code,
                    'student' => $mahasiswa->name,
                    'amount' => $ocrAmount
                ]);

                $replyMsg = "✅ *PEMBAYARAN DIVERIFIKASI (AUTO-ACCEPT ADMIN)*\n\n" .
                           "Bukti transfer berhasil diverifikasi langsung karena dikirim oleh Admin Keuangan:\n" .
                           "👤 *Mahasiswa:* {$mahasiswa->name}\n" .
                           "🆔 *NIM:* " . ($mahasiswa->numb_nim ?? '-') . "\n" .
                           "📋 *Tagihan:* {$tagihanTitle}\n" .
                           "💵 *Nominal:* {$amountFormatted}\n" .
                           "🔖 *Kode Verifikasi:* {$verificationResult['verification']->verification_code}\n\n" .
                           "Status tagihan telah langsung diubah menjadi *LUNAS* dan kwitansi resmi telah terbit otomatis.";

                $this->sendWhatsAppReply($parsedPayload['sender_jid'] ?? $parsedPayload['sender'], $replyMsg);

                return response()->json([
                    'success' => true,
                    'auto_approved' => true,
                    'message' => 'Payment auto-approved because sender is Finance Admin.',
                    'verification_code' => $verificationResult['verification']->verification_code,
                    'matched_student' => $mahasiswa->name,
                    'extracted_amount' => $ocrAmount
                ]);
            }
        }

        // Pengirim biasa (mahasiswa/wali): antrekan verifikasi manual
        $replyMsg = "Halo {$mahasiswa->name},\n\n" .
                   "Konfirmasi pembayaran Anda sebesar *{$amountFormatted}* untuk tagihan *{$tagihanTitle}* " .
                   "telah berhasil diunggah ke SIAKAD (Kode Verifikasi: {$verificationResult['verification']->verification_code}).\n\n" .
                   "Saat ini sedang menunggu verifikasi akhir oleh petugas keuangan. Kami akan memberi tahu Anda setelah pembayaran Anda diverifikasi. Terima kasih!";
        
        $this->sendWhatsAppReply($parsedPayload['sender_jid'] ?? $parsedPayload['sender'], $replyMsg);

        return response()->json([
            'success' => true,
            'message' => 'Payment confirmation processed and verification queue created.',
            'verification_code' => $verificationResult['verification']->verification_code,
            'matched_student' => $mahasiswa->name,
            'extracted_amount' => $ocrAmount
        ]);
    }

    /**
     * Parse incoming webhook payload parameters
     */
    private function parsePayload(Request $request): array
    {
        $payload = $request->all();
        $isQuery = $payload['is_query'] ?? false;

        // 1. Check if Evolution API structure
        if (isset($payload['event']) && isset($payload['data']['key']['remoteJid'])) {
            $data = $payload['data'];
            $remoteJid = $data['key']['remoteJid'];
            $sender = explode(':', explode('@', $remoteJid)[0])[0]; // strip JID domain and device index (:0)
            
            $text = '';
            $hasMedia = false;
            $mediaType = null;
            $mediaKey = null;
            $messageId = $data['key']['id'] ?? null;

            $message = $data['message'] ?? [];
            
            // Check text contents
            if (isset($message['conversation'])) {
                $text = $message['conversation'];
            } elseif (isset($message['extendedTextMessage']['text'])) {
                $text = $message['extendedTextMessage']['text'];
            }

            // Check image media content
            if (isset($message['imageMessage'])) {
                $hasMedia = true;
                $mediaType = 'image';
                $text = $message['imageMessage']['caption'] ?? $text;
            }

            // Evolution API sometimes includes mediaUrl or mediaBase64 in details
            $mediaUrl = $payload['data']['mediaUrl'] ?? $payload['data']['url'] ?? null;
            $mediaBase64 = $payload['data']['base64'] ?? null;

            return [
                'sender' => $sender,
                'sender_jid' => $remoteJid,
                'text' => $text,
                'has_media' => $hasMedia,
                'media_type' => $mediaType,
                'media_url' => $mediaUrl,
                'media_base64' => $mediaBase64,
                'evolution_message_id' => $messageId,
                'evolution_instance' => $payload['instance'] ?? null,
                'is_query' => $isQuery
            ];
        }

        // 2. Direct Webhook Format (Fonnte, Wablas, or Custom manual curl testing)
        $originalSender = $payload['sender'] ?? $payload['from'] ?? '';
        $sender = explode(':', explode('@', $originalSender)[0])[0]; // strip JID domain and device index (:0)
        
        $text = $payload['message'] ?? $payload['text'] ?? $payload['caption'] ?? '';
        $mediaUrl = $payload['media_url'] ?? $payload['image_url'] ?? $payload['url'] ?? null;
        $mediaBase64 = $payload['media_base64'] ?? $payload['base64'] ?? null;
        
        $hasMedia = !empty($mediaUrl) || !empty($mediaBase64);

        return [
            'sender' => preg_replace('/[^0-9]/', '', $sender),
            'sender_jid' => $originalSender,
            'text' => $text,
            'has_media' => $hasMedia,
            'media_type' => $hasMedia ? 'image' : null,
            'media_url' => $mediaUrl,
            'media_base64' => $mediaBase64,
            'is_query' => $isQuery
        ];
    }

    /**
     * Check if sender phone matches one of the registered finance admin numbers
     */
    private function isFinanceAdminSender(string $senderPhone): bool
    {
        $webSetting = WebSetting::getSettings();
        if (!$webSetting || empty($webSetting->wa_finance_numbers)) {
            return false;
        }

        // Strip JID domain and device index (e.g. 6282252966763:0@s.whatsapp.net -> 6282252966763)
        $senderClean = explode(':', explode('@', $senderPhone)[0])[0];
        $senderClean = preg_replace('/[^0-9]/', '', $senderClean);
        if (empty($senderClean)) {
            return false;
        }

        $financeNumbers = array_filter(array_map('trim', explode(',', $webSetting->wa_finance_numbers)));

        foreach ($financeNumbers as $adminNum) {
            $adminClean = preg_replace('/[^0-9]/', '', $adminNum);
            if (empty($adminClean)) continue;

            $admin62 = preg_replace('/^0/', '62', $adminClean);
            $admin0 = preg_replace('/^62/', '0', $adminClean);

            if (
                $senderClean === $admin62 ||
                $senderClean === $admin0 ||
                (strlen($adminClean) >= 9 && strlen($senderClean) >= 9 && str_ends_with($senderClean, substr($adminClean, -9)))
            ) {
                return true;
            }
        }

        return false;
    }

    /**
     * Handle WhatsApp ACC / TOLAK verification command sent by registered Finance Admin.
     */
    private function handleAdminVerificationCommand(array $parsedPayload, Request $request)
    {
        $senderJid = $parsedPayload['sender_jid'] ?? $parsedPayload['sender'];
        $text = trim((string)($parsedPayload['text'] ?? ''));
        $quotedText = trim((string)($request->input('quoted_text') ?? ''));

        if (!$this->isFinanceAdminSender($parsedPayload['sender'])) {
            Log::warning('⚠️ Non-admin attempted WA verification command', [
                'sender' => $parsedPayload['sender'],
                'text' => $text,
            ]);
            $this->sendWhatsAppReply(
                $senderJid,
                "⛔ Maaf, perintah konfirmasi/penolakan pembayaran hanya dapat digunakan oleh nomor *Admin Keuangan* yang terdaftar."
            );
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: sender is not a registered finance admin.'
            ], 403);
        }

        if (!preg_match('/^(ACC|SETUJU|KONFIRMASI|APPROVE|TOLAK|REJECT)(?:\s+(.*))?$/is', $text, $cmdMatch)) {
            $this->sendWhatsAppReply(
                $senderJid,
                "⚠️ Format perintah tidak dikenali. Gunakan *ACC* atau *TOLAK <alasan>*."
            );
            return response()->json([
                'success' => false,
                'message' => 'Invalid verification command.'
            ], 422);
        }

        $keyword = strtoupper($cmdMatch[1]);
        $isApprove = in_array($keyword, ['ACC', 'SETUJU', 'KONFIRMASI', 'APPROVE'], true);
        $restText = trim((string)($cmdMatch[2] ?? ''));

        $verCode = null;
        if (preg_match('/\b(VER(?=[A-Z0-9]*\d)[A-Z0-9]{6,})\b/i', $restText, $verMatch)) {
            $verCode = strtoupper($verMatch[1]);
            $restText = trim(preg_replace('/\b' . preg_quote($verMatch[1], '/') . '\b/i', '', $restText, 1));
        } elseif ($quotedText !== '' && preg_match('/\b(VER(?=[A-Z0-9]*\d)[A-Z0-9]{6,})\b/i', $quotedText, $verMatch)) {
            $verCode = strtoupper($verMatch[1]);
        }

        if (!$verCode) {
            $this->sendWhatsAppReply(
                $senderJid,
                "⚠️ *Kode Verifikasi tidak ditemukan.*\n\n" .
                "Silakan *balas (reply) langsung* pesan notifikasi bukti transfer dari bot dengan ketik *ACC* atau *TOLAK <alasan>*, atau ketik manual:\n" .
                "• *ACC VER2026...*\n" .
                "• *TOLAK VER2026... alasan penolakan*"
            );
            return response()->json([
                'success' => false,
                'message' => 'Verification code not found in message or quoted context.'
            ], 422);
        }

        $verification = \App\Models\Keuangan\PaymentVerification::with([
            'paymentTransaction.mahasiswa',
            'paymentTransaction.tagihan.group.billingTemplate',
        ])->where('verification_code', $verCode)->first();

        if (!$verification) {
            $this->sendWhatsAppReply(
                $senderJid,
                "❌ Kode Verifikasi *{$verCode}* tidak ditemukan di sistem SIAKAD."
            );
            return response()->json([
                'success' => false,
                'message' => 'Verification record not found.'
            ], 404);
        }

        $adminUser = \App\Models\User::whereIn('type', [2, 0])->orderByDesc('type')->first() ?? \App\Models\User::first();
        $adminUserId = $adminUser ? $adminUser->id : 1;

        $trx = $verification->paymentTransaction;
        $mhsName = $trx?->mahasiswa?->name ?? 'Mahasantri';
        $mhsNim = $trx?->mahasiswa?->numb_nim ?? '-';
        $tagihanName = !empty(trim($trx?->tagihan?->desc ?? ''))
            ? trim($trx->tagihan->desc)
            : ($trx?->tagihan?->group?->billingTemplate?->name ?? $trx?->tagihan?->group?->name ?? 'Tagihan Kuliah');
        $amountFmt = number_format((float)($verification->verified_amount ?? $trx?->total_amount ?? 0), 0, ',', '.');

        if ($isApprove) {
            if (!$verification->canBeApproved()) {
                $this->sendWhatsAppReply(
                    $senderJid,
                    "ℹ️ Verifikasi *{$verification->verification_code}* sudah berstatus *{$verification->status}* dan tidak dapat di-ACC lagi."
                );
                return response()->json([
                    'success' => false,
                    'message' => 'Verification cannot be approved in current status.'
                ], 422);
            }

            $notes = $restText !== '' ? $restText : 'Diverifikasi oleh Admin Keuangan via WhatsApp.';
            $approveRes = $this->verificationService->approveVerification($verification->id, $adminUserId, $notes);

            if (!$approveRes['success']) {
                $this->sendWhatsAppReply(
                    $senderJid,
                    "❌ Gagal menyetujui *{$verification->verification_code}*: " . ($approveRes['message'] ?? 'Terjadi kesalahan.')
                );
                return response()->json([
                    'success' => false,
                    'message' => $approveRes['message'] ?? 'Approval failed.'
                ], 500);
            }

            $this->sendWhatsAppReply(
                $senderJid,
                "✅ *PEMBAYARAN BERHASIL DI-ACC VIA WA*\n\n" .
                "🔐 *Kode Verifikasi:* {$verification->verification_code}\n" .
                "🧾 *Kode Transaksi:* " . ($trx?->transaction_code ?? '-') . "\n" .
                "👤 *Mahasantri:* {$mhsName} ({$mhsNim})\n" .
                "📋 *Tagihan:* {$tagihanName}\n" .
                "💵 *Nominal:* Rp {$amountFmt}\n\n" .
                "Status tagihan telah diperbarui, kwitansi diterbitkan, dan notifikasi otomatis sudah dikirim ke mahasantri."
            );

            return response()->json([
                'success' => true,
                'action' => 'approved',
                'verification_code' => $verification->verification_code,
            ]);
        }

        // Reject action
        if (!$verification->canBeRejected()) {
            $this->sendWhatsAppReply(
                $senderJid,
                "ℹ️ Verifikasi *{$verification->verification_code}* sudah berstatus *{$verification->status}* dan tidak dapat ditolak lagi."
            );
            return response()->json([
                'success' => false,
                'message' => 'Verification cannot be rejected in current status.'
            ], 422);
        }

        $reason = $restText !== '' ? $restText : 'Bukti transfer ditolak oleh Admin Keuangan via WhatsApp.';
        $rejectRes = $this->verificationService->rejectVerification($verification->id, $reason, $adminUserId);

        if (!$rejectRes['success']) {
            $this->sendWhatsAppReply(
                $senderJid,
                "❌ Gagal menolak *{$verification->verification_code}*: " . ($rejectRes['message'] ?? 'Terjadi kesalahan.')
            );
            return response()->json([
                'success' => false,
                'message' => $rejectRes['message'] ?? 'Rejection failed.'
            ], 500);
        }

        $this->sendWhatsAppReply(
            $senderJid,
            "❌ *PEMBAYARAN DITOLAK VIA WA*\n\n" .
            "🔐 *Kode Verifikasi:* {$verification->verification_code}\n" .
            "👤 *Mahasantri:* {$mhsName} ({$mhsNim})\n" .
            "📝 *Alasan:* {$reason}\n\n" .
            "Notifikasi penolakan telah dikirim ke mahasantri."
        );

        return response()->json([
            'success' => true,
            'action' => 'rejected',
            'verification_code' => $verification->verification_code,
        ]);
    }

    /**
     * Identify Mahasiswa/Student based on phone number or message text containing NIM
     */
    private function findMahasiswa(string $senderPhone, string $messageText): ?Mahasantri
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', $senderPhone);
        $localPhone = preg_replace('/^62/', '0', $cleanPhone);

        // 1. Prioritas Utama: Jika pesan mengandung NIM (angka 6-15 digit)
        if (!empty($messageText)) {
            preg_match('/\b[0-9]{6,15}\b/', $messageText, $matches);
            if (!empty($matches[0])) {
                $nim = $matches[0];
                Log::info("🔍 NIM detected in message text. Searching by NIM.", ['nim' => $nim]);
                
                $mahasiswa = Mahasantri::where('numb_nim', $nim)->first();
                if ($mahasiswa) {
                    // Check if PIN (last 4 digits of student's registered phone) is present in the message text to link the JID
                    $cleanDbPhone = preg_replace('/[^0-9]/', '', $mahasiswa->phone);
                    $pin = substr($cleanDbPhone, -4);
                    
                    if (strpos($messageText, $pin) !== false) {
                        if (empty($mahasiswa->whatsapp_jid)) {
                            $mahasiswa->update(['whatsapp_jid' => $cleanPhone]);
                            Log::info("🔗 Linked whatsapp_jid {$cleanPhone} to student {$mahasiswa->name} by NIM and PIN match");
                        } else {
                            Log::info("ℹ️ Student {$mahasiswa->name} already has linked JID ({$mahasiswa->whatsapp_jid}). Displaying info without overwriting.");
                        }
                    } else {
                        Log::info("ℹ️ Displaying info for {$mahasiswa->name} via NIM query without linking JID (no PIN or PIN mismatch).");
                    }
                    return $mahasiswa;
                }
            }
        }

        // 2. Prioritas Kedua: Cek apakah ada session mahasiswa aktif di cache untuk pengirim ini
        $cachedStudentId = Cache::get("wa_active_student_{$cleanPhone}");
        if ($cachedStudentId) {
            $mahasiswa = Mahasantri::find($cachedStudentId);
            if ($mahasiswa) {
                Log::info("🎯 Student found via cached active session for sender {$cleanPhone}: {$mahasiswa->name}");
                return $mahasiswa;
            }
        }

        // 🛡️ PERLINDUNGAN KHUSUS NOMOR ADMIN KEUANGAN:
        // Jika nomor pengirim adalah Admin Keuangan (wa_finance_numbers), JANGAN PERNAH otomatis mencocokkan
        // dengan data mahasiswa berdasarkan nomor HP! Admin meneruskan/memverifikasi pembayaran untuk santri lain.
        // Mahasiswa WAJIB berasal dari NIM yang eksplisit atau session aktif.
        if ($this->isFinanceAdminSender($senderPhone)) {
            Log::info("🛡️ Pengirim adalah Admin Keuangan ({$cleanPhone}). Lewati pencocokan nomor HP mahasiswa agar tidak salah menautkan ke profil admin.");
            return null;
        }

        // 3. Prioritas Ketiga: Jika tidak ada NIM di pesan, cari berdasarkan whatsapp_jid yang sudah tertaut
        Log::info('🔍 Searching student by linked phone/JID', [
            'wa_phone' => $cleanPhone,
            'local_phone' => $localPhone
        ]);

        $mahasiswa = Mahasantri::where('whatsapp_jid', $cleanPhone)->first();
        if ($mahasiswa) {
            Log::info("🎯 Student found directly via linked whatsapp_jid: {$mahasiswa->name}");
            return $mahasiswa;
        }

        // 4. Prioritas Keempat: Jika tidak ada NIM dan tidak ada JID tertaut, coba cari nomor HP yang cocok di DB untuk otomatis ditautkan
        $mahasiswa = Mahasantri::where('phone', $cleanPhone)
            ->orWhere('phone', $localPhone)
            ->orWhere('phone', 'like', '%' . substr($cleanPhone, -9))
            ->first();

        if ($mahasiswa) {
            $mahasiswa->update(['whatsapp_jid' => $cleanPhone]);
            Log::info("🔗 Linked whatsapp_jid {$cleanPhone} to student {$mahasiswa->name} by phone match");
            return $mahasiswa;
        }

        return null;
    }

    /**
     * Download or retrieve binary image content from webhook payload
     */
    private function downloadMedia(array $payload): ?string
    {
        // 1. If base64 content is directly provided
        if (!empty($payload['media_base64'])) {
            Log::info('📄 Loading media directly from base64 payload data');
            return base64_decode($payload['media_base64']);
        }

        // 2. If a direct download URL is provided
        if (!empty($payload['media_url'])) {
            Log::info('🌐 Downloading image from media url', ['url' => $payload['media_url']]);
            $response = Http::timeout(20)->get($payload['media_url']);
            if ($response->successful()) {
                return $response->body();
            }
            Log::warning('⚠️ Direct media URL download failed: ' . $response->status());
        }

        // 3. Fallback for Evolution API: Fetch base64 via API if keys are set
        if (!empty($payload['evolution_message_id']) && !empty($payload['evolution_instance'])) {
            $gatewayUrl = config('services.whatsapp.url');
            $apiKey = config('services.whatsapp.api_key');
            
            // Clean up sendText path to base Evolution URL if needed
            // e.g. from http://localhost:3000/message/sendText to http://localhost:3000
            $baseUrl = preg_replace('/\/message\/sendText.*/', '', $gatewayUrl);

            if (!empty($baseUrl) && !empty($apiKey)) {
                $apiUrl = "{$baseUrl}/message/getBase64FromMedia/{$payload['evolution_instance']}";
                Log::info('🔄 Evolution API: Requesting media base64 from endpoint', [
                    'url' => $apiUrl,
                    'message_id' => $payload['evolution_message_id']
                ]);

                $response = Http::timeout(25)
                    ->withHeaders(['apikey' => $apiKey])
                    ->post($apiUrl, [
                        'key' => [
                            'id' => $payload['evolution_message_id'],
                            'fromMe' => false,
                            'remoteJid' => $payload['sender'] . '@s.whatsapp.net'
                        ],
                        'convertToMp4' => false
                    ]);

                if ($response->successful()) {
                    $base64Data = $response->json('base64');
                    // Evolution API might return raw base64 or prefixed with data:image/jpeg;base64,
                    if (!empty($base64Data)) {
                        if (strpos($base64Data, 'base64,') !== false) {
                            $base64Data = explode('base64,', $base64Data)[1];
                        }
                        return base64_decode($base64Data);
                    }
                }
                Log::warning('⚠️ Evolution API getBase64FromMedia request failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
            }
        }

        return null;
    }

    /**
     * Send automated reply message to WhatsApp student via Gateway
     */
    private function sendWhatsAppReply(string $recipient, string $message)
    {
        if (empty($recipient) || empty($message)) {
            return;
        }

        $targetNumber = trim($recipient);
        if (!str_contains($targetNumber, '@')) {
            $cleanNumber = preg_replace('/[^0-9]/', '', $targetNumber);
            if (str_starts_with($cleanNumber, '0')) {
                $cleanNumber = '62' . substr($cleanNumber, 1);
            }
            $targetNumber = $cleanNumber ?: $recipient;
        }

        $gatewayUrl = config('services.whatsapp.url');
        $apiKey = config('services.whatsapp.api_key');
        $instance = config('services.whatsapp.instance', 'siakad_instance');

        $directSent = false;

        // Kirim langsung via HTTP Gateway jika URL dikonfigurasi
        if (!empty($gatewayUrl)) {
            try {
                $apiUrl = $gatewayUrl;
                if (strpos($apiUrl, '{instance}') !== false) {
                    $apiUrl = str_replace('{instance}', $instance, $apiUrl);
                } elseif (substr($apiUrl, -1) !== '/' && strpos($apiUrl, 'sendText') !== false && strpos($apiUrl, $instance) === false) {
                    $apiUrl = rtrim($apiUrl, '/') . '/' . $instance;
                }

                $headers = [];
                if (!empty($apiKey)) {
                    $headers['apikey'] = $apiKey;
                }

                $response = Http::timeout(8)
                    ->withHeaders($headers)
                    ->post($apiUrl, [
                        'number' => $targetNumber,
                        'text' => $message
                    ]);

                if ($response->successful()) {
                    $directSent = true;
                    Log::info('✅ WhatsApp reply sent directly via Gateway.', ['recipient' => $targetNumber]);
                } else {
                    Log::warning('⚠️ WhatsApp Gateway direct reply failed: ' . $response->body());
                }
            } catch (Exception $e) {
                Log::warning('⚠️ Exception sending WhatsApp direct reply: ' . $e->getMessage());
            }
        }

        // Simpan catatan ke wa_outbox:
        // Jika sudah terkirim via HTTP gateway, beri status 'sent' agar TIDAK dikirim dua kali oleh background worker bot.
        // Jika belum terkirim (direct gagal atau gatewayUrl kosong), beri status 'pending' untuk diproses background poller bot.
        try {
            DB::table('wa_outbox')->insert([
                'number' => $targetNumber,
                'text' => $message,
                'status' => $directSent ? 'sent' : 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            Log::info('📥 WhatsApp reply recorded in wa_outbox', [
                'recipient' => $targetNumber,
                'status' => $directSent ? 'sent' : 'pending'
            ]);
        } catch (\Exception $dbEx) {
            Log::warning('⚠️ Failed to record reply into wa_outbox: ' . $dbEx->getMessage());
        }
    }
}
