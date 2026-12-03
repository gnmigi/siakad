<?php

namespace App\Services;

use App\Models\Keuangan\PaymentTransaction;
use App\Models\Keuangan\PaymentVerification;
use App\Models\User;
use App\Models\Pengaturan\WebSetting;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

class NotificationService
{
    /**
     * Notify student about payment created
     */
    public function notifyPaymentCreated(PaymentTransaction $transaction)
    {
        try {
            $mahasiswa = $transaction->mahasiswa;
            
            // Email notification
            if ($mahasiswa->email) {
                $this->sendPaymentCreatedEmail($transaction);
            }

            // WhatsApp notification
            if ($mahasiswa->phone) {
                $this->sendPaymentCreatedWhatsApp($transaction);
            }

            // In-app notification
            $dueDateText = $transaction->due_date ? $transaction->due_date->format('d/m/Y H:i') : 'segera';
            $this->createInAppNotification($mahasiswa->user_id ?? null, [
                'type' => 'payment_created',
                'title' => 'Pembayaran Dibuat',
                'message' => "Pembayaran {$transaction->tagihan->name} telah dibuat. Silakan lakukan pembayaran sebelum {$dueDateText}",
                'data' => [
                    'transaction_id' => $transaction->id,
                    'transaction_code' => $transaction->transaction_code,
                    'amount' => $transaction->total_amount,
                ]
            ]);

            return true;

        } catch (Exception $e) {
            Log::error('Payment Created Notification Error: ' . $e->getMessage(), [
                'transaction_id' => $transaction->id,
                'error' => $e->getTraceAsString()
            ]);
            return false;
        }
    }

    /**
     * Notify student about payment verified
     */
    public function notifyPaymentVerified(PaymentTransaction $transaction)
    {
        try {
            $mahasiswa = $transaction->mahasiswa;
            if (!$mahasiswa) {
                return false;
            }
            
            // Email notification
            if ($mahasiswa->email) {
                $this->sendPaymentVerifiedEmail($transaction);
            }

            // WhatsApp notification
            if ($mahasiswa->phone) {
                $this->sendPaymentVerifiedWhatsApp($transaction);
            }

            $tagihanName = $transaction->tagihan->name ?? ($transaction->tagihan->desc ?? 'Tagihan Kuliah');
            $receiptUrl = \Illuminate\Support\Facades\Route::has('mahasiswa.payment.view-receipt')
                ? route('mahasiswa.payment.view-receipt', $transaction->id)
                : (\Illuminate\Support\Facades\Route::has('mahasiswa.payment.history') ? route('mahasiswa.payment.history') : url('/mahasiswa/payment'));

            // In-app notification directed to print/view receipt
            \App\Models\InAppNotification::create([
                'user_id' => $mahasiswa->id,
                'user_type' => get_class($mahasiswa),
                'target_role' => 'mahasiswa',
                'type' => 'payment_verified',
                'title' => 'Pembayaran Berhasil Diverifikasi',
                'message' => "Pembayaran {$tagihanName} telah berhasil diverifikasi. Silakan klik di sini untuk cetak kwitansi pembayaran.",
                'url' => $receiptUrl,
                'icon' => 'fas fa-receipt',
                'color' => 'green',
                'data' => [
                    'transaction_id' => $transaction->id,
                    'transaction_code' => $transaction->transaction_code,
                    'amount' => $transaction->total_amount,
                ]
            ]);

            return true;

        } catch (Exception $e) {
            Log::error('Payment Verified Notification Error: ' . $e->getMessage(), [
                'transaction_id' => $transaction->id,
                'error' => $e->getTraceAsString()
            ]);
            return false;
        }
    }

    /**
     * Notify student about payment rejected
     */
    public function notifyPaymentRejected(PaymentTransaction $transaction, $reason)
    {
        try {
            $mahasiswa = $transaction->mahasiswa;
            
            // Email notification
            if ($mahasiswa->email) {
                $this->sendPaymentRejectedEmail($transaction, $reason);
            }

            // WhatsApp notification
            if ($mahasiswa->phone) {
                $this->sendPaymentRejectedWhatsApp($transaction, $reason);
            }

            // In-app notification
            $this->createInAppNotification($mahasiswa->user_id ?? null, [
                'type' => 'payment_rejected',
                'title' => 'Pembayaran Ditolak',
                'message' => "Pembayaran {$transaction->tagihan->name} ditolak. Alasan: {$reason}",
                'data' => [
                    'transaction_id' => $transaction->id,
                    'transaction_code' => $transaction->transaction_code,
                    'reason' => $reason,
                ]
            ]);

            return true;

        } catch (Exception $e) {
            Log::error('Payment Rejected Notification Error: ' . $e->getMessage(), [
                'transaction_id' => $transaction->id,
                'error' => $e->getTraceAsString()
            ]);
            return false;
        }
    }

    /**
     * Notify admin about new verification request
     */
    public function notifyAdminNewVerificationRequest(PaymentVerification $verification)
    {
        try {
            $transaction = $verification->paymentTransaction;
            $admins = $this->getFinanceAdmins();

            foreach ($admins as $admin) {
                // Email notification
                if ($admin->email) {
                    $this->sendVerificationRequestEmail($admin, $verification);
                }

                // In-app notification
                $this->createInAppNotification($admin->id, [
                    'type' => 'verification_request',
                    'title' => 'Permintaan Verifikasi Baru',
                    'message' => "Permintaan verifikasi pembayaran dari {$transaction->mahasiswa->name} untuk {$transaction->tagihan->name}",
                    'data' => [
                        'verification_id' => $verification->id,
                        'transaction_id' => $transaction->id,
                        'student_name' => $transaction->mahasiswa->name,
                        'amount' => $transaction->total_amount,
                    ]
                ]);
            }

            // Send WA notification to admin if enabled
            $this->notifyAdminWaNewVerification($verification, false);

            return true;

        } catch (Exception $e) {
            Log::error('Admin Verification Request Notification Error: ' . $e->getMessage(), [
                'verification_id' => $verification->id,
                'error' => $e->getTraceAsString()
            ]);
            return false;
        }
    }

    /**
     * Queue WhatsApp notification (with receipt media_path if available) to registered Finance Admins.
     */
    public function notifyAdminWaNewVerification(PaymentVerification $verification, bool $bypassDedup = false): array
    {
        $verification->loadMissing([
            'paymentTransaction.mahasiswa',
            'paymentTransaction.tagihan.group.billingTemplate',
            'paymentTransaction.bankAccount',
        ]);

        $transaction = $verification->paymentTransaction;
        if (!$transaction) {
            return [
                'success' => false,
                'sent_count' => 0,
                'has_media' => false,
                'message' => 'Data transaksi untuk verifikasi ini tidak ditemukan.',
            ];
        }

        $webSetting = WebSetting::first();
        if (!$webSetting || empty($webSetting->wa_finance_numbers)) {
            return [
                'success' => false,
                'sent_count' => 0,
                'has_media' => false,
                'message' => 'Daftar nomor WhatsApp Admin Keuangan (wa_finance_numbers) belum diisi di Pengaturan Web.',
            ];
        }

        if (!$bypassDedup && !$webSetting->wa_admin_payment_notification_enabled) {
            return [
                'success' => false,
                'sent_count' => 0,
                'has_media' => false,
                'message' => 'Notifikasi WA admin pembayaran sedang dinonaktifkan di Pengaturan Web.',
            ];
        }

        $mhsName = $transaction->mahasiswa->name ?? 'Mahasantri';
        $mhsNim = $transaction->mahasiswa->numb_nim ?? '-';
        $tagihanName = !empty(trim($transaction->tagihan->desc ?? ''))
            ? trim($transaction->tagihan->desc)
            : ($transaction->tagihan->group->billingTemplate->name ?? $transaction->tagihan->group->name ?? 'Tagihan Kuliah');
        $totalAmt = number_format($transaction->total_amount, 0, ',', '.');
        $paidAmt = number_format($verification->verified_amount ?? $transaction->paid_amount ?? 0, 0, ',', '.');
        $verCode = $verification->verification_code ?? '-';
        $trxCode = $transaction->transaction_code ?? '-';
        $senderName = trim((string)($verification->sender_name ?? ''));
        $senderAcc = trim((string)($verification->sender_account ?? ''));
        $bankRef = trim((string)($verification->bank_reference ?? ''));
        $payDate = $verification->payment_date
            ? \Carbon\Carbon::parse($verification->payment_date)->format('d/m/Y H:i')
            : ($verification->created_at ? \Carbon\Carbon::parse($verification->created_at)->format('d/m/Y H:i') : now()->format('d/m/Y H:i'));
        $notes = trim((string)($verification->notes ?? ''));
        $queueUrl = \Illuminate\Support\Facades\Route::has('root.keuangan.pembayaran-manual-verification-queue')
            ? route('root.keuangan.pembayaran-manual-verification-queue')
            : url('/web-admin/keuangan/pembayaran-manual/verifikasi');

        $detailLines = "";
        if ($transaction->bankAccount) {
            $bankName = $transaction->bankAccount->bank_name ?? 'Bank';
            $accNumber = $transaction->bankAccount->account_number ?? '-';
            $accName = $transaction->bankAccount->account_name ?? '';
            $detailLines .= "🏧 *Rekening Tujuan:* {$bankName} ({$accNumber})" . ($accName !== '' ? " a.n. {$accName}" : "") . "\n";
        }
        if ($senderName !== '') {
            $detailLines .= "🏦 *Pengirim:* {$senderName}" . ($senderAcc !== '' ? " ({$senderAcc})" : "") . "\n";
        }
        if ($bankRef !== '') {
            $detailLines .= "🔖 *Ref Struk/Bank:* {$bankRef}\n";
        }
        $detailLines .= "📅 *Tanggal:* {$payDate}\n";
        if ($notes !== '') {
            $detailLines .= "📝 *Catatan:* {$notes}\n";
        }

        $waMessage = "📢 *NOTIFIKASI PEMBAYARAN BARU* (Admin Keuangan)\n\n" .
                     "Ada pengajuan verifikasi transfer yang memerlukan persetujuan Anda:\n" .
                     "🔐 *Kode Verifikasi:* {$verCode}\n" .
                     "🧾 *Kode Transaksi:* {$trxCode}\n" .
                     "👤 *Nama:* {$mhsName}\n" .
                     "🆔 *NIM:* {$mhsNim}\n" .
                     "📋 *Tagihan:* {$tagihanName}\n" .
                     "💰 *Nominal Tagihan:* Rp {$totalAmt}\n" .
                     "💵 *Jumlah Dibayar:* Rp {$paidAmt}\n" .
                     $detailLines . "\n" .
                     "⚠️ *PENTING:* Sebelum ACC/Verifikasi, cek mutasi rekening tujuan dan *pastikan Anda benar-benar telah menerima uangnya*.\n\n" .
                     "✅ *Konfirmasi langsung via WA:*\n" .
                     "• Balas (reply) pesan ini dengan *ACC* atau *TOLAK <alasan>*\n" .
                     "• Atau ketik: *ACC {$verCode}* / *TOLAK {$verCode} <alasan>*\n\n" .
                     "🔗 *Verifikasi di SIAKAD:*\n{$queueUrl}\n\n" .
                     "_Pesan otomatis dari SIAKAD._";

        $sentCount = 0;
        $adminNumbers = explode(',', $webSetting->wa_finance_numbers);
        foreach ($adminNumbers as $number) {
            $cleanNumber = trim($number);
            if (empty($cleanNumber)) continue;

            $cleanDigits = preg_replace('/[^0-9]/', '', $cleanNumber);
            $dedupKey = "wa_admin_fin_verif_{$verification->id}_{$cleanDigits}";

            if (!$bypassDedup && \Illuminate\Support\Facades\Cache::has($dedupKey)) {
                continue;
            }

            $this->sendWhatsApp($cleanNumber, $waMessage, $verification->proof_file ?: null);
            \Illuminate\Support\Facades\Cache::put($dedupKey, true, 60);
            $sentCount++;
        }

        return [
            'success' => $sentCount > 0,
            'sent_count' => $sentCount,
            'has_media' => !empty($verification->proof_file),
            'message' => $sentCount > 0
                ? "Notifikasi WA ({$verCode}) dimasukkan ke antrean pengiriman untuk {$sentCount} nomor admin keuangan."
                : 'Tidak ada nomor admin keuangan valid yang menerima antrean.',
        ];
    }

    /**
     * Notify admin about KRS submission
     */
    public function notifyAdminKrsSubmitted(\App\Models\Mahasantri\KrsMahasiswa $krs)
    {
        try {
            $webSetting = WebSetting::first();
            if ($webSetting && $webSetting->wa_admin_krs_notification_enabled && !empty($webSetting->wa_admin_numbers)) {
                $mahasiswa = $krs->mahasiswa;
                $mhsName = $mahasiswa->name ?? 'Mahasantri';
                $mhsNim = $mahasiswa->numb_nim ?? '-';
                $semester = $krs->semester;
                $totalSks = $krs->total_sks ?? 0;
                
                $message = "📢 *NOTIFIKASI PENGAJUAN KRS BARU* (Untuk Admin Akademik)\n\n" .
                           "Halo Admin Akademik,\n\n" .
                           "Ada mahasantri yang mengajukan KRS baru dan memerlukan persetujuan Anda:\n" .
                           "👤 *Nama:* {$mhsName}\n" .
                           "🆔 *NIM:* {$mhsNim}\n" .
                           "📊 *Semester:* {$semester}\n" .
                           "📚 *Total SKS:* {$totalSks} SKS\n\n" .
                           "Silakan cek dashboard SIAKAD Anda untuk memproses persetujuan KRS ini.\n\n" .
                           "_Pesan otomatis dari SIAKAD._";

                $adminNumbers = explode(',', $webSetting->wa_admin_numbers);
                foreach ($adminNumbers as $number) {
                    $cleanNumber = trim($number);
                    if (empty($cleanNumber)) continue;

                    $cleanDigits = preg_replace('/[^0-9]/', '', $cleanNumber);
                    $cooldownKey = "wa_admin_krs_cooldown_" . $cleanDigits;
                    $countKey = "wa_admin_krs_count_" . $cleanDigits;

                    // Jika masih dalam masa cooldown 3 menit, akumulasikan counter tanpa spam WA admin
                    if (\Illuminate\Support\Facades\Cache::has($cooldownKey)) {
                        \Illuminate\Support\Facades\Cache::increment($countKey);
                        Log::info("⏳ KRS admin WA notification throttled for {$cleanNumber}. Incrementing batch count.");
                        continue;
                    }

                    $accumulatedCount = (int) \Illuminate\Support\Facades\Cache::pull($countKey, 0);
                    $extraInfo = $accumulatedCount > 0 
                        ? "\n\n📌 *Catatan:* Terdapat {$accumulatedCount} pengajuan KRS lain yang masuk dalam beberapa menit terakhir." 
                        : "";

                    $this->sendWhatsApp($cleanNumber, $message . $extraInfo);

                    // Pasang cooldown 3 menit (180 detik)
                    \Illuminate\Support\Facades\Cache::put($cooldownKey, true, 180);
                }
            }

            // Create In-App Notification for Admin
            try {
                $mahasiswa = $krs->mahasiswa;
                $mhsName = $mahasiswa->name ?? 'Mahasantri';
                $mhsNim = $mahasiswa->numb_nim ?? '-';
                $semester = $krs->semester;
                $totalSks = $krs->total_sks ?? 0;
                $krsUrl = \Illuminate\Support\Facades\Route::has('root.akademik.krs-render') 
                    ? route('root.akademik.krs-render', ['search' => $mhsNim]) 
                    : url('/web-admin/akademik/krs');

                \App\Models\InAppNotification::create([
                    'target_role' => 'admin',
                    'type' => 'krs_submitted',
                    'title' => 'Pengajuan KRS Baru',
                    'message' => "{$mhsName} ({$mhsNim}) mengajukan KRS Semester {$semester} ({$totalSks} SKS)",
                    'url' => $krsUrl,
                    'icon' => 'fas fa-file-signature',
                    'color' => 'red',
                    'data' => [
                        'krs_id' => $krs->id,
                        'name' => $mhsName,
                        'nim' => $mhsNim,
                        'semester' => $semester,
                        'total_sks' => $totalSks,
                    ]
                ]);
            } catch (\Exception $e) {
                Log::error('InApp KRS Notification Error: ' . $e->getMessage());
            }

            return true;
        } catch (Exception $e) {
            Log::error('KRS Submission Admin Notification Error: ' . $e->getMessage(), [
                'krs_id' => $krs->id,
                'error' => $e->getTraceAsString()
            ]);
            return false;
        }
    }

    /**
     * Notify student about KRS approved
     */
    public function notifyStudentKrsApproved(\App\Models\Mahasantri\KrsMahasiswa $krs)
    {
        try {
            $mahasiswa = $krs->mahasiswa;
            if (!$mahasiswa) return false;

            $krsUrl = \Illuminate\Support\Facades\Route::has('mahasiswa.krs.index')
                ? route('mahasiswa.krs.index', ['semester' => $krs->semester])
                : url('/mahasiswa/krs');

            \App\Models\InAppNotification::create([
                'user_id' => $mahasiswa->id,
                'user_type' => get_class($mahasiswa),
                'target_role' => 'mahasiswa',
                'type' => 'krs_approved',
                'title' => 'KRS Disetujui',
                'message' => "KRS Anda untuk Semester {$krs->semester} ({$krs->total_sks} SKS) telah disetujui oleh Admin.",
                'url' => $krsUrl,
                'icon' => 'fas fa-check-circle',
                'color' => 'green',
                'data' => [
                    'krs_id' => $krs->id,
                    'semester' => $krs->semester,
                ]
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('KRS Approved Notification Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Notify student about KRS rejected
     */
    public function notifyStudentKrsRejected(\App\Models\Mahasantri\KrsMahasiswa $krs, $reason)
    {
        try {
            $mahasiswa = $krs->mahasiswa;
            if (!$mahasiswa) return false;

            $krsUrl = \Illuminate\Support\Facades\Route::has('mahasiswa.krs.index')
                ? route('mahasiswa.krs.index', ['semester' => $krs->semester])
                : url('/mahasiswa/krs');

            \App\Models\InAppNotification::create([
                'user_id' => $mahasiswa->id,
                'user_type' => get_class($mahasiswa),
                'target_role' => 'mahasiswa',
                'type' => 'krs_rejected',
                'title' => 'KRS Perlu Revisi',
                'message' => "KRS Anda untuk Semester {$krs->semester} ditolak/perlu revisi. Alasan: {$reason}",
                'url' => $krsUrl,
                'icon' => 'fas fa-exclamation-circle',
                'color' => 'red',
                'data' => [
                    'krs_id' => $krs->id,
                    'semester' => $krs->semester,
                    'reason' => $reason,
                ]
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('KRS Rejected Notification Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Notify admin that verification needs review
     */
    public function notifyVerificationNeedsReview(PaymentVerification $verification)
    {
        try {
            $transaction = $verification->paymentTransaction;
            $seniorAdmins = $this->getSeniorFinanceAdmins();

            foreach ($seniorAdmins as $admin) {
                // Email notification
                if ($admin->email) {
                    $this->sendVerificationReviewEmail($admin, $verification);
                }

                // In-app notification
                $this->createInAppNotification($admin->id, [
                    'type' => 'verification_review',
                    'title' => 'Verifikasi Perlu Review',
                    'message' => "Verifikasi pembayaran dari {$transaction->mahasiswa->name} memerlukan review senior",
                    'data' => [
                        'verification_id' => $verification->id,
                        'transaction_id' => $transaction->id,
                        'student_name' => $transaction->mahasiswa->name,
                        'amount' => $transaction->total_amount,
                    ]
                ]);
            }

            return true;

        } catch (Exception $e) {
            Log::error('Verification Review Notification Error: ' . $e->getMessage(), [
                'verification_id' => $verification->id,
                'error' => $e->getTraceAsString()
            ]);
            return false;
        }
    }

    /**
     * Notify about payment reminder
     */
    public function sendPaymentReminder(PaymentTransaction $transaction)
    {
        try {
            $mahasiswa = $transaction->mahasiswa;
            $daysLeft = now()->diffInDays($transaction->due_date, false);

            if ($daysLeft <= 0) {
                return false; // Already expired
            }

            $message = "Pengingat: Pembayaran {$transaction->tagihan->name} akan jatuh tempo dalam {$daysLeft} hari. Silakan segera lakukan pembayaran.";

            // Email notification
            if ($mahasiswa->email) {
                $this->sendPaymentReminderEmail($transaction, $daysLeft);
            }

            // WhatsApp notification
            if ($mahasiswa->phone) {
                $this->sendPaymentReminderWhatsApp($transaction, $daysLeft);
            }

            // In-app notification
            $this->createInAppNotification($mahasiswa->user_id ?? null, [
                'type' => 'payment_reminder',
                'title' => 'Pengingat Pembayaran',
                'message' => $message,
                'data' => [
                    'transaction_id' => $transaction->id,
                    'transaction_code' => $transaction->transaction_code,
                    'due_date' => $transaction->due_date,
                    'days_left' => $daysLeft,
                ]
            ]);

            return true;

        } catch (Exception $e) {
            Log::error('Payment Reminder Notification Error: ' . $e->getMessage(), [
                'transaction_id' => $transaction->id,
                'error' => $e->getTraceAsString()
            ]);
            return false;
        }
    }

    /**
     * Send bulk payment reminders
     */
    public function sendBulkPaymentReminders($days = 3)
    {
        try {
            $transactions = PaymentTransaction::where('status', 'pending')
                ->whereDate('due_date', '=', now()->addDays($days))
                ->with(['mahasiswa', 'tagihan'])
                ->get();

            $sentCount = 0;
            $failedCount = 0;

            foreach ($transactions as $transaction) {
                if ($this->sendPaymentReminder($transaction)) {
                    $sentCount++;
                } else {
                    $failedCount++;
                }
            }

            return [
                'success' => true,
                'sent_count' => $sentCount,
                'failed_count' => $failedCount,
                'total' => $transactions->count()
            ];

        } catch (Exception $e) {
            Log::error('Bulk Payment Reminder Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Send payment created email
     */
    private function sendPaymentCreatedEmail(PaymentTransaction $transaction)
    {
        // Implement email sending logic
        // Mail::to($transaction->mahasiswa->email)->send(new PaymentCreatedMail($transaction));
    }

    /**
     * Send payment verified email
     */
    private function sendPaymentVerifiedEmail(PaymentTransaction $transaction)
    {
        // Implement email sending logic
        // Mail::to($transaction->mahasiswa->email)->send(new PaymentVerifiedMail($transaction));
    }

    /**
     * Send payment rejected email
     */
    private function sendPaymentRejectedEmail(PaymentTransaction $transaction, $reason)
    {
        // Implement email sending logic
        // Mail::to($transaction->mahasiswa->email)->send(new PaymentRejectedMail($transaction, $reason));
    }

    /**
     * Send payment reminder email
     */
    private function sendPaymentReminderEmail(PaymentTransaction $transaction, $daysLeft)
    {
        // Implement email sending logic
        // Mail::to($transaction->mahasiswa->email)->send(new PaymentReminderMail($transaction, $daysLeft));
    }

    /**
     * Send verification request email to admin
     */
    private function sendVerificationRequestEmail(User $admin, PaymentVerification $verification)
    {
        // Implement email sending logic
        // Mail::to($admin->email)->send(new VerificationRequestMail($admin, $verification));
    }

    /**
     * Send verification review email to admin
     */
    private function sendVerificationReviewEmail(User $admin, PaymentVerification $verification)
    {
        // Implement email sending logic
        // Mail::to($admin->email)->send(new VerificationReviewMail($admin, $verification));
    }

    /**
     * Send registration success email
     */
    public function sendRegistrationSuccessEmail($pendaftar)
    {
        try {
            Log::info('Attempting to send registration success email', [
                'email' => $pendaftar->email,
                'student_id' => $pendaftar->code,
                'name' => $pendaftar->name
            ]);
            
            $subject = 'Pendaftaran Berhasil - Ma\'al Amin';
            $htmlContent = $this->buildRegistrationSuccessEmailContent($pendaftar);
            
            // Use Laravel Mail with proper SMTP configuration
            Mail::send([], [], function ($message) use ($pendaftar, $subject, $htmlContent) {
                $message->to($pendaftar->email)
                        ->subject($subject)
                        ->html($htmlContent);
            });

            Log::info('Registration success email sent successfully', [
                'email' => $pendaftar->email,
                'student_id' => $pendaftar->code,
                'subject' => $subject
            ]);
            
            return true;

        } catch (\Exception $e) {
            Log::error('Registration success email error: ' . $e->getMessage(), [
                'email' => $pendaftar->email,
                'student_id' => $pendaftar->code,
                'error' => $e->getTraceAsString(),
                'mail_config' => [
                    'host' => config('mail.mailers.smtp.host'),
                    'port' => config('mail.mailers.smtp.port'),
                    'username' => config('mail.mailers.smtp.username'),
                    'from_address' => config('mail.from.address')
                ]
            ]);
            return false;
        }
    }

    /**
     * Send email verification code
     */
    public function sendVerificationEmail($email, $code, $expiryMinutes = 10, $type = 'registration', $metadata = [])
    {
        try {
            Log::info('Attempting to send verification email', [
                'email' => $email,
                'code_length' => strlen($code),
                'expiry_minutes' => $expiryMinutes,
                'type' => $type
            ]);
            
            // Choose subject and content based on type
            if ($type === 'password_reset') {
                $subject = 'Kode Verifikasi Reset Password - Ma\'al Amin';
                $htmlContent = $this->buildPasswordResetEmailContent($code, $expiryMinutes, $metadata);
            } else {
                $subject = 'Kode Verifikasi Email - Ma\'al Amin';
                $htmlContent = $this->buildVerificationEmailContent($code, $expiryMinutes);
            }
            
            // Use Laravel Mail with proper SMTP configuration
            Mail::send([], [], function ($message) use ($email, $subject, $htmlContent) {
                $message->to($email)
                        ->subject($subject)
                        ->html($htmlContent);
            });

            Log::info('Verification email sent successfully via Laravel Mail', [
                'email' => $email,
                'subject' => $subject,
                'type' => $type
            ]);
            
            return true;

        } catch (\Exception $e) {
            Log::error('Verification email error: ' . $e->getMessage(), [
                'email' => $email,
                'type' => $type,
                'error' => $e->getTraceAsString(),
                'mail_config' => [
                    'host' => config('mail.mailers.smtp.host'),
                    'port' => config('mail.mailers.smtp.port'),
                    'username' => config('mail.mailers.smtp.username'),
                    'from_address' => config('mail.from.address')
                ]
            ]);
            return false;
        }
    }

    /**
     * Build registration success email content
     */
    private function buildRegistrationSuccessEmailContent($pendaftar)
    {
        $appName = "Ma'al Amin";
        $loginUrl = url('/signin');
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <title>Pendaftaran Berhasil - {$appName}</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
                .content { padding: 30px; background: #f8f9fa; }
                .student-info { background: white; border: 2px solid #28a745; padding: 20px; margin: 20px 0; border-radius: 8px; }
                .student-id { font-size: 28px; font-weight: bold; color: #28a745; text-align: center; 
                            padding: 15px; background: #e8f5e8; border-radius: 6px; margin: 15px 0; }
                .footer { padding: 20px; text-align: center; color: #666; font-size: 12px; background: #e9ecef; border-radius: 0 0 8px 8px; }
                .next-steps { background: #e7f3ff; border-left: 4px solid #007bff; padding: 15px; margin: 20px 0; }
                .login-info { background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; margin: 15px 0; border-radius: 6px; }
                .logo { font-size: 24px; font-weight: bold; margin-bottom: 10px; }
                .btn { display: inline-block; padding: 12px 24px; background: #28a745; color: white; text-decoration: none; border-radius: 6px; margin: 10px 5px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <div class='logo'>🕌 Ma'al Amin</div>
                    <h1>🎉 Selamat! Pendaftaran Berhasil</h1>
                    <p>Pendaftaran Mahasiswa Baru Telah Berhasil Diproses</p>
                </div>
                <div class='content'>
                    <h2>Assalamu'alaikum {$pendaftar->name},</h2>
                    <p>Alhamdulillah, pendaftaran Anda sebagai calon mahasiswa di <strong>{$appName}</strong> telah berhasil diproses. Berikut adalah informasi pendaftaran Anda:</p>
                    
                    <div class='student-info'>
                        <h3 style='margin-top: 0; color: #28a745;'>📋 Informasi Pendaftaran</h3>
                        <div class='student-id'>{$pendaftar->code}</div>
                        <table style='width: 100%; border-collapse: collapse;'>
                            <tr>
                                <td style='padding: 8px 0; font-weight: bold; width: 30%;'>Nama Lengkap:</td>
                                <td style='padding: 8px 0;'>{$pendaftar->name}</td>
                            </tr>
                            <tr>
                                <td style='padding: 8px 0; font-weight: bold;'>Email:</td>
                                <td style='padding: 8px 0;'>{$pendaftar->email}</td>
                            </tr>
                            <tr>
                                <td style='padding: 8px 0; font-weight: bold;'>No. Telepon:</td>
                                <td style='padding: 8px 0;'>{$pendaftar->phone}</td>
                            </tr>
                            <tr>
                                <td style='padding: 8px 0; font-weight: bold;'>Tanggal Daftar:</td>
                                <td style='padding: 8px 0;'>" . $pendaftar->register_date->format('d F Y, H:i') . " WIB</td>
                            </tr>
                            <tr>
                                <td style='padding: 8px 0; font-weight: bold;'>Status:</td>
                                <td style='padding: 8px 0;'><span style='background: #ffc107; color: #212529; padding: 4px 8px; border-radius: 4px; font-size: 12px;'>Menunggu Verifikasi</span></td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class='login-info'>
                        <h4 style='margin-top: 0;'>🔐 Informasi Login</h4>
                        <p><strong>Email:</strong> {$pendaftar->email}<br>
                        <strong>Password:</strong> Gunakan password yang Anda buat saat pendaftaran</p>
                        <p><em>Jika lupa password, Anda dapat menggunakan fitur reset password di halaman login.</em></p>
                    </div>
                    
                    <div class='next-steps'>
                        <h4 style='margin-top: 0;'>📝 Langkah Selanjutnya:</h4>
                        <ol style='margin: 0; padding-left: 20px;'>
                            <li><strong>Simpan nomor pendaftaran Anda:</strong> {$pendaftar->code}</li>
                            <li><strong>Login ke dashboard:</strong> Gunakan email dan password Anda</li>
                            <li><strong>Lengkapi dokumen:</strong> Upload dokumen yang diperlukan</li>
                            <li><strong>Tunggu verifikasi:</strong> Admin akan memverifikasi dokumen Anda</li>
                            <li><strong>Pantau status:</strong> Cek dashboard secara berkala</li>
                        </ol>
                    </div>
                    
                    <div style='text-align: center; margin: 30px 0;'>
                        <a href='{$loginUrl}' class='btn'>🚀 Login ke Dashboard</a>
                    </div>
                    
                    <p>Jika Anda mengalami kesulitan, silakan hubungi tim support kami melalui WhatsApp atau email yang tersedia di website.</p>
                    
                    <p>Barakallahu fiikum,<br>Tim {$appName}</p>
                </div>
                <div class='footer'>
                    <p>Email ini dikirim secara otomatis, mohon tidak membalas email ini.</p>
                    <p>&copy; " . date('Y') . " {$appName} - Sistem Informasi Akademik. All rights reserved.</p>
                    <p style='font-size: 12px; color: #999;'>Dikirim pada " . date('d F Y, H:i') . " WIB</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    /**
     * Build verification email content
     */
    private function buildVerificationEmailContent($code, $expiryMinutes)
    {
        $appName = "Ma'al Amin";
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <title>Kode Verifikasi Email</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #28a745; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
                .content { padding: 30px; background: #f8f9fa; }
                .code { font-size: 32px; font-weight: bold; color: #28a745; text-align: center; 
                        padding: 20px; background: white; border: 2px dashed #28a745; margin: 20px 0; border-radius: 8px; }
                .footer { padding: 20px; text-align: center; color: #666; font-size: 12px; background: #e9ecef; border-radius: 0 0 8px 8px; }
                .warning { background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; margin: 15px 0; border-radius: 6px; }
                .logo { font-size: 24px; font-weight: bold; margin-bottom: 10px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <div class='logo'>🕌 Ma'al Amin</div>
                    <h1>Verifikasi Email Anda</h1>
                </div>
                <div class='content'>
                    <h2>Assalamu'alaikum!</h2>
                    <p>Terima kasih telah mendaftar di <strong>{$appName}</strong>. Untuk melanjutkan proses pendaftaran, silakan masukkan kode verifikasi berikut:</p>
                    
                    <div class='code'>{$code}</div>
                    
                    <div class='warning'>
                        <strong>⚠️ Penting:</strong>
                        <ul>
                            <li>Kode ini akan kedaluwarsa dalam <strong>{$expiryMinutes} menit</strong></li>
                            <li>Jangan bagikan kode ini kepada siapa pun</li>
                            <li>Jika Anda tidak melakukan pendaftaran, abaikan email ini</li>
                        </ul>
                    </div>
                    
                    <p>Jika Anda mengalami kesulitan, silakan hubungi tim support kami.</p>
                    
                    <p>Barakallahu fiikum,<br>Tim {$appName}</p>
                </div>
                <div class='footer'>
                    <p>Email ini dikirim secara otomatis, mohon tidak membalas email ini.</p>
                    <p>&copy; " . date('Y') . " {$appName} - Sistem Informasi Akademik. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    /**
     * Build password reset email content
     */
    private function buildPasswordResetEmailContent($code, $expiryMinutes, $metadata = [])
    {
        $appName = "Ma'al Amin";
        $userName = $metadata['name'] ?? 'Pengguna';
        $userType = $metadata['user_type'] ?? 'user';
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <title>Reset Password - {$appName}</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
                .content { padding: 30px; background: #f8f9fa; }
                .code { font-size: 32px; font-weight: bold; color: #28a745; text-align: center; 
                        padding: 20px; background: white; border: 2px dashed #28a745; margin: 20px 0; border-radius: 8px; }
                .footer { padding: 20px; text-align: center; color: #666; font-size: 12px; background: #e9ecef; border-radius: 0 0 8px 8px; }
                .warning { background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; margin: 15px 0; border-radius: 6px; }
                .security-info { background: #e7f3ff; border-left: 4px solid #007bff; padding: 15px; margin: 20px 0; }
                .logo { font-size: 24px; font-weight: bold; margin-bottom: 10px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <div class='logo'>🕌 Ma'al Amin</div>
                    <h1>🔐 Reset Password</h1>
                    <p>Kode Verifikasi untuk Reset Password Anda</p>
                </div>
                <div class='content'>
                    <h2>Assalamu'alaikum {$userName},</h2>
                    <p>Kami menerima permintaan untuk reset password akun " . ($userType === 'dosen' ? 'dosen' : 'mahasiswa') . " Anda di <strong>{$appName}</strong>. Untuk melanjutkan proses reset password, silakan masukkan kode verifikasi berikut:</p>
                    
                    <div class='code'>{$code}</div>
                    
                    <div class='security-info'>
                        <strong>🛡️ Informasi Keamanan:</strong>
                        <ul>
                            <li>Kode ini hanya berlaku untuk <strong>{$expiryMinutes} menit</strong></li>
                            <li>Jangan bagikan kode ini kepada siapa pun</li>
                            <li>Jika Anda tidak meminta reset password, abaikan email ini</li>
                            <li>Untuk keamanan, segera ganti password setelah berhasil reset</li>
                        </ul>
                    </div>
                    
                    <div class='warning'>
                        <strong>⚠️ Penting:</strong>
                        <ul>
                            <li>Kode ini akan kadaluarsa dalam <strong>{$expiryMinutes} menit</strong></li>
                            <li>Maksimal <strong>3 kali percobaan</strong> untuk memasukkan kode</li>
                            <li>Jika Anda tidak melakukan permintaan ini, segera hubungi administrator</li>
                        </ul>
                    </div>
                    
                    <p>Setelah memasukkan kode verifikasi, Anda akan diminta untuk membuat password baru. Pastikan password baru Anda:</p>
                    <ul>
                        <li>Minimal 6 karakter</li>
                        <li>Kombinasi huruf dan angka</li>
                        <li>Mudah diingat tapi sulit ditebak</li>
                    </ul>
                    
                    <p>Jika Anda mengalami kesulitan, silakan hubungi tim support kami.</p>
                    
                    <p>Barakallahu fiikum,<br>Tim {$appName}</p>
                </div>
                <div class='footer'>
                    <p>Email ini dikirim secara otomatis, mohon tidak membalas email ini.</p>
                    <p>&copy; " . date('Y') . " {$appName} - Sistem Informasi Akademik. All rights reserved.</p>
                    <p style='font-size: 12px; color: #999;'>Dikirim pada " . date('d F Y, H:i') . " WIB</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    /**
     * Send WhatsApp message via configured gateway
     */
    private function sendWhatsApp($recipient, $message, $mediaPath = null)
    {
        if (empty($recipient) || empty($message)) {
            return false;
        }

        // 1. Antrekan ke tabel wa_outbox untuk diambil oleh worker bot (Polling pattern)
        // PENTING: Pertahankan JID @lid jika penerima menggunakan format LID
        $targetNumber = trim($recipient);
        if (!str_contains($targetNumber, '@')) {
            $cleanNumber = preg_replace('/[^0-9]/', '', $targetNumber);
            if (str_starts_with($cleanNumber, '0')) {
                $cleanNumber = '62' . substr($cleanNumber, 1);
            }
            $targetNumber = $cleanNumber ?: $recipient;
        }

        try {
            $outboxPayload = [
                'number' => $targetNumber,
                'text' => $message,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ];
            if (!empty($mediaPath) && \Illuminate\Support\Facades\Schema::hasColumn('wa_outbox', 'media_path')) {
                $outboxPayload['media_path'] = $mediaPath;
            }
            \Illuminate\Support\Facades\DB::table('wa_outbox')->insert($outboxPayload);
            \Illuminate\Support\Facades\Log::info('📥 WhatsApp message queued into wa_outbox', [
                'recipient' => $targetNumber,
                'has_media' => !empty($mediaPath),
            ]);
        } catch (\Exception $dbEx) {
            \Illuminate\Support\Facades\Log::warning('⚠️ Failed to queue message into wa_outbox: ' . $dbEx->getMessage());
        }

        $gatewayUrl = config('services.whatsapp.url');
        $apiKey = config('services.whatsapp.api_key');
        $instance = config('services.whatsapp.instance', 'siakad_instance');

        if (empty($gatewayUrl)) {
            return true;
        }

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

            $response = \Illuminate\Support\Facades\Http::timeout(2)
                ->connectTimeout(1)
                ->withHeaders($headers)
                ->post($apiUrl, [
                    'number' => $recipient,
                    'text' => $message
                ]);

            if ($response->failed()) {
                Log::error('❌ WhatsApp Notification send failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return false;
            }

            return true;
        } catch (Exception $e) {
            Log::error('❌ WhatsApp Notification Exception: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Resolve destination JID or phone from transaction metadata or student profile
     */
    private function resolveRecipientPhone(PaymentTransaction $transaction)
    {
        if ($transaction->metadata && is_array($transaction->metadata) && !empty($transaction->metadata['sender_jid'])) {
            return $transaction->metadata['sender_jid'];
        }
        
        $mhs = $transaction->mahasiswa;
        if ($mhs && $mhs->whatsapp_jid) {
            $jid = $mhs->whatsapp_jid;
            if (strpos($jid, '@') === false) {
                if (strlen($jid) > 13 || strpos($jid, '.') !== false) {
                    $jid .= '@lid';
                } else {
                    $jid .= '@s.whatsapp.net';
                }
            }
            return $jid;
        }
        
        return $transaction->mahasiswa->wa_phone ?? $transaction->mahasiswa->phone;
    }

    /**
     * Send WhatsApp notifications
     */
    private function sendPaymentCreatedWhatsApp(PaymentTransaction $transaction)
    {
        $dueDateText = $transaction->due_date ? $transaction->due_date->format('d/m/Y H:i') : 'Segera';
        $phone = $this->resolveRecipientPhone($transaction);

        $message = "🔔 *PEMBAYARAN DIBUAT*\n\n" .
                   "Halo {$transaction->mahasiswa->name},\n\n" .
                   "Pembayaran baru telah dibuat:\n" .
                   "📋 Kode: {$transaction->transaction_code}\n" .
                   "💰 Jumlah: Rp " . number_format($transaction->total_amount, 0, ',', '.') . "\n" .
                   "📅 Jatuh Tempo: {$dueDateText}\n\n" .
                   "Silakan lakukan pembayaran melalui dashboard Anda.\n\n" .
                   "_Pesan otomatis dari sistem._";

        $this->sendWhatsApp($phone, $message);
    }

    private function sendPaymentVerifiedWhatsApp(PaymentTransaction $transaction)
    {
        $verifiedAtText = $transaction->verified_at ? $transaction->verified_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i');
        $phone = $this->resolveRecipientPhone($transaction);

        $paidAmount = (float)($transaction->paid_amount ?: $transaction->total_amount ?: $transaction->amount ?: 0);
        $tagihan = $transaction->tagihan;
        
        $statusText = "Lunas";
        $remainingText = "";
        
        if ($tagihan) {
            $tagihan = $tagihan->fresh();
            if ($tagihan->status === 'Cicilan') {
                $statusText = "Cicilan";
                $remainingText = "\n📊 Sisa Tagihan: Rp " . number_format($tagihan->remaining_amount, 0, ',', '.');
            }
        }

        $receiptUrl = \Illuminate\Support\Facades\Route::has('mahasiswa.payment.view-receipt')
            ? route('mahasiswa.payment.view-receipt', $transaction->id)
            : url('/mahasiswa/payment');

        $message = "✅ *PEMBAYARAN TERVERIFIKASI*\n\n" .
                   "Halo {$transaction->mahasiswa->name},\n\n" .
                   "Pembayaran Anda telah berhasil diverifikasi:\n" .
                   "📋 Kode: {$transaction->transaction_code}\n" .
                   "💰 Jumlah: Rp " . number_format($paidAmount, 0, ',', '.') . "\n" .
                   "📌 Status Tagihan: {$statusText}{$remainingText}\n" .
                   "📅 Tanggal: {$verifiedAtText}\n\n" .
                   "📄 *Cetak Kwitansi:* Silakan buka tautan berikut untuk melihat dan mencetak kwitansi pembayaran Anda:\n" .
                   "{$receiptUrl}\n\n" .
                   "_Pesan otomatis dari sistem._";

        $this->sendWhatsApp($phone, $message);
    }

    private function sendPaymentRejectedWhatsApp(PaymentTransaction $transaction, $reason)
    {
        $phone = $this->resolveRecipientPhone($transaction);

        $message = "❌ *PEMBAYARAN DITOLAK*\n\n" .
                   "Halo {$transaction->mahasiswa->name},\n\n" .
                   "Pembayaran Anda ditolak:\n" .
                   "📋 Kode: {$transaction->transaction_code}\n" .
                   "💰 Jumlah: Rp " . number_format($transaction->total_amount, 0, ',', '.') . "\n" .
                   "❗ Alasan: {$reason}\n\n" .
                   "Silakan hubungi bagian keuangan untuk informasi lebih lanjut.\n\n" .
                   "_Pesan otomatis dari sistem._";

        $this->sendWhatsApp($phone, $message);
    }

    private function sendPaymentReminderWhatsApp(PaymentTransaction $transaction, $daysLeft)
    {
        $dueDateText = $transaction->due_date ? $transaction->due_date->format('d/m/Y H:i') : 'Segera';
        $phone = $this->resolveRecipientPhone($transaction);

        $message = "⏰ *PENGINGAT PEMBAYARAN*\n\n" .
                   "Halo {$transaction->mahasiswa->name},\n\n" .
                   "Pembayaran akan jatuh tempo dalam {$daysLeft} hari:\n" .
                   "📋 Kode: {$transaction->transaction_code}\n" .
                   "💰 Jumlah: Rp " . number_format($transaction->total_amount, 0, ',', '.') . "\n" .
                   "📅 Jatuh Tempo: {$dueDateText}\n\n" .
                   "Silakan segera lakukan pembayaran.\n\n" .
                   "_Pesan otomatis dari sistem._";

        $this->sendWhatsApp($phone, $message);
    }

    /**
     * Create in-app notification
     */
    private function createInAppNotification($userId, $data)
    {
        if (!$userId) return;

        try {
            \App\Models\InAppNotification::create([
                'user_id' => $userId,
                'user_type' => \App\Models\User::class,
                'target_role' => $data['target_role'] ?? 'admin',
                'type' => $data['type'] ?? 'system',
                'title' => $data['title'] ?? 'Notifikasi',
                'message' => $data['message'] ?? '',
                'url' => $data['url'] ?? null,
                'icon' => $data['icon'] ?? 'fas fa-bell',
                'color' => $data['color'] ?? 'blue',
                'data' => $data['data'] ?? null,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed creating in-app notification: ' . $e->getMessage());
        }
    }

    /**
     * Get finance admin users
     */
    private function getFinanceAdmins()
    {
        return User::whereIn('type', [0, 2])->get();
    }

    /**
     * Get senior finance admin users
     */
    private function getSeniorFinanceAdmins()
    {
        return User::where('type', 0)->get();
    }
}
