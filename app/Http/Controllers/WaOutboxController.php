<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class WaOutboxController extends Controller
{
    private function authorized(Request $r): bool
    {
        $token = $r->header('X-Webhook-Token') ?: $r->query('token');
        $validToken = config('services.wa_webhook_token')
            ?: config('services.whatsapp.webhook_key');

        return is_string($token) && !empty($token) && is_string($validToken) && !empty($validToken)
            && hash_equals($validToken, $token);
    }

    private function resolveMediaFilePath(?string $mediaPath): ?string
    {
        if (empty($mediaPath) || str_contains($mediaPath, '..')) {
            return null;
        }

        $relative = ltrim(str_replace('\\', '/', $mediaPath), '/');
        $storageRoot = realpath(storage_path('app'));
        if (!$storageRoot) {
            return null;
        }

        $candidates = [
            storage_path('app/' . $relative),
            storage_path('app/public/' . $relative),
        ];

        foreach ($candidates as $candidate) {
            $real = realpath($candidate);
            if ($real && is_file($real) && str_starts_with($real, $storageRoot)) {
                return $real;
            }
        }

        return null;
    }

    // Bot polling ke sini tiap 10 detik
    public function index(Request $r)
    {
        if (!$this->authorized($r)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Catat timestamp untuk panel status "Bot Online" di website
        Cache::put('wa_last_poll_at', now()->toIso8601String(), 300);

        $hasMediaCol = Schema::hasColumn('wa_outbox', 'media_path');
        $columns = $hasMediaCol ? ['id', 'number', 'text', 'media_path'] : ['id', 'number', 'text'];

        $messages = DB::table('wa_outbox')
            ->where('status', 'pending')
            ->orderBy('id')
            ->limit(20)
            ->get($columns)
            ->map(function ($row) use ($hasMediaCol) {
                $item = [
                    'id' => $row->id,
                    'number' => $row->number,
                    'text' => $row->text,
                ];
                if ($hasMediaCol && !empty($row->media_path) && $this->resolveMediaFilePath($row->media_path)) {
                    $item['media_url'] = route('api.wa.outbox.media', ['id' => $row->id]);
                    $item['media_filename'] = basename($row->media_path);
                }
                return $item;
            });

        return response()->json([
            'messages' => $messages,
            'pairing_request' => Cache::get('wa_pairing_request'), // ['id'=>..., 'number'=>...] atau null
        ]);
    }

    // Bot unduh file bukti pembayaran untuk dikirim ke WA admin
    public function media(Request $r, $id)
    {
        if (!$this->authorized($r)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        if (!Schema::hasColumn('wa_outbox', 'media_path')) {
            abort(404);
        }

        $row = DB::table('wa_outbox')->where('id', (int) $id)->first(['id', 'media_path']);
        if (!$row || empty($row->media_path)) {
            abort(404);
        }

        $filePath = $this->resolveMediaFilePath($row->media_path);
        if (!$filePath) {
            abort(404);
        }

        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $mimeTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'pdf' => 'application/pdf',
        ];
        $contentType = $mimeTypes[$ext] ?? (mime_content_type($filePath) ?: 'application/octet-stream');

        return response()->stream(function () use ($filePath) {
            $stream = fopen($filePath, 'rb');
            if ($stream) {
                fpassthru($stream);
                fclose($stream);
            }
        }, 200, [
            'Content-Type' => $contentType,
            'Content-Disposition' => 'inline; filename="' . basename($filePath) . '"',
            'Content-Length' => filesize($filePath),
            'Cache-Control' => 'private, no-cache, no-store, must-revalidate',
        ]);
    }

    // Bot kirim balik kode pairing yang digenerate
    public function pairingCode(Request $r)
    {
        if (!$this->authorized($r)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $code = trim((string) $r->input('code', ''));
        $number = preg_replace('/[^0-9]/', '', (string) $r->input('number', ''));
        $requestId = $r->input('request_id');

        if ($code === '') {
            return response()->json(['error' => 'Pairing code is required'], 422);
        }

        Cache::put('wa_pairing_code', [
            'request_id' => $requestId,
            'code'       => $code,
            'number'     => $number,
            'at'         => now()->toIso8601String(),
        ], 120);

        $currentRequest = Cache::get('wa_pairing_request');
        if (!$currentRequest || empty($requestId) || ($currentRequest['id'] ?? null) === $requestId) {
            Cache::forget('wa_pairing_request');
        }

        return response()->json(['success' => true]);
    }

    // Bot lapor balik tiap pesan sudah terkirim / gagal
    public function ack(Request $r, $id)
    {
        if (!$this->authorized($r)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $status = $r->input('status', 'sent'); // 'sent' atau 'failed'
        if (!in_array($status, ['sent', 'failed'], true)) {
            return response()->json(['error' => 'Invalid status'], 422);
        }

        DB::table('wa_outbox')->where('id', (int) $id)->update([
            'status' => $status,
            'error' => $r->input('error'),
            'sent_at' => $status === 'sent' ? now() : null,
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }
}
