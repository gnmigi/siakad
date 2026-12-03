<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\InAppNotification;
use App\Models\Publikasi\Pengumuman;
use App\Models\Publikasi\Berita;
use App\Models\Mahasantri;
use App\Models\Keuangan\TagihanKuliah;
use Carbon\Carbon;

class NotificationController extends Controller
{
    /**
     * Get current authenticated user details across all guards
     */
    private function getCurrentAuth()
    {
        if (Auth::user()) {
            $user = Auth::user();
            return [
                'role' => 'admin',
                'user' => $user,
                'user_id' => $user->id,
                'user_type' => get_class($user),
                'key' => 'admin_' . $user->id
            ];
        }

        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
            return [
                'role' => 'admin',
                'user' => $user,
                'user_id' => $user->id,
                'user_type' => get_class($user),
                'key' => 'admin_' . $user->id
            ];
        }

        if (Auth::guard('dosen')->check()) {
            $user = Auth::guard('dosen')->user();
            return [
                'role' => 'dosen',
                'user' => $user,
                'user_id' => $user->id,
                'user_type' => get_class($user),
                'key' => 'dosen_' . $user->id
            ];
        }

        if (Auth::guard('mahasiswa')->check()) {
            $user = Auth::guard('mahasiswa')->user();
            return [
                'role' => 'mahasiswa',
                'user' => $user,
                'user_id' => $user->id,
                'user_type' => get_class($user),
                'key' => 'mhs_' . $user->id
            ];
        }

        if (request()->user()) {
            $user = request()->user();
            return [
                'role' => 'admin',
                'user' => $user,
                'user_id' => $user->id,
                'user_type' => get_class($user),
                'key' => 'admin_' . $user->id
            ];
        }

        return null;
    }

    /**
     * Fetch active notifications for current user (or guest)
     */
    public function fetch(Request $request)
    {
        $auth = $this->getCurrentAuth();

        // 1. GUEST NOTIFICATIONS (Public / Landing Page)
        if (!$auth) {
            $guestNotifications = [];
            
            try {
                // Fetch recent published announcements
                $pengumuman = Pengumuman::where('status', 'Publish')
                    ->latest()
                    ->take(3)
                    ->get();

                foreach ($pengumuman as $item) {
                    $guestNotifications[] = [
                        'id' => 'png_' . $item->id,
                        'title' => 'Pengumuman: ' . $item->name,
                        'message' => Str::limit(strip_tags($item->content), 85),
                        'url' => route('root.viewPengumuman', $item->slug),
                        'icon' => 'ti ti-speakerphone',
                        'color' => 'red',
                        'is_read' => false,
                        'time_ago' => $item->created_at ? Carbon::parse($item->created_at)->locale('id')->diffForHumans() : 'Baru saja',
                        'type' => 'pengumuman',
                    ];
                }

                // Fetch recent published news
                $berita = Berita::where('status', 'Publish')
                    ->latest()
                    ->take(2)
                    ->get();

                foreach ($berita as $item) {
                    $guestNotifications[] = [
                        'id' => 'brt_' . $item->id,
                        'title' => 'Berita: ' . $item->name,
                        'message' => Str::limit(strip_tags($item->content), 85),
                        'url' => route('root.viewBerita', $item->slug),
                        'icon' => 'ti ti-news',
                        'color' => 'green',
                        'is_read' => false,
                        'time_ago' => $item->created_at ? Carbon::parse($item->created_at)->locale('id')->diffForHumans() : 'Baru saja',
                        'type' => 'berita',
                    ];
                }
            } catch (\Throwable $th) {
                // Ignore fallback error
            }

            return response()->json([
                'success' => true,
                'role' => 'guest',
                'unread_count' => count($guestNotifications),
                'notifications' => $guestNotifications
            ], 200);
        }

        // 2. AUTHENTICATED USER NOTIFICATIONS
        $userKey = $auth['key'];
        $role = $auth['role'];
        $userId = $auth['user_id'];
        $userType = $auth['user_type'];
        $currentUser = $auth['user'];

        // Get database notifications targeted directly or broadcast to role
        $query = InAppNotification::where(function ($q) use ($userId, $userType, $role) {
            $q->where(function ($sub) use ($userId, $userType, $role) {
                $sub->where('user_id', $userId)
                    ->where(function ($ut) use ($userType, $role) {
                        $ut->where('user_type', $userType)
                           ->orWhere('user_type', $role);
                    })
                    ->whereNull('cleared_at');
            })->orWhere(function ($sub) use ($role) {
                $sub->whereNull('user_id')
                    ->whereIn('target_role', [$role, 'all'])
                    ->whereNull('cleared_at');
            });
        })
        ->orderBy('id', 'desc')
        ->take(20)
        ->get();

        // Filter out notifications cleared by this broadcast user
        $filtered = $query->filter(function ($item) use ($userKey) {
            return !$item->isClearedBy($userKey);
        })->values();

        $formatted = [];
        $unreadCount = 0;

        $clearedNonDb = session()->get('cleared_notifs_' . $userKey, []);
        $clearedAllTime = session()->get('cleared_all_dynamic_' . $userKey, null);
        $markedAllReadTime = session()->get('marked_all_read_dynamic_' . $userKey, null);

        // A. SPP & TERMINAL & PAYMENT NOTIFICATIONS FOR MAHASANTRI
        if ($role === 'mahasiswa' && $currentUser instanceof Mahasantri) {
            // 1. Check verified payments to direct mahasantri to print kwitansi
            try {
                $verifiedPayments = \App\Models\Keuangan\PaymentTransaction::where('mahasiswa_id', $currentUser->id)
                    ->where('status', 'verified')
                    ->orderBy('id', 'desc')
                    ->take(3)
                    ->get();

                foreach ($verifiedPayments as $vp) {
                    $vpId = 'pay_ver_' . $vp->id;
                    if (in_array($vpId, $clearedNonDb)) continue;
                    $vpDate = $vp->verified_at ?? $vp->created_at ?? now();
                    if ($clearedAllTime && $vpDate->timestamp <= $clearedAllTime) continue;

                    $isRead = ($markedAllReadTime && $vpDate->timestamp <= $markedAllReadTime)
                        || in_array($vpId, session()->get('read_notifs_' . $userKey, []));

                    if (!$isRead) {
                        $unreadCount++;
                    }

                    $receiptUrl = \Illuminate\Support\Facades\Route::has('mahasiswa.payment.view-receipt')
                        ? route('mahasiswa.payment.view-receipt', $vp->id)
                        : (\Illuminate\Support\Facades\Route::has('mahasiswa.payment.history') ? route('mahasiswa.payment.history') : url('/mahasiswa/payment'));

                    $tagihanTitle = $vp->tagihan->name ?? ($vp->tagihan->desc ?? 'Pembayaran Akademik');

                    $formatted[] = [
                        'id' => $vpId,
                        'title' => 'Pembayaran Berhasil: ' . $tagihanTitle,
                        'message' => 'Pembayaran Rp ' . number_format($vp->total_amount, 0, ',', '.') . ' telah diverifikasi. Silakan klik di sini untuk cetak kwitansi.',
                        'url' => $receiptUrl,
                        'icon' => 'ti ti-file-certificate',
                        'color' => 'green',
                        'is_read' => $isRead,
                        'time_ago' => $vpDate ? Carbon::parse($vpDate)->locale('id')->diffForHumans() : 'Baru saja',
                        'created_at' => Carbon::parse($vpDate)->toISOString(),
                        'type' => 'pembayaran_berhasil',
                        'category' => 'keuangan',
                        'category_label' => 'Keuangan',
                    ];
                }
            } catch (\Throwable $th) {
                // Ignore query error
            }

            // 2. Check terminal status
            if ($currentUser->isTerminal()) {
                $termUrl = \Illuminate\Support\Facades\Route::has('mahasiswa.payment.index') 
                    ? route('mahasiswa.payment.index') 
                    : url('/mahasiswa/payment');

                $cleanMsg = $currentUser->termination_reason ?: 'Akun Anda sedang dibekukan karena tunggakan SPP. Silakan hubungi bagian keuangan atau lunasi tagihan.';
                $cleanMsg = str_ireplace(
                    ['terminal otomatis', 'status terminal', 'di-terminal', 'diterminal', 'terminal'],
                    ['dibekukan otomatis', 'status dibekukan', 'dibekukan', 'dibekukan', 'dibekukan'],
                    $cleanMsg
                );

                $formatted[] = [
                    'id' => 'spp_terminal_' . $currentUser->id,
                    'title' => 'Akses Akademik Dibatasi (Akun Dibekukan)',
                    'message' => $cleanMsg,
                    'url' => $termUrl,
                    'icon' => 'ti ti-lock',
                    'color' => 'red',
                    'is_read' => false,
                    'time_ago' => $currentUser->terminated_at ? Carbon::parse($currentUser->terminated_at)->locale('id')->diffForHumans() : 'Saat ini',
                    'type' => 'terminal_spp',
                ];
                $unreadCount++;
            } elseif ($currentUser->hasActiveDispensation()) {
                $dispUrl = \Illuminate\Support\Facades\Route::has('mahasiswa.payment.index') 
                    ? route('mahasiswa.payment.index') 
                    : url('/mahasiswa/payment');

                $formatted[] = [
                    'id' => 'spp_dispensation_' . $currentUser->id,
                    'title' => 'Masa Dispensasi Aktif',
                    'message' => 'Anda memiliki dispensasi akses hingga ' . ($currentUser->dispensation_until ? $currentUser->dispensation_until->format('d/m/Y') : '-') . ' (sisa ' . $currentUser->getDispensationDaysRemaining() . ' hari). Mohon selesaikan pelunasan sebelum batas tanggal tersebut.',
                    'url' => $dispUrl,
                    'icon' => 'ti ti-discount-check',
                    'color' => 'yellow',
                    'is_read' => false,
                    'time_ago' => 'Aktif',
                    'type' => 'dispensasi_spp',
                ];
                $unreadCount++;
            }

            // 3. Check pending / unpaid bills
            try {
                $unpaidBills = TagihanKuliah::where('mahasiswa_id', $currentUser->id)
                    ->whereIn('payment_status', ['Pending', 'Belum Bayar'])
                    ->orderBy('id', 'desc')
                    ->take(3)
                    ->get();

                foreach ($unpaidBills as $bill) {
                    $billId = 'bill_' . $bill->id;
                    if (in_array($billId, $clearedNonDb)) continue;

                    $billUrl = \Illuminate\Support\Facades\Route::has('mahasiswa.payment.create')
                        ? route('mahasiswa.payment.create', $bill->id)
                        : (\Illuminate\Support\Facades\Route::has('mahasiswa.payment.index') ? route('mahasiswa.payment.index') : url('/mahasiswa/payment'));

                    $formatted[] = [
                        'id' => $billId,
                        'title' => 'Tagihan Belum Lunas: ' . ($bill->desc ?: 'SPP Kuliah'),
                        'message' => 'Nominal: Rp ' . number_format($bill->amount, 0, ',', '.') . ($bill->due_date ? ' • Jatuh tempo: ' . Carbon::parse($bill->due_date)->format('d/m/Y') : ''),
                        'url' => $billUrl,
                        'icon' => 'ti ti-receipt',
                        'color' => 'yellow',
                        'is_read' => false,
                        'time_ago' => $bill->created_at ? Carbon::parse($bill->created_at)->locale('id')->diffForHumans() : 'Tagihan baru',
                        'type' => 'tagihan_spp',
                    ];
                    $unreadCount++;
                }
            } catch (\Throwable $th) {
                // Ignore query error
            }

            // 4. Check draft KRS awaiting submission
            try {
                $draftKrsList = \App\Models\Mahasantri\KrsMahasiswa::where('mahasiswa_id', $currentUser->id)
                    ->where('status', 'draft')
                    ->whereHas('details')
                    ->with('details')
                    ->latest()
                    ->get();

                foreach ($draftKrsList as $dkrs) {
                    $dkrsId = 'krs_draft_' . $dkrs->id;
                    if (in_array($dkrsId, $clearedNonDb)) continue;

                    $krsUrl = \Illuminate\Support\Facades\Route::has('mahasiswa.krs.index')
                        ? route('mahasiswa.krs.index')
                        : url('/mahasiswa/krs');

                    $totalSks = $dkrs->details->sum('sks');
                    $totalMk = $dkrs->details->count();

                    $formatted[] = [
                        'id' => $dkrsId,
                        'title' => "KRS Semester {$dkrs->semester} Masih Draft ({$totalSks} SKS)",
                        'message' => "Anda telah memilih {$totalMk} mata kuliah ({$totalSks} SKS) namun belum menekan 'Ajukan KRS'. Segera ajukan agar disetujui Dosen Penasehat / Akademik.",
                        'url' => $krsUrl,
                        'icon' => 'ti ti-file-text',
                        'color' => 'yellow',
                        'is_read' => false,
                        'time_ago' => $dkrs->updated_at ? Carbon::parse($dkrs->updated_at)->locale('id')->diffForHumans() : 'KRS Aktif',
                        'type' => 'krs_draft',
                        'category' => 'akademik',
                        'category_label' => 'Akademik',
                    ];
                    $unreadCount++;
                }
            } catch (\Throwable $th) {
                // Ignore query error
            }
        }

        $isFinanceStaff = ($currentUser && (
            (isset($currentUser->raw_type) && $currentUser->raw_type == 2) || 
            (isset($currentUser->type) && (str_contains(strtolower($currentUser->type), 'keuangan') || $currentUser->type == 'Departement Keuangan')) ||
            (isset($currentUser->prefix) && str_contains($currentUser->prefix, 'finance'))
        ));

        // B. IN-APP DATABASE NOTIFICATIONS (KRS, etc.)
        foreach ($filtered as $item) {
            $cat = $this->resolveCategory($item->type);

            // Exclude KRS notifications for finance staff
            if ($isFinanceStaff && ($cat['key'] === 'krs' || str_starts_with(strtolower((string)$item->type), 'krs'))) {
                continue;
            }

            $isRead = $item->isReadBy($userKey);
            if (!$isRead) {
                $unreadCount++;
            }

            $createdAtCarbon = $item->created_at ? Carbon::parse($item->created_at) : now();
            $timeAgo = $createdAtCarbon->locale('id')->diffForHumans();

            $formatted[] = [
                'id' => (string)$item->id,
                'title' => $item->title,
                'message' => $item->message,
                'url' => $item->url ?: '#',
                'icon' => $item->icon ?: 'ti ti-bell',
                'color' => $item->color ?: ($isRead ? 'green' : 'red'),
                'is_read' => $isRead,
                'time_ago' => $timeAgo,
                'created_at' => $createdAtCarbon->toISOString(),
                'type' => $item->type,
                'category' => $cat['key'],
                'category_label' => $cat['label'],
            ];
        }

        // C. CAMPUS ANNOUNCEMENTS (Appended for all logged in users)
        try {
            $activeAnnouncements = Pengumuman::where('status', 'Publish')
                ->latest()
                ->take(4)
                ->get();

            foreach ($activeAnnouncements as $ann) {
                $annId = 'png_all_' . $ann->id;
                $annCreatedAt = $ann->created_at ? Carbon::parse($ann->created_at) : now();

                // Skip if dismissed specifically or cleared via "Bersihkan Semua"
                if (in_array($annId, $clearedNonDb)) continue;
                if ($clearedAllTime && $annCreatedAt->timestamp <= $clearedAllTime) continue;

                $isRead = ($markedAllReadTime && $annCreatedAt->timestamp <= $markedAllReadTime);
                if (!$isRead) {
                    $unreadCount++;
                }

                $formatted[] = [
                    'id' => $annId,
                    'title' => 'Pengumuman: ' . $ann->name,
                    'message' => Str::limit(strip_tags($ann->content), 85),
                    'url' => route('root.viewPengumuman', $ann->slug),
                    'icon' => 'ti ti-speakerphone',
                    'color' => 'blue',
                    'is_read' => $isRead,
                    'time_ago' => $annCreatedAt->locale('id')->diffForHumans(),
                    'created_at' => $annCreatedAt->toISOString(),
                    'type' => 'pengumuman',
                    'category' => 'pengumuman',
                    'category_label' => 'Pengumuman',
                ];
            }
        } catch (\Throwable $th) {
            // Ignore announcement query error
        }

        // Calculate count per category
        $catCounts = [
            'all' => count($formatted),
            'krs' => 0,
            'akademik' => 0,
            'pengumuman' => 0,
            'keuangan' => 0,
            'system' => 0,
        ];

        foreach ($formatted as $f) {
            $c = $f['category'] ?? 'system';
            if (isset($catCounts[$c])) {
                $catCounts[$c]++;
            } else {
                $catCounts['system']++;
            }
        }

        return response()->json([
            'success' => true,
            'role' => $role,
            'unread_count' => $unreadCount,
            'categories' => $catCounts,
            'notifications' => array_slice($formatted, 0, 20)
        ]);
    }

    /**
     * Resolve category for notification item
     */
    private function resolveCategory($type)
    {
        $type = strtolower((string)$type);
        if (str_starts_with($type, 'krs')) {
            return ['key' => 'krs', 'label' => 'KRS'];
        }
        if (str_contains($type, 'risalah') || str_contains($type, 'bimbingan') || str_contains($type, 'judul') || str_contains($type, 'munaqasyah')) {
            return ['key' => 'akademik', 'label' => 'Akademik'];
        }
        if ($type === 'pengumuman' || $type === 'berita') {
            return ['key' => 'pengumuman', 'label' => 'Pengumuman'];
        }
        if (str_contains($type, 'spp') || str_contains($type, 'bill') || str_contains($type, 'pembayaran') || str_contains($type, 'terminal')) {
            return ['key' => 'keuangan', 'label' => 'Keuangan'];
        }
        return ['key' => 'system', 'label' => 'Sistem'];
    }

    private function canAccessNotification(InAppNotification $notification, array $auth): bool
    {
        if ($notification->user_id !== null) {
            return (int) $notification->user_id === (int) $auth['user_id']
                && in_array($notification->user_type, [$auth['user_type'], $auth['role']], true);
        }

        return in_array($notification->target_role, [$auth['role'], 'all'], true);
    }

    /**
     * Mark single notification as read
     */
    public function markAsRead(Request $request, $id)
    {
        $auth = $this->getCurrentAuth();
        if (!$auth) {
            return response()->json(['success' => true]);
        }

        if (is_numeric($id)) {
            $notification = InAppNotification::find($id);
            if ($notification) {
                if (!$this->canAccessNotification($notification, $auth)) {
                    return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
                }
                $notification->markAsRead($auth['key']);
            }
        } else {
            $readNonDb = session()->get('read_notifs_' . $auth['key'], []);
            $readNonDb[] = (string)$id;
            session()->put('read_notifs_' . $auth['key'], array_unique($readNonDb));
        }

        return response()->json(['success' => true]);
    }

    /**
     * Clear / Dismiss single notification
     */
    public function clear(Request $request, $id)
    {
        $auth = $this->getCurrentAuth();
        if (!$auth) {
            return response()->json(['success' => true]);
        }

        if (is_numeric($id)) {
            $notification = InAppNotification::find($id);
            if ($notification) {
                if (!$this->canAccessNotification($notification, $auth)) {
                    return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
                }
                $notification->markAsCleared($auth['key']);
            }
        } else {
            $clearedNonDb = session()->get('cleared_notifs_' . $auth['key'], []);
            $clearedNonDb[] = (string)$id;
            session()->put('cleared_notifs_' . $auth['key'], array_unique($clearedNonDb));
        }

        return response()->json(['success' => true]);
    }

    /**
     * Mark all active notifications as read
     */
    public function markAllRead(Request $request)
    {
        $auth = $this->getCurrentAuth();
        if (!$auth) {
            return response()->json(['success' => true]);
        }

        $userKey = $auth['key'];
        $role = $auth['role'];
        $userId = $auth['user_id'];
        $userType = $auth['user_type'];

        $notifications = InAppNotification::where(function ($q) use ($userId, $userType, $role) {
            $q->where(function ($sub) use ($userId, $userType, $role) {
                $sub->where('user_id', $userId)
                    ->where(function ($ut) use ($userType, $role) {
                        $ut->where('user_type', $userType)
                           ->orWhere('user_type', $role);
                    });
            })->orWhere(function ($sub) use ($role) {
                $sub->whereNull('user_id')->whereIn('target_role', [$role, 'all']);
            });
        })
        ->whereNull('cleared_at')
        ->get();

        foreach ($notifications as $notification) {
            $notification->markAsRead($userKey);
        }

        session()->put('marked_all_read_dynamic_' . $userKey, now()->timestamp);

        return response()->json(['success' => true]);
    }

    /**
     * Clear / Dismiss all active notifications
     */
    public function clearAll(Request $request)
    {
        $auth = $this->getCurrentAuth();
        if (!$auth) {
            return response()->json(['success' => true]);
        }

        $userKey = $auth['key'];
        $role = $auth['role'];
        $userId = $auth['user_id'];
        $userType = $auth['user_type'];

        $notifications = InAppNotification::where(function ($q) use ($userId, $userType, $role) {
            $q->where(function ($sub) use ($userId, $userType, $role) {
                $sub->where('user_id', $userId)
                    ->where(function ($ut) use ($userType, $role) {
                        $ut->where('user_type', $userType)
                           ->orWhere('user_type', $role);
                    });
            })->orWhere(function ($sub) use ($role) {
                $sub->whereNull('user_id')->whereIn('target_role', [$role, 'all']);
            });
        })
        ->whereNull('cleared_at')
        ->get();

        foreach ($notifications as $notification) {
            $notification->markAsCleared($userKey);
        }

        session()->put('cleared_all_dynamic_' . $userKey, now()->timestamp);

        return response()->json(['success' => true]);
    }
}
