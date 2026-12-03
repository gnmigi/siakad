<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Keuangan\PaymentTransaction;
use App\Models\Keuangan\PaymentVerification;

class ProofSecurityController extends Controller
{
    /**
     * Securely display/stream payment proof file with authentication & authorization.
     */
    public function show(Request $request, $filename)
    {
        // 1. Sanitize filename to prevent directory traversal
        $filename = basename($filename);
        if (empty($filename) || !preg_match('/^[a-zA-Z0-9_\-\.]+$/', $filename)) {
            abort(404);
        }

        // 2. Authentication check: must be logged in as staff/admin, lecturer, or student
        $user = Auth::guard('web')->user();
        $mahasiswa = Auth::guard('mahasiswa')->user();
        $dosen = Auth::guard('dosen')->user();

        if (!$user && !$mahasiswa && !$dosen) {
            abort(404);
        }

        // 3. Authorization check
        $isAuthorized = false;

        // Staff / Admin / Keuangan / Dosen: allowed
        if ($user || $dosen) {
            $isAuthorized = true;
        } elseif ($mahasiswa) {
            // Student: must own the transaction or verification
            $ownsInTransaction = PaymentTransaction::where('mahasiswa_id', $mahasiswa->id)
                ->where('payment_proof', 'like', '%' . $filename)
                ->exists();

            $ownsInVerification = PaymentVerification::where('proof_file', 'like', '%' . $filename)
                ->whereHas('paymentTransaction', function ($tq) use ($mahasiswa) {
                    $tq->where('mahasiswa_id', $mahasiswa->id);
                })->exists();

            if ($ownsInTransaction || $ownsInVerification) {
                $isAuthorized = true;
            }
        }

        if (!$isAuthorized) {
            abort(404);
        }

        // 4. Locate file on disk (check private storage first, then legacy public storage)
        $filePath = storage_path('app/payment_proofs/' . $filename);
        if (!file_exists($filePath)) {
            $filePath = storage_path('app/public/payment_proofs/' . $filename);
        }

        if (!file_exists($filePath)) {
            abort(404);
        }

        // 5. Determine Content-Type
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $mimeTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'pdf' => 'application/pdf',
        ];
        $contentType = $mimeTypes[$extension] ?? (mime_content_type($filePath) ?: 'application/octet-stream');

        // 6. Return secure streamed response with strict private cache headers
        return response()->stream(function () use ($filePath) {
            $stream = fopen($filePath, 'rb');
            if ($stream) {
                fpassthru($stream);
                fclose($stream);
            }
        }, 200, [
            'Content-Type' => $contentType,
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
            'Content-Length' => filesize($filePath),
            'Cache-Control' => 'private, no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
