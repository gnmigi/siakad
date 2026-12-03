<?php

namespace App\Services;

class QrCodeService
{
    /**
     * Generate QR Code as Base64 Data URI (PNG)
     *
     * @param string $text Content/URL to encode
     * @param int $scale Size scale (default: 4)
     * @return string Base64 Data URI (e.g. data:image/png;base64,...)
     */
    public static function generateBase64(string $text, int $scale = 4): string
    {
        require_once app_path('Services/Lib/qrcode.php');

        $qr = new \QRCode($text, [
            's' => 'qrm',
            'sf' => $scale,
            'p' => 2,
        ]);

        $img = $qr->render_image();
        ob_start();
        imagepng($img);
        $png = ob_get_clean();
        imagedestroy($img);

        return 'data:image/png;base64,' . base64_encode($png);
    }
}
