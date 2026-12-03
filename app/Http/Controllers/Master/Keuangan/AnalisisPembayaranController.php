<?php

namespace App\Http\Controllers\Master\Keuangan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Keuangan\PaymentTransaction;
use App\Models\Keuangan\TagihanKuliah;
use App\Models\Keuangan\Saldo;
use App\Models\Mahasantri;
use App\Models\Akademik\TahunAkademik;
use App\Models\Akademik\ProgramStudi;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class AnalisisPembayaranController extends Controller
{
    public function index(Request $request)
    {
        $data['menus'] = 'Analisis Pembayaran';
        $data['pages'] = 'Dashboard Analisis';
        $data['academy'] = config('app.name', 'SIAKAD');
        $routeParts = request()->route() ? explode('.', (string)request()->route()->getName()) : [];
        $validPrefixes = ['web-admin', 'akademik', 'finance', 'kemahasiswaan', 'it', 'library', 'umum', 'admisi'];
        $prefix = (!empty($routeParts[0]) && in_array($routeParts[0], $validPrefixes))
            ? $routeParts[0]
            : (auth()->user() ? str_replace('.', '', auth()->user()->prefix) : 'finance');
        $data['spref'] = $prefix . '.';
        // Get real web settings to use consistent logo
        try {
            $data['webs'] = \App\Models\Pengaturan\WebSetting::getSettings();
        } catch (\Exception $e) {
            // Fallback if WebSetting doesn't exist
            $data['webs'] = (object)[
                'school_name' => 'SIAKAD', 
                'school_apps' => 'Finance System',
                'school_logo_hori' => asset('logo.png')
            ];
        }
        
        // Get filter parameters
        $startDate = $request->get('start_date', Carbon::now()->subMonths(6)->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->addMonth()->endOfMonth()->format('Y-m-d'));
        $takaId = $request->get('taka_id');
        $prodiId = $request->get('prodi_id');
        
        // Base Saldo Query with filters
        $baseSaldoQuery = Saldo::where('type', 'Pemasukan')
            ->where('status', 'Sukses')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        
        if ($takaId) {
            $baseSaldoQuery->whereHas('tagihan', function($q) use ($takaId) {
                $q->where('taka_id', $takaId);
            });
        }
        if ($prodiId) {
            $baseSaldoQuery->whereHas('tagihan.mahasiswa', function($q) use ($prodiId) {
                $q->where('prodi_id', $prodiId);
            });
        }

        // Base Tagihan Query with filters
        $baseTagihanQuery = TagihanKuliah::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        if ($takaId) {
            $baseTagihanQuery->where('taka_id', $takaId);
        }
        if ($prodiId) {
            $baseTagihanQuery->whereHas('mahasiswa', function($q) use ($prodiId) {
                $q->where('prodi_id', $prodiId);
            });
        }

        $totalCollected = (clone $baseSaldoQuery)->sum('amount') ?? 0;
        $successfulTransactions = (clone $baseSaldoQuery)->count();
        $totalTransactions = $successfulTransactions;
        $data['totalCollected'] = $totalCollected;
        $data['successfulTransactions'] = $successfulTransactions;
        $data['successRate'] = 100.0;
        
        // Average Payment Time (days from tagihan created to payment)
        try {
            $avgQuery = Saldo::select(DB::raw('AVG(DATEDIFF(saldos.created_at, tagihan_kuliahs.created_at)) as avg_days'))
                ->join('tagihan_kuliahs', 'saldos.tagihan_id', '=', 'tagihan_kuliahs.id')
                ->where('saldos.status', 'Sukses')
                ->where('saldos.type', 'Pemasukan')
                ->whereBetween('saldos.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            
            if ($takaId) {
                $avgQuery->where('tagihan_kuliahs.taka_id', $takaId);
            }
            if ($prodiId) {
                $avgQuery->whereHas('tagihan.mahasiswa', function($q) use ($prodiId) {
                    $q->where('prodi_id', $prodiId);
                });
            }
            $avgPaymentTime = $avgQuery->first();
            $data['averagePaymentTime'] = max(0, round($avgPaymentTime->avg_days ?? 0, 1));
        } catch (\Exception $e) {
            $data['averagePaymentTime'] = 0;
        }
        
        // Peak Payment Hour
        $peakHourRow = (clone $baseSaldoQuery)
            ->select(DB::raw('HOUR(created_at) as hour'), DB::raw('COUNT(*) as count'))
            ->groupBy(DB::raw('HOUR(created_at)'))
            ->orderByDesc('count')
            ->first();
        $data['peakPaymentHour'] = $peakHourRow->hour ?? 8;
        
        // Collection Efficiency
        $totalBilled = (clone $baseTagihanQuery)->sum('amount') ?? 0;
        $data['totalBilled'] = $totalBilled;
        $collectionEfficiencyPercentage = $totalBilled > 0 ? 
            round(($totalCollected / $totalBilled) * 100, 1) : 0;
        $data['collectionEfficiencyPercentage'] = $collectionEfficiencyPercentage;
        
        // Dynamic Trend Calculation (Monthly or Daily depending on range)
        $startCarbon = Carbon::parse($startDate);
        $endCarbon = Carbon::parse($endDate);
        $diffMonths = $startCarbon->diffInMonths($endCarbon);

        $monthlyTrend = collect();
        if ($diffMonths <= 2) {
            $dailySummaries = (clone $baseSaldoQuery)
                ->selectRaw("DATE(created_at) as date, SUM(amount) as total_amount, COUNT(*) as transaction_count")
                ->groupByRaw("DATE(created_at)")
                ->get()
                ->keyBy('date');

            $curr = $startCarbon->copy();
            while ($curr->lte($endCarbon)) {
                $key = $curr->format('Y-m-d');
                $summary = $dailySummaries->get($key);
                $monthlyTrend->push((object)[
                    'label' => $curr->translatedFormat('d M'),
                    'year' => $curr->year,
                    'month' => $curr->month,
                    'total_amount' => $summary ? (float)$summary->total_amount : 0.0,
                    'transaction_count' => $summary ? (int)$summary->transaction_count : 0
                ]);
                $curr->addDay();
            }
        } else {
            $monthlySummaries = (clone $baseSaldoQuery)
                ->selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, SUM(amount) as total_amount, COUNT(*) as transaction_count')
                ->groupByRaw('YEAR(created_at), MONTH(created_at)')
                ->get()
                ->keyBy(function($item) {
                    return $item->year . '-' . str_pad($item->month, 2, '0', STR_PAD_LEFT);
                });

            $curr = $startCarbon->copy()->startOfMonth();
            $endMonth = $endCarbon->copy()->endOfMonth();
            while ($curr->lte($endMonth)) {
                $key = $curr->format('Y-m');
                $summary = $monthlySummaries->get($key);
                $monthlyTrend->push((object)[
                    'label' => $curr->translatedFormat('M Y'),
                    'year' => $curr->year,
                    'month' => $curr->month,
                    'total_amount' => $summary ? (float)$summary->total_amount : 0.0,
                    'transaction_count' => $summary ? (int)$summary->transaction_count : 0
                ]);
                $curr->addMonth();
            }
        }
        $data['trendData'] = $monthlyTrend;
        
        // Payment Method Analysis - joined with payment_transactions & payment_methods
        $paymentMethodsRaw = Saldo::leftJoin('payment_transactions', 'saldos.transaction_code', '=', 'payment_transactions.transaction_code')
            ->leftJoin('payment_methods', 'payment_transactions.payment_method_id', '=', 'payment_methods.id')
            ->select(
                DB::raw("COALESCE(payment_methods.name, 'Tunai') as method_name"),
                DB::raw('COUNT(saldos.id) as transaction_count'),
                DB::raw('SUM(saldos.amount) as total_amount'),
                DB::raw('AVG(saldos.amount) as avg_amount'),
                DB::raw('MIN(saldos.created_at) as first_payment'),
                DB::raw('MAX(saldos.created_at) as last_payment')
            )
            ->where('saldos.status', 'Sukses')
            ->where('saldos.type', 'Pemasukan')
            ->whereBetween('saldos.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->groupBy(DB::raw("COALESCE(payment_methods.name, 'Tunai')"))
            ->get();
        
        // Group by detected payment method
        $paymentMethodGroups = [];
        foreach ($paymentMethodsRaw as $item) {
            $methodName = $this->detectPaymentMethod($item->method_name);
            
            if (!isset($paymentMethodGroups[$methodName])) {
                $paymentMethodGroups[$methodName] = [
                    'transaction_count' => 0,
                    'total_amount' => 0,
                    'avg_amount' => 0,
                    'first_payment' => $item->first_payment,
                    'last_payment' => $item->last_payment,
                    'sources' => []
                ];
            }
            
            $paymentMethodGroups[$methodName]['transaction_count'] += $item->transaction_count;
            $paymentMethodGroups[$methodName]['total_amount'] += $item->total_amount;
            $paymentMethodGroups[$methodName]['sources'][] = $item->source;
            
            // Update date ranges
            if ($item->first_payment < $paymentMethodGroups[$methodName]['first_payment']) {
                $paymentMethodGroups[$methodName]['first_payment'] = $item->first_payment;
            }
            if ($item->last_payment > $paymentMethodGroups[$methodName]['last_payment']) {
                $paymentMethodGroups[$methodName]['last_payment'] = $item->last_payment;
            }
        }
        
        // Convert to collection with proper formatting
        $paymentMethodAnalysis = collect($paymentMethodGroups)->map(function($item, $methodName) use ($successfulTransactions) {
            $percentage = $successfulTransactions > 0 ? 
                round(($item['transaction_count'] / $successfulTransactions) * 100, 1) : 0;
            
            $avgAmount = $item['transaction_count'] > 0 ? 
                round($item['total_amount'] / $item['transaction_count'], 0) : 0;
            
            return (object)[
                'name' => $methodName,
                'total' => $item['total_amount'],
                'total_amount' => $item['total_amount'],
                'count' => $item['transaction_count'],
                'transaction_count' => $item['transaction_count'],
                'percentage' => $percentage,
                'avg_amount' => $avgAmount,
                'first_payment' => Carbon::parse($item['first_payment'])->format('Y-m-d'),
                'last_payment' => Carbon::parse($item['last_payment'])->format('Y-m-d'),
                'sources_count' => count($item['sources'])
            ];
        });
        
        $data['paymentMethodAnalysis'] = $paymentMethodAnalysis->isNotEmpty() ? $paymentMethodAnalysis : collect([
            (object)[
                'name' => 'Transfer Bank', 'total' => 0, 'total_amount' => 0, 'count' => 0, 
                'transaction_count' => 0, 'percentage' => 0, 'avg_amount' => 0,
                'first_payment' => Carbon::now()->format('Y-m-d'),
                'last_payment' => Carbon::now()->format('Y-m-d')
            ]
        ]);
        
        // Success Rate by Payment Method - Auto-detect and calculate for each method
        $successRateByMethod = [];
        foreach ($paymentMethodGroups as $methodName => $methodData) {
            // For Saldo table, all entries are already successful (status = 'Sukses')
            // So success rate is 100% for all methods in Saldo
            $successRateByMethod[] = (object)[
                'payment_method' => $methodName,
                'success_rate' => 100.0, // All Saldo entries are successful
                'successful_payments' => $methodData['transaction_count'],
                'total_attempts' => $methodData['transaction_count'],
                'total_amount' => $methodData['total_amount'],
                'avg_amount' => $methodData['transaction_count'] > 0 ? 
                    round($methodData['total_amount'] / $methodData['transaction_count'], 0) : 0
            ];
        }
        
        $data['successRateAnalysis'] = collect($successRateByMethod)->isNotEmpty() ? 
            collect($successRateByMethod) : collect([
                (object)[
                    'payment_method' => 'Pembayaran Manual', 
                    'success_rate' => 100, 
                    'successful_payments' => $successfulTransactions, 
                    'total_attempts' => $totalTransactions,
                    'total_amount' => $totalCollected,
                    'avg_amount' => $successfulTransactions > 0 ? round($totalCollected / $successfulTransactions, 0) : 0
                ]
            ]);
        
        // Student Payment Behavior - Real data from Saldo table grouped by student ID
        $studentBehaviorRaw = Saldo::join('tagihan_kuliahs', 'saldos.tagihan_id', '=', 'tagihan_kuliahs.id')
            ->join('mahasiswas', 'tagihan_kuliahs.mahasiswa_id', '=', 'mahasiswas.id')
            ->leftJoin('program_studis', 'mahasiswas.prodi_id', '=', 'program_studis.id')
            ->select('tagihan_kuliahs.mahasiswa_id', 'mahasiswas.name', 'mahasiswas.numb_nim', 'program_studis.name as prodi_name')
            ->selectRaw('SUM(saldos.amount) as total_paid')
            ->selectRaw('COUNT(saldos.id) as payment_frequency')
            ->selectRaw('AVG(saldos.amount) as avg_payment')
            ->selectRaw('DATEDIFF(MAX(saldos.created_at), MIN(saldos.created_at)) as payment_span_days')
            ->where('saldos.status', 'Sukses')
            ->where('saldos.type', 'Pemasukan')
            ->whereNotNull('saldos.tagihan_id')
            ->whereBetween('saldos.created_at', [$startDate, $endDate]);

        if ($takaId) {
            $studentBehaviorRaw->where('tagihan_kuliahs.taka_id', $takaId);
        }
        if ($prodiId) {
            $studentBehaviorRaw->where('mahasiswas.prodi_id', $prodiId);
        }

        $studentBehaviorRaw = $studentBehaviorRaw->groupBy('tagihan_kuliahs.mahasiswa_id', 'mahasiswas.name', 'mahasiswas.numb_nim', 'program_studis.name')
            ->orderByDesc('total_paid')
            ->limit(10)
            ->get();
        
        $studentBehavior = collect();
        foreach ($studentBehaviorRaw as $behavior) {
            $studentBehavior->push((object)[
                'numb_nim' => $behavior->numb_nim ?? '-',
                'name' => $behavior->name,
                'prodi_name' => $behavior->prodi_name ?? '-',
                'total_paid' => $behavior->total_paid,
                'payment_frequency' => $behavior->payment_frequency,
                'avg_payment' => $behavior->avg_payment,
                'payment_span_days' => $behavior->payment_span_days ?? 0
            ]);
        }
        
        // Fallback if no data
        if ($studentBehavior->isEmpty()) {
            $studentBehavior = collect([
                (object)['numb_nim' => '-', 'name' => 'Belum ada data', 'prodi_name' => '-', 'total_paid' => 0, 'payment_frequency' => 0, 'avg_payment' => 0, 'payment_span_days' => 0]
            ]);
        }
        
        $data['studentBehavior'] = $studentBehavior;
        
        // Outstanding Analysis by Program Studi - Real data from TagihanKuliah
        try {
            $prodis = ProgramStudi::when($prodiId, function($q) use ($prodiId) {
                $q->where('id', $prodiId);
            })->get();

            $outstandingAnalysis = collect();
            foreach ($prodis as $prodi) {
                $pQuery = TagihanKuliah::whereHas('mahasiswa', function($q) use ($prodi) {
                    $q->where('prodi_id', $prodi->id);
                });
                if ($takaId) {
                    $pQuery->where('taka_id', $takaId);
                }

                $totalBills = (clone $pQuery)->count();
                $totalAmount = (clone $pQuery)->sum('amount') ?? 0;

                // Tunggakan riil adalah tagihan dengan status belum sukses (Pending & Cicilan)
                $unpaidQuery = (clone $pQuery)->where('status', '!=', 'Sukses');
                $overdueCount = (clone $unpaidQuery)->count();
                $overdueAmount = (clone $unpaidQuery)->sum('amount') ?? 0;

                if ($totalBills > 0) {
                    $outstandingAnalysis->push((object)[
                        'prodi_name' => $prodi->name,
                        'total_bills' => $totalBills,
                        'total_amount' => $totalAmount,
                        'overdue_count' => $overdueCount,
                        'overdue_amount' => $overdueAmount
                    ]);
                }
            }
            
            $data['outstandingAnalysis'] = $outstandingAnalysis->isNotEmpty() ? $outstandingAnalysis : collect([
                (object)['prodi_name' => 'Semua tagihan sudah dibayar', 'total_bills' => 0, 'total_amount' => 0, 'overdue_count' => 0, 'overdue_amount' => 0]
            ]);
            
        } catch (\Exception $e) {
            $data['outstandingAnalysis'] = collect([
                (object)['prodi_name' => 'Error loading data', 'total_bills' => 0, 'total_amount' => 0, 'overdue_count' => 0, 'overdue_amount' => 0]
            ]);
        }
        
        // Collection Efficiency by Program Studi - Clean separate queries per prodi
        try {
            $prodis = ProgramStudi::when($prodiId, function($q) use ($prodiId) {
                $q->where('id', $prodiId);
            })->get();

            $collectionEfficiency = collect();
            foreach ($prodis as $prodi) {
                $totalStudents = Mahasantri::where('prodi_id', $prodi->id)->count();
                if ($totalStudents === 0) continue;

                $billedQuery = TagihanKuliah::whereHas('mahasiswa', function($q) use ($prodi) {
                    $q->where('prodi_id', $prodi->id);
                });
                if ($takaId) {
                    $billedQuery->where('taka_id', $takaId);
                }
                $totalBilledAmount = (clone $billedQuery)->sum('amount') ?? 0;

                $collectedQuery = Saldo::where('saldos.type', 'Pemasukan')
                    ->where('saldos.status', 'Sukses')
                    ->whereBetween('saldos.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                    ->whereHas('tagihan.mahasiswa', function($q) use ($prodi) {
                        $q->where('prodi_id', $prodi->id);
                    });
                if ($takaId) {
                    $collectedQuery->whereHas('tagihan', function($q) use ($takaId) {
                        $q->where('taka_id', $takaId);
                    });
                }
                $collectedAmount = (clone $collectedQuery)->sum('amount') ?? 0;

                $payingStudents = (clone $collectedQuery)
                    ->join('tagihan_kuliahs', 'saldos.tagihan_id', '=', 'tagihan_kuliahs.id')
                    ->distinct('tagihan_kuliahs.mahasiswa_id')
                    ->count('tagihan_kuliahs.mahasiswa_id');

                $collectionRate = $totalStudents > 0 ? 
                    round(($payingStudents / $totalStudents) * 100, 1) : 0;

                $amountCollectionRate = $totalBilledAmount > 0 ? 
                    round(($collectedAmount / $totalBilledAmount) * 100, 1) : 0;

                $collectionEfficiency->push((object)[
                    'prodi_name' => $prodi->name,
                    'total_students' => $totalStudents,
                    'paying_students' => $payingStudents,
                    'collection_rate' => $collectionRate,
                    'collected_amount' => $collectedAmount,
                    'total_billed_amount' => $totalBilledAmount,
                    'amount_collection_rate' => $amountCollectionRate
                ]);
            }
            
            // Fallback if no data
            if ($collectionEfficiency->isEmpty()) {
                $collectionEfficiency = collect([
                    (object)[
                        'prodi_name' => 'Belum ada data program studi', 
                        'total_students' => 0, 
                        'paying_students' => 0, 
                        'collection_rate' => 0, 
                        'collected_amount' => 0, 
                        'total_billed_amount' => 0, 
                        'amount_collection_rate' => 0
                    ]
                ]);
            }
            
            $data['collectionEfficiency'] = $collectionEfficiency;
        } catch (\Exception $e) {
            $data['collectionEfficiency'] = collect();
        }
        
        // Dynamic Monthly Trend
        $data['monthlyTrend'] = $monthlyTrend;
        
        // Real Hourly Peak Times Analysis (06:00 to 22:00)
        $hourlyRaw = (clone $baseSaldoQuery)
            ->selectRaw('HOUR(created_at) as hour, COUNT(*) as count')
            ->groupByRaw('HOUR(created_at)')
            ->pluck('count', 'hour');

        $peakTimesAnalysis = collect();
        for ($h = 6; $h <= 22; $h++) {
            $peakTimesAnalysis->push((object)[
                'hour' => $h,
                'transaction_count' => (int)($hourlyRaw[$h] ?? 0)
            ]);
        }
        $data['peakTimesAnalysis'] = $peakTimesAnalysis;
        
        // Payment Timing Analysis - fallback data
        $data['paymentTimingAnalysis'] = collect([
            (object)[
                'name' => 'Pembayaran Tepat Waktu',
                'count' => $successfulTransactions,
                'percentage' => 100,
                'first_payment' => Carbon::parse($startDate)->format('Y-m-d'),
                'last_payment' => Carbon::parse($endDate)->format('Y-m-d'),
                'avg_days' => 2
            ],
            (object)[
                'name' => 'Pembayaran Terlambat',
                'count' => 0,
                'percentage' => 0,
                'first_payment' => Carbon::parse($startDate)->format('Y-m-d'),
                'last_payment' => Carbon::parse($endDate)->format('Y-m-d'),
                'avg_days' => 8
            ]
        ]);
        
        // Get real data for dropdowns
        try {
            $data['tahunAkademiks'] = TahunAkademik::orderBy('name', 'desc')->get();
            $data['programStudis'] = ProgramStudi::orderBy('name', 'asc')->get();
        } catch (\Exception $e) {
            // Fallback data
            $data['tahunAkademiks'] = collect([
                (object)['id' => 1, 'name' => '2024/2025 Ganjil'],
                (object)['id' => 2, 'name' => '2023/2024 Genap'],
            ]);
            $data['programStudis'] = collect([
                (object)['id' => 1, 'name' => 'Teknik Informatika'],
                (object)['id' => 2, 'name' => 'Sistem Informasi'],
            ]);
        }
        
        // Current filters
        $data['currentFilters'] = [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'taka_id' => $takaId,
            'prodi_id' => $prodiId,
            'type' => $request->get('type', 'summary')
        ];
        
        return view('master.keuangan.analisis-pembayaran-index', $data);
    }
    
    public function trends(Request $request)
    {
        try {
            $startDate = $request->get('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
            $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
            
            // Daily trends (last 7 days) - using Saldo table
            $daily = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $amount = Saldo::where('status', 'Sukses')
                    ->where('type', 'Pemasukan')
                    ->whereDate('created_at', $date)
                    ->sum('amount') ?? 0;
                $daily[] = $amount;
            }
            
            // Weekly trends (last 4 weeks) - using Saldo table
            $weekly = [];
            for ($i = 3; $i >= 0; $i--) {
                $weekStart = Carbon::now()->subWeeks($i)->startOfWeek();
                $weekEnd = Carbon::now()->subWeeks($i)->endOfWeek();
                $amount = Saldo::where('status', 'Sukses')
                    ->where('type', 'Pemasukan')
                    ->whereBetween('created_at', [$weekStart, $weekEnd])
                    ->sum('amount') ?? 0;
                $weekly[] = $amount;
            }
            
            // Monthly trends (last 5 months) - using Saldo table
            $monthly = [];
            for ($i = 4; $i >= 0; $i--) {
                $monthStart = Carbon::now()->subMonths($i)->startOfMonth();
                $monthEnd = Carbon::now()->subMonths($i)->endOfMonth();
                $amount = Saldo::where('status', 'Sukses')
                    ->where('type', 'Pemasukan')
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->sum('amount') ?? 0;
                $monthly[] = $amount;
            }
            
            return response()->json([
                'success' => true,
                'trends' => [
                    'daily' => $daily,
                    'weekly' => $weekly,
                    'monthly' => $monthly
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving trends data',
                'trends' => [
                    'daily' => [0, 0, 0, 0, 0, 0, 0],
                    'weekly' => [0, 0, 0, 0],
                    'monthly' => [0, 0, 0, 0, 0]
                ]
            ]);
        }
    }
    
    public function export(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->subMonths(6)->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->addMonth()->endOfMonth()->format('Y-m-d'));
        $takaId = $request->get('taka_id');
        $prodiId = $request->get('prodi_id');
        $type = $request->get('type', 'summary');

        if ($type === 'behavior') {
            // Export student behavior / compliance analysis
            $studentBehaviorRaw = Saldo::join('tagihan_kuliahs', 'saldos.tagihan_id', '=', 'tagihan_kuliahs.id')
                ->join('mahasiswas', 'tagihan_kuliahs.mahasiswa_id', '=', 'mahasiswas.id')
                ->leftJoin('program_studis', 'mahasiswas.prodi_id', '=', 'program_studis.id')
                ->select('tagihan_kuliahs.mahasiswa_id', 'mahasiswas.name', 'mahasiswas.numb_nim', 'program_studis.name as prodi_name')
                ->selectRaw('SUM(saldos.amount) as total_paid')
                ->selectRaw('COUNT(saldos.id) as payment_frequency')
                ->selectRaw('AVG(saldos.amount) as avg_payment')
                ->selectRaw('DATEDIFF(MAX(saldos.created_at), MIN(saldos.created_at)) as payment_span_days')
                ->where('saldos.status', 'Sukses')
                ->where('saldos.type', 'Pemasukan')
                ->whereNotNull('saldos.tagihan_id')
                ->whereBetween('saldos.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

            if ($takaId) {
                $studentBehaviorRaw->where('tagihan_kuliahs.taka_id', $takaId);
            }
            if ($prodiId) {
                $studentBehaviorRaw->where('mahasiswas.prodi_id', $prodiId);
            }

            $studentBehaviorRaw = $studentBehaviorRaw->groupBy('tagihan_kuliahs.mahasiswa_id', 'mahasiswas.name', 'mahasiswas.numb_nim', 'program_studis.name')
                ->orderByDesc('total_paid')
                ->get();

            $exportData = [];
            foreach ($studentBehaviorRaw as $student) {
                $behaviorScore = min(100, ($student->payment_frequency * 10) + ($student->payment_span_days > 0 ? (365 / max(1, $student->payment_span_days)) * 20 : 0));
                $exportData[] = [
                    'NIM' => $student->numb_nim ?? '-',
                    'Nama Mahasantri' => $student->name,
                    'Program Studi' => $student->prodi_name ?? '-',
                    'Total Pembayaran (Rp)' => (float)$student->total_paid,
                    'Frekuensi Transaksi' => (int)$student->payment_frequency,
                    'Rata-rata Nominal Transaksi (Rp)' => round((float)$student->avg_payment, 0),
                    'Rentang Pelunasan (Hari)' => (int)($student->payment_span_days ?? 0),
                    'Tingkat Kepatuhan (%)' => round($behaviorScore, 1)
                ];
            }

            return (new \Rap2hpoutre\FastExcel\FastExcel(collect($exportData)))
                ->download('Laporan_Kepatuhan_Mahasantri_' . date('Ymd_His') . '.xlsx');

        } elseif ($type === 'trends') {
            // Export dynamic trend data based on date range & filters
            $start = Carbon::parse($startDate)->startOfDay();
            $end = Carbon::parse($endDate)->endOfDay();
            $monthsDiff = $start->diffInMonths($end);

            $trendQuery = Saldo::where('saldos.status', 'Sukses')
                ->where('saldos.type', 'Pemasukan')
                ->whereBetween('saldos.created_at', [$start, $end]);

            if ($takaId || $prodiId) {
                $trendQuery->whereHas('tagihan', function($q) use ($takaId, $prodiId) {
                    if ($takaId) $q->where('taka_id', $takaId);
                    if ($prodiId) {
                        $q->whereHas('mahasiswa', function($mq) use ($prodiId) {
                            $mq->where('prodi_id', $prodiId);
                        });
                    }
                });
            }

            $exportData = [];
            if ($monthsDiff <= 2) {
                $results = (clone $trendQuery)
                    ->selectRaw('DATE(saldos.created_at) as date, SUM(saldos.amount) as total, COUNT(*) as count')
                    ->groupByRaw('DATE(saldos.created_at)')
                    ->get()
                    ->keyBy('date');

                $curr = $start->copy();
                while ($curr->lte($end)) {
                    $key = $curr->format('Y-m-d');
                    $row = $results->get($key);
                    $exportData[] = [
                        'Tanggal' => $curr->translatedFormat('d F Y'),
                        'Total Penerimaan (Rp)' => (float)($row ? $row->total : 0),
                        'Jumlah Transaksi' => (int)($row ? $row->count : 0)
                    ];
                    $curr->addDay();
                }
            } else {
                $results = (clone $trendQuery)
                    ->selectRaw('YEAR(saldos.created_at) as yr, MONTH(saldos.created_at) as mo, SUM(saldos.amount) as total, COUNT(*) as count')
                    ->groupByRaw('YEAR(saldos.created_at), MONTH(saldos.created_at)')
                    ->get()
                    ->keyBy(function($item) {
                        return $item->yr . '-' . str_pad($item->mo, 2, '0', STR_PAD_LEFT);
                    });

                $curr = $start->copy()->startOfMonth();
                while ($curr->lte($end)) {
                    $key = $curr->format('Y-m');
                    $row = $results->get($key);
                    $exportData[] = [
                        'Bulan' => $curr->translatedFormat('F Y'),
                        'Total Penerimaan (Rp)' => (float)($row ? $row->total : 0),
                        'Jumlah Transaksi' => (int)($row ? $row->count : 0)
                    ];
                    $curr->addMonth();
                }
            }

            return (new \Rap2hpoutre\FastExcel\FastExcel(collect($exportData)))
                ->download('Laporan_Tren_Penerimaan_' . date('Ymd_His') . '.xlsx');

        } else {
            // General executive summary export
            $baseTagihanQuery = TagihanKuliah::query();
            if ($takaId) $baseTagihanQuery->where('tagihan_kuliahs.taka_id', $takaId);
            if ($prodiId) {
                $baseTagihanQuery->whereHas('mahasiswa', function($q) use ($prodiId) {
                    $q->where('prodi_id', $prodiId);
                });
            }

            $totalBilled = (clone $baseTagihanQuery)->sum('amount');
            $totalBillsCount = (clone $baseTagihanQuery)->count();

            $baseSaldoQuery = Saldo::where('saldos.status', 'Sukses')
                ->where('saldos.type', 'Pemasukan')
                ->whereBetween('saldos.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

            if ($takaId || $prodiId) {
                $baseSaldoQuery->whereHas('tagihan', function($q) use ($takaId, $prodiId) {
                    if ($takaId) $q->where('taka_id', $takaId);
                    if ($prodiId) {
                        $q->whereHas('mahasiswa', function($mq) use ($prodiId) {
                            $mq->where('prodi_id', $prodiId);
                        });
                    }
                });
            }

            $totalCollected = (clone $baseSaldoQuery)->sum('amount');
            $successfulTransactions = (clone $baseSaldoQuery)->count();
            $totalOverdue = max(0, $totalBilled - $totalCollected);
            $collectionRate = $totalBilled > 0 ? round(($totalCollected / $totalBilled) * 100, 1) : 0;

            $exportData = [
                ['Indikator Keuangan' => 'Periode Tanggal', 'Nilai' => $startDate . ' s/d ' . $endDate],
                ['Indikator Keuangan' => 'Total Target Tagihan', 'Nilai' => 'Rp ' . number_format($totalBilled, 0, ',', '.')],
                ['Indikator Keuangan' => 'Total Realisasi Terkumpul', 'Nilai' => 'Rp ' . number_format($totalCollected, 0, ',', '.')],
                ['Indikator Keuangan' => 'Sisa Tunggakan (Piutang)', 'Nilai' => 'Rp ' . number_format($totalOverdue, 0, ',', '.')],
                ['Indikator Keuangan' => 'Persentase Capaian Penagihan', 'Nilai' => $collectionRate . '%'],
                ['Indikator Keuangan' => 'Jumlah Tagihan Diterbitkan', 'Nilai' => number_format($totalBillsCount) . ' Tagihan'],
                ['Indikator Keuangan' => 'Jumlah Transaksi Pembayaran Berhasil', 'Nilai' => number_format($successfulTransactions) . ' Transaksi'],
            ];

            return (new \Rap2hpoutre\FastExcel\FastExcel(collect($exportData)))
                ->download('Laporan_Ringkasan_Keuangan_' . date('Ymd_His') . '.xlsx');
        }
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->subMonths(6)->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->addMonth()->endOfMonth()->format('Y-m-d'));
        $takaId = $request->get('taka_id');
        $prodiId = $request->get('prodi_id');

        $takaName = null;
        if ($takaId) {
            $taka = TahunAkademik::find($takaId);
            $takaName = $taka ? $taka->name : null;
        }

        $prodiName = null;
        if ($prodiId) {
            $prodi = ProgramStudi::find($prodiId);
            $prodiName = $prodi ? $prodi->name : null;
        }

        $webs = \App\Models\Pengaturan\WebSetting::getSettings();

        // Base Tagihan Query
        $baseTagihanQuery = TagihanKuliah::query();
        if ($takaId) {
            $baseTagihanQuery->where('tagihan_kuliahs.taka_id', $takaId);
        }
        if ($prodiId) {
            $baseTagihanQuery->whereHas('mahasiswa', function($q) use ($prodiId) {
                $q->where('prodi_id', $prodiId);
            });
        }

        $totalBilled = (clone $baseTagihanQuery)->sum('amount');
        $totalBillsCount = (clone $baseTagihanQuery)->count();
        $totalStudentsCount = (clone $baseTagihanQuery)->distinct('mahasiswa_id')->count('mahasiswa_id');

        // Base Saldo Query
        $baseSaldoQuery = Saldo::where('saldos.status', 'Sukses')
            ->where('saldos.type', 'Pemasukan')
            ->whereBetween('saldos.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        if ($takaId || $prodiId) {
            $baseSaldoQuery->whereHas('tagihan', function($q) use ($takaId, $prodiId) {
                if ($takaId) $q->where('taka_id', $takaId);
                if ($prodiId) {
                    $q->whereHas('mahasiswa', function($mq) use ($prodiId) {
                        $mq->where('prodi_id', $prodiId);
                    });
                }
            });
        }

        $totalCollected = (clone $baseSaldoQuery)->sum('amount');
        $successfulTransactions = (clone $baseSaldoQuery)->count();

        $payingStudentsCount = (clone $baseSaldoQuery)
            ->whereNotNull('saldos.tagihan_id')
            ->join('tagihan_kuliahs', 'saldos.tagihan_id', '=', 'tagihan_kuliahs.id')
            ->distinct('tagihan_kuliahs.mahasiswa_id')
            ->count('tagihan_kuliahs.mahasiswa_id');

        $totalOverdue = (clone $baseTagihanQuery)->where('status', '!=', 'Sukses')->sum('amount') ?? 0;
        $overdueBillsCount = (clone $baseTagihanQuery)->where('status', '!=', 'Sukses')->count();
        $overdueStudentsCount = (clone $baseTagihanQuery)->where('status', '!=', 'Sukses')->distinct('mahasiswa_id')->count('mahasiswa_id');
        $collectionRate = $totalBilled > 0 ? round(($totalCollected / $totalBilled) * 100, 1) : 0;

        // Breakdown Cicilan & Kelunasan
        $studentsWithUnpaid = (clone $baseTagihanQuery)
            ->where('status', '!=', 'Sukses')
            ->distinct('mahasiswa_id')
            ->pluck('mahasiswa_id');

        $fullyPaidStudentsCount = (clone $baseTagihanQuery)
            ->whereNotIn('mahasiswa_id', $studentsWithUnpaid)
            ->distinct('mahasiswa_id')
            ->count('mahasiswa_id');

        $installmentStudentsCount = (clone $baseSaldoQuery)
            ->whereNotNull('saldos.tagihan_id')
            ->join('tagihan_kuliahs', 'saldos.tagihan_id', '=', 'tagihan_kuliahs.id')
            ->whereIn('tagihan_kuliahs.mahasiswa_id', $studentsWithUnpaid)
            ->distinct('tagihan_kuliahs.mahasiswa_id')
            ->count('tagihan_kuliahs.mahasiswa_id');

        $unpaidStudentsCount = max(0, $totalStudentsCount - $payingStudentsCount);

        $kpi = [
            'total_billed' => $totalBilled,
            'total_bills_count' => $totalBillsCount,
            'total_collected' => $totalCollected,
            'successful_transactions' => $successfulTransactions,
            'total_overdue' => $totalOverdue,
            'overdue_bills_count' => $overdueBillsCount,
            'overdue_students_count' => $overdueStudentsCount,
            'collection_rate' => $collectionRate,
            'paying_students_count' => $payingStudentsCount,
            'fully_paid_students_count' => $fullyPaidStudentsCount,
            'installment_students_count' => $installmentStudentsCount,
            'unpaid_students_count' => $unpaidStudentsCount,
            'total_students_count' => $totalStudentsCount,
        ];

        // Program Studi Efficiency
        $prodis = ProgramStudi::when($prodiId, function($q) use ($prodiId) {
            $q->where('id', $prodiId);
        })->get();

        $prodiEfficiency = collect();
        foreach ($prodis as $prodi) {
            $totalStudents = Mahasantri::where('prodi_id', $prodi->id)->count();
            if ($totalStudents === 0) continue;

            $billedQuery = TagihanKuliah::whereHas('mahasiswa', function($q) use ($prodi) {
                $q->where('prodi_id', $prodi->id);
            });
            if ($takaId) {
                $billedQuery->where('taka_id', $takaId);
            }
            $totalBilledAmount = (clone $billedQuery)->sum('amount') ?? 0;

            $collectedQuery = Saldo::where('saldos.type', 'Pemasukan')
                ->where('saldos.status', 'Sukses')
                ->whereBetween('saldos.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->whereHas('tagihan.mahasiswa', function($q) use ($prodi) {
                    $q->where('prodi_id', $prodi->id);
                });
            if ($takaId) {
                $collectedQuery->whereHas('tagihan', function($q) use ($takaId) {
                    $q->where('taka_id', $takaId);
                });
            }
            $collectedAmount = (clone $collectedQuery)->sum('amount') ?? 0;

            $payingStudents = (clone $collectedQuery)
                ->join('tagihan_kuliahs', 'saldos.tagihan_id', '=', 'tagihan_kuliahs.id')
                ->distinct('tagihan_kuliahs.mahasiswa_id')
                ->count('tagihan_kuliahs.mahasiswa_id');

            $amountRate = $totalBilledAmount > 0 ?
                round(($collectedAmount / $totalBilledAmount) * 100, 1) : 0;

            $prodiEfficiency->push((object)[
                'prodi_name' => $prodi->name,
                'total_students' => $totalStudents,
                'paying_students' => $payingStudents,
                'total_billed_amount' => $totalBilledAmount,
                'collected_amount' => $collectedAmount,
                'amount_collection_rate' => $amountRate
            ]);
        }

        // Payment Methods Breakdown
        $methodsRaw = (clone $baseSaldoQuery)
            ->leftJoin('payment_transactions', 'saldos.transaction_code', '=', 'payment_transactions.transaction_code')
            ->leftJoin('payment_methods', 'payment_transactions.payment_method_id', '=', 'payment_methods.id')
            ->select(
                DB::raw("COALESCE(payment_methods.name, 'Tunai') as method_name"),
                DB::raw('COUNT(saldos.id) as count'),
                DB::raw('SUM(saldos.amount) as total')
            )
            ->groupBy(DB::raw("COALESCE(payment_methods.name, 'Tunai')"))
            ->get();

        $paymentMethods = collect();
        foreach ($methodsRaw as $row) {
            $name = $this->detectPaymentMethod($row->method_name);
            $paymentMethods->push((object)[
                'name' => $name,
                'transaction_count' => (int) $row->count,
                'total_amount' => (int) $row->total
            ]);
        }

        // Top overdue students (Akumulasi Total Tunggakan per Mahasantri)
        $topOverdueStudents = Mahasantri::query()
            ->join('tagihan_kuliahs', 'tagihan_kuliahs.mahasiswa_id', '=', 'mahasiswas.id')
            ->leftJoin('program_studis', 'mahasiswas.prodi_id', '=', 'program_studis.id')
            ->when($takaId, function($q) use ($takaId) {
                $q->where('tagihan_kuliahs.taka_id', $takaId);
            })
            ->when($prodiId, function($q) use ($prodiId) {
                $q->where('mahasiswas.prodi_id', $prodiId);
            })
            ->whereNotIn('tagihan_kuliahs.status', ['Lunas', 'Paid', 'Sukses'])
            ->select(
                'mahasiswas.id',
                'mahasiswas.numb_nim',
                'mahasiswas.name',
                'program_studis.name as prodi_name',
                DB::raw('COUNT(tagihan_kuliahs.id) as pending_bills_count'),
                DB::raw('SUM(tagihan_kuliahs.amount - COALESCE((SELECT SUM(amount) FROM saldos WHERE saldos.tagihan_id = tagihan_kuliahs.id AND saldos.status = "Sukses"), 0)) as remaining_amount')
            )
            ->groupBy('mahasiswas.id', 'mahasiswas.numb_nim', 'mahasiswas.name', 'program_studis.name')
            ->havingRaw('remaining_amount > 0')
            ->orderByDesc('remaining_amount')
            ->limit(15)
            ->get();

        $pdf = Pdf::loadView('master.keuangan.pdf-laporan-eksekutif', compact(
            'startDate', 'endDate', 'takaName', 'prodiName', 'webs', 'kpi',
            'prodiEfficiency', 'paymentMethods', 'topOverdueStudents'
        ))->setPaper('a4', 'portrait');

        return $pdf->download('Laporan_Eksekutif_Keuangan_' . date('Ymd_His') . '.pdf');
    }
    
    /**
     * 🚀 AUTO-DETECT PAYMENT METHOD FROM SOURCE FIELD
     * This method automatically detects payment method from Saldo source field
     */
    private function detectPaymentMethod($source)
    {
        // Convert to lowercase for easier matching
        $sourceLower = strtolower($source);
        
        // Midtrans payments (from auto-sync / gateway)
        if (strpos($sourceLower, 'midtrans') !== false || strpos($sourceLower, 'snap') !== false) {
            return 'Midtrans (Online)';
        }
        
        // Virtual Account
        if (strpos($sourceLower, 'virtual') !== false || strpos($sourceLower, 'va') !== false) {
            return 'Virtual Account';
        }

        // QRIS
        if (strpos($sourceLower, 'qris') !== false || strpos($sourceLower, 'qr') !== false) {
            return 'QRIS';
        }

        // Cash / Tunai payments (Manual Admin Keuangan)
        if (strpos($sourceLower, 'tunai') !== false ||
            strpos($sourceLower, 'cash') !== false ||
            strpos($sourceLower, 'kas') !== false) {
            return 'Tunai';
        }

        // Bank transfers (Manual Transfer Admin Keuangan)
        if (strpos($sourceLower, 'transfer') !== false || 
            strpos($sourceLower, 'bank') !== false ||
            strpos($sourceLower, 'bca') !== false ||
            strpos($sourceLower, 'mandiri') !== false ||
            strpos($sourceLower, 'bni') !== false ||
            strpos($sourceLower, 'bri') !== false) {
            return 'Transfer Bank';
        }
        
        // E-wallets
        if (strpos($sourceLower, 'gopay') !== false ||
            strpos($sourceLower, 'ovo') !== false ||
            strpos($sourceLower, 'dana') !== false ||
            strpos($sourceLower, 'shopeepay') !== false ||
            strpos($sourceLower, 'linkaja') !== false ||
            strpos($sourceLower, 'e-wallet') !== false ||
            strpos($sourceLower, 'ewallet') !== false) {
            return 'E-Wallet';
        }
        
        // Credit card
        if (strpos($sourceLower, 'credit') !== false ||
            strpos($sourceLower, 'kartu kredit') !== false ||
            strpos($sourceLower, 'visa') !== false ||
            strpos($sourceLower, 'mastercard') !== false) {
            return 'Kartu Kredit';
        }
        
        // Retail payments
        if (strpos($sourceLower, 'indomaret') !== false ||
            strpos($sourceLower, 'alfamart') !== false ||
            strpos($sourceLower, 'retail') !== false) {
            return 'Retail';
        }
        
        // Default
        return !empty($source) ? $source : 'Tunai';
    }
}
