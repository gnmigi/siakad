<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan\WebSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Get Web Settings for Mobile App
     */
    public function getSettings(Request $request)
    {
        $settings = WebSetting::getSettings();
        $baseUrl = rtrim($request->root(), '/');

        $rawLogoVert = $settings->getRawOriginal('school_logo_vert');
        $rawLogoHori = $settings->getRawOriginal('school_logo_hori');
        $rawSigninBg = $settings->getRawOriginal('signin_background_image');

        $logoVertUrl = $rawLogoVert
            ? $baseUrl . '/storage/images/logo/' . ltrim($rawLogoVert, '/')
            : $settings->school_logo_vert;

        $logoHoriUrl = $rawLogoHori
            ? $baseUrl . '/storage/images/logo/' . ltrim($rawLogoHori, '/')
            : $settings->school_logo_hori;

        $signinBgUrl = $rawSigninBg
            ? $baseUrl . '/storage/images/signin/' . ltrim($rawSigninBg, '/')
            : $settings->signin_background_image;

        return response()->json([
            'status' => 'success',
            'data' => [
                'app_name' => "Ma'hady",
                'school_apps' => $settings->school_apps ?? "Ma'hady",
                'school_name' => $settings->school_name ?? "Ma'had Aly Al-Amin",
                'logo_vert' => $logoVertUrl,
                'logo_hori' => $logoHoriUrl,
                'signin_bg' => $signinBgUrl,
                'hero_title' => $settings->hero_title ?? "Ma'hady",
                'hero_subtitle' => $settings->hero_subtitle ?? 'Sistem Informasi Akademik & Keuangan',
                'copyright' => "© " . date('Y') . " - " . ($settings->school_name ?? 'Al-Amin Academic System'),
            ]
        ]);
    }

    /**
     * Get published campus announcements for mobile home
     */
    public function getPengumuman(Request $request)
    {
        $limit = min(max((int) $request->get('limit', 10), 1), 30);

        $items = \App\Models\Publikasi\Pengumuman::where('status', 'Publish')
            ->with('kategori')
            ->latest()
            ->take($limit)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'title' => $item->name ?? $item->title ?? 'Pengumuman',
                    'slug' => $item->slug,
                    'category' => $item->kategori->name ?? 'Umum',
                    'content' => strip_tags((string) ($item->desc ?? $item->content ?? '')),
                    'image_url' => $item->image_url,
                    'published_at' => $item->created_at ? $item->created_at->toIso8601String() : null,
                    'published_human' => $item->created_at ? $item->created_at->locale('id')->diffForHumans() : null,
                ];
            });

        return response()->json([
            'status' => 'success',
            'data' => $items,
        ]);
    }
}
