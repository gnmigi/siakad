<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class OptimizeImages extends Command
{
    protected $signature = 'images:optimize {--dry-run : Show what would be optimized without modifying files}';
    protected $description = 'Resize/compress oversized JPEG/PNG images in storage and public assets and generate .webp siblings';

    public function handle(): int
    {
        if (!function_exists('imagecreatefromjpeg') || !function_exists('imagewebp')) {
            $this->error('PHP GD extension with JPEG, PNG, and WebP support is required.');
            return self::FAILURE;
        }

        $targets = [
            storage_path('app/public/images'),
            public_path('auth/assets/img'),
            public_path('logo.png'),
        ];

        $totalBefore = 0;
        $totalAfter = 0;
        $optimizedCount = 0;
        $webpCount = 0;
        $dryRun = (bool) $this->option('dry-run');

        foreach ($targets as $target) {
            if (is_file($target)) {
                $this->processFile($target, $dryRun, $totalBefore, $totalAfter, $optimizedCount, $webpCount);
            } elseif (is_dir($target)) {
                $iterator = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator($target, RecursiveDirectoryIterator::SKIP_DOTS)
                );
                foreach ($iterator as $file) {
                    $this->processFile($file->getPathname(), $dryRun, $totalBefore, $totalAfter, $optimizedCount, $webpCount);
                }
            }
        }

        $this->info(sprintf(
            'Done! Originals compressed: %d | WebP siblings: %d | Total size: %.2f MB -> %.2f MB (saved %.2f MB)',
            $optimizedCount,
            $webpCount,
            $totalBefore / 1048576,
            $totalAfter / 1048576,
            ($totalBefore - $totalAfter) / 1048576
        ));

        return self::SUCCESS;
    }

    private function processFile(
        string $path,
        bool $dryRun,
        int &$totalBefore,
        int &$totalAfter,
        int &$optimizedCount,
        int &$webpCount
    ): void {
        if (!is_file($path)) {
            return;
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
            return;
        }

        $sizeBefore = filesize($path) ?: 0;
        $totalBefore += $sizeBefore;

        $info = @getimagesize($path);
        if (!$info) {
            $totalAfter += $sizeBefore;
            return;
        }

        [$w, $h] = $info;
        $lower = strtolower(str_replace('\\', '/', $path));

        $maxDim = 1280;
        if (str_contains($lower, '/homepage/hero') || str_contains($lower, '/curved-images/') || str_contains($lower, '/website/')) {
            $maxDim = 1600;
        } elseif (str_contains($lower, '/logo/') || str_ends_with($lower, '/logo.png') || str_contains($lower, '/profile/')) {
            $maxDim = 600;
        }

        $needsResize = ($w > $maxDim || $h > $maxDim);
        $isLarge = ($sizeBefore > 150 * 1024);

        if ($dryRun) {
            if ($needsResize || $isLarge) {
                $this->line(sprintf('[DRY-RUN] %s (%dx%d, %.1f KB)', $path, $w, $h, $sizeBefore / 1024));
            }
            $totalAfter += $sizeBefore;
            return;
        }

        $img = $ext === 'png' ? @imagecreatefrompng($path) : @imagecreatefromjpeg($path);
        if (!$img) {
            $totalAfter += $sizeBefore;
            return;
        }

        if (in_array($ext, ['jpg', 'jpeg'], true) && function_exists('exif_read_data')) {
            $exif = @exif_read_data($path);
            if (!empty($exif['Orientation'])) {
                $img = match ((int) $exif['Orientation']) {
                    3 => imagerotate($img, 180, 0) ?: $img,
                    6 => imagerotate($img, -90, 0) ?: $img,
                    8 => imagerotate($img, 90, 0) ?: $img,
                    default => $img,
                };
                $w = imagesx($img);
                $h = imagesy($img);
            }
        }

        $targetImg = $img;
        if ($needsResize) {
            $scale = min($maxDim / $w, $maxDim / $h);
            $nw = max(1, (int) round($w * $scale));
            $nh = max(1, (int) round($h * $scale));
            $dst = imagecreatetruecolor($nw, $nh);

            if ($ext === 'png') {
                imagealphablending($dst, false);
                imagesavealpha($dst, true);
                $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
                imagefill($dst, 0, 0, $transparent);
            }

            imagecopyresampled($dst, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
            imagedestroy($img);
            $targetImg = $dst;
        } elseif ($ext === 'png') {
            imagepalettetotruecolor($targetImg);
            imagealphablending($targetImg, true);
            imagesavealpha($targetImg, true);
        }

        if ($needsResize || $isLarge) {
            $tmp = $path . '.tmp';
            if ($ext === 'png') {
                imagepng($targetImg, $tmp, 9);
            } else {
                imageinterlace($targetImg, true);
                imagejpeg($targetImg, $tmp, 82);
            }

            if (file_exists($tmp) && filesize($tmp) > 0 && filesize($tmp) < $sizeBefore) {
                @rename($tmp, $path);
                $optimizedCount++;
            } else {
                @unlink($tmp);
            }
        }

        $webpPath = $path . '.webp';
        if (!file_exists($webpPath) || $needsResize || $isLarge) {
            if ($ext === 'png') {
                imagepalettetotruecolor($targetImg);
                imagealphablending($targetImg, true);
                imagesavealpha($targetImg, true);
            }
            if (@imagewebp($targetImg, $webpPath, 80)) {
                clearstatcache(true, $path);
                if (filesize($webpPath) >= filesize($path)) {
                    @unlink($webpPath);
                } else {
                    $webpCount++;
                }
            }
        }

        imagedestroy($targetImg);
        clearstatcache(true, $path);
        $totalAfter += filesize($path) ?: $sizeBefore;
    }
}
