<?php

namespace App\Services;

use App\Models\Keuangan\BillingTemplate;
use App\Models\Keuangan\TagihanKuliahGroup;
use App\Models\Keuangan\TagihanKuliah;
use App\Models\Akademik\TahunAkademik;
use App\Models\Mahasantri;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SmartBillingService
{
    /**
     * Generate semester billing for all active templates
     */
    public function generateSemesterBilling($tahunAkademikId, $semester = null)
    {
        try {
            Log::info('Starting smart semester billing generation', [
                'tahun_akademik_id' => $tahunAkademikId,
                'semester' => $semester
            ]);

            DB::beginTransaction();

            // Get all active semester templates
            $templates = BillingTemplate::active()
                ->where('type', BillingTemplate::TYPE_SEMESTER)
                ->where('auto_generate', true)
                ->get();

            $results = [];

            foreach ($templates as $template) {
                $result = $this->generateFromTemplate($template, $tahunAkademikId, [
                    'semester' => $semester
                ]);
                $results[] = $result;
            }

            DB::commit();

            Log::info('Smart semester billing generation completed', [
                'templates_processed' => count($templates),
                'results' => $results
            ]);

            return $results;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in smart semester billing generation: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Generate tagihan from a specific template
     */
    public function generateFromTemplate(BillingTemplate $template, $tahunAkademikId, $additionalData = [])
    {
        try {
            Log::info("Generating tagihan from template: {$template->name}");

            // Get tahun akademik for dynamic naming
            $tahunAkademik = TahunAkademik::find($tahunAkademikId);

            // Create TagihanKuliahGroup from template
            $group = $this->createGroupFromTemplate($template, $tahunAkademikId, $additionalData);

            // Get eligible students
            $students = $template->getEligibleStudents();

            $createdCount = 0;
            $skippedCount = 0;
            $errors = [];

            foreach ($students as $student) {
                try {
                    // Check if tagihan already exists for this student and template
                    $existingTagihan = TagihanKuliah::where('mahasiswa_id', $student->id)
                        ->where('group_id', $group->id)
                        ->first();

                    if ($existingTagihan) {
                        $skippedCount++;
                        continue;
                    }

                    // Calculate amount for this specific student
                    $baseAmount = $template->calculateAmount($student, $additionalData);
                    $originalAmount = $baseAmount;
                    $finalAmount = $baseAmount;
                    $discountAmount = 0;
                    $beasiswaPersen = 0;
                    $beasiswaId = null;
                    $beasiswaKeterangan = null;
                    $beasiswaLabelPublik = 'Beasiswa';
                    $status = TagihanKuliah::PAYMENT_PENDING;

                    // Cek apakah mahasiswa memiliki beasiswa aktif untuk semester & jenis tagihan ini
                    $activeBeasiswa = $student->getActiveBeasiswa($student->semester, $template->type);
                    if ($activeBeasiswa) {
                        $calc = $activeBeasiswa->calculateDiscount($baseAmount);
                        $finalAmount = $calc['final_amount'];
                        $discountAmount = $calc['discount_amount'];
                        $beasiswaPersen = $calc['discount_percentage'];
                        $beasiswaId = $activeBeasiswa->id;
                        $beasiswaKeterangan = $activeBeasiswa->nama_beasiswa_internal;
                        $beasiswaLabelPublik = $activeBeasiswa->label_publik ?: 'Beasiswa';

                        if ($calc['is_full_scholarship']) {
                            $status = TagihanKuliah::PAYMENT_SUKSES;
                        }
                    }

                    // Calculate due date (can be NULL for no due date templates)
                    $dueDate = $template->calculateDueDate();
                    
                    // Use dynamic naming for individual tagihan description if enabled
                    if ($template->use_dynamic_naming) {
                        // Generate dynamic name with student's semester
                        $tagihanDescription = $template->generateDynamicName($tahunAkademik, $student->semester);
                    } else {
                        // Fallback to template description or name if dynamic naming is disabled
                        $tagihanDescription = $template->description ?: $template->name;
                    }

                    // Create individual tagihan
                    $tagihan = TagihanKuliah::create([
                        'code' => $this->generateTagihanCode($student),
                        'taka_id' => $tahunAkademikId,
                        'mahasiswa_id' => $student->id,
                        'group_id' => $group->id,
                        'amount' => $finalAmount,
                        'original_amount' => $originalAmount,
                        'potongan_beasiswa' => $discountAmount,
                        'beasiswa_persen' => $beasiswaPersen,
                        'beasiswa_id' => $beasiswaId,
                        'beasiswa_keterangan' => $beasiswaKeterangan,
                        'beasiswa_label_publik' => $beasiswaLabelPublik,
                        'due_date' => $dueDate,
                        'grace_period_days' => $template->grace_period_days,
                        'status' => $status,
                        'paid_amount' => 0,
                        'remaining_amount' => ($status === TagihanKuliah::PAYMENT_SUKSES) ? 0 : $finalAmount,
                        'paid_at' => ($status === TagihanKuliah::PAYMENT_SUKSES) ? now() : null,
                        'overdue_status' => TagihanKuliah::STATUS_ON_TIME,
                        'payment_priority' => TagihanKuliah::PRIORITY_NORMAL,
                        'desc' => $tagihanDescription,
                        'created_by' => auth()->id(),
                    ]);

                    $createdCount++;

                } catch (\Exception $e) {
                    $errors[] = [
                        'student_id' => $student->id,
                        'student_name' => $student->name,
                        'error' => $e->getMessage()
                    ];
                    Log::error("Error creating tagihan for student {$student->id}: " . $e->getMessage());
                }
            }

            // Update group status and amount if tagihan were created
            if ($createdCount > 0 || $group->tagihanKuliahs()->count() > 0) {
                // Recalculate amounts properly using the new methods
                $group->recalculateAmounts();
                $group->update([
                    'status' => 'Published',
                    'updated_by' => auth()->id()
                ]);
            }

            $result = [
                'template_id' => $template->id,
                'template_name' => $template->name,
                'group_id' => $group->id,
                'group_code' => $group->code,
                'eligible_students' => $students->count(),
                'created_count' => $createdCount,
                'skipped_count' => $skippedCount,
                'errors_count' => count($errors),
                'errors' => $errors
            ];

            Log::info("Template generation completed", $result);

            return $result;

        } catch (\Exception $e) {
            Log::error("Error generating from template {$template->id}: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Create TagihanKuliahGroup from template
     */
    protected function createGroupFromTemplate(BillingTemplate $template, $tahunAkademikId, $additionalData = [])
    {
        // Get tahun akademik for dynamic naming
        $tahunAkademik = TahunAkademik::find($tahunAkademikId);
        
        // Use dynamic naming if enabled, otherwise use traditional suffix
        if ($template->use_dynamic_naming && $tahunAkademik) {
            $groupName = $template->generateDynamicName($tahunAkademik);
        } else {
            $suffix = isset($additionalData['semester']) ? 
                " - Semester {$additionalData['semester']}" : 
                " - " . now()->format('Y-m-d H:i:s');
            $groupName = $template->name . $suffix;
        }

        // Generate unique slug
        $baseSlug = Str::slug($groupName);
        $slug = $baseSlug;
        $counter = 1;
        
        // Check if slug exists and make it unique
        while (TagihanKuliahGroup::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return TagihanKuliahGroup::create([
            'name' => $groupName,
            'code' => 'TKG-' . strtoupper(Str::random(8)),
            'slug' => $slug,
            'template_id' => $template->id,
            'taka_id' => $tahunAkademikId,
            'amount' => 0, // Will be calculated per student
            'amount_per_student' => 0, // Will be calculated from template
            'total_amount' => 0, // Will be calculated after creating tagihan
            'expected_student_count' => 0, // Will be set after counting eligible students
            'amount_type' => 'per_student', // Templates always use per-student calculation
            'due_date' => $template->calculateDueDate(),
            'desc' => $template->description,
            'prodi_id' => null, // Template handles multiple programs
            'kelas_id' => null, // Template handles multiple classes
            'semester' => $additionalData['semester'] ?? null,
            'status' => 'Draft',
            'created_by' => auth()->id(),
        ]);
    }

    /**
     * Generate unique tagihan code
     */
    protected function generateTagihanCode($student)
    {
        return 'TGH-' . str_pad($student->id, 4, '0', STR_PAD_LEFT) . '-' . strtoupper(Str::random(4));
    }

    /**
     * Generate billing for specific template and criteria
     */
    public function generateSpecificBilling($templateId, $criteria = [])
    {
        try {
            $template = BillingTemplate::findOrFail($templateId);

            if ($template->status !== BillingTemplate::STATUS_ACTIVE) {
                throw new \Exception('Template must be active to generate billing');
            }

            // Get tahun akademik
            $tahunAkademik = TahunAkademik::where('status', 'Aktif')->first();
            if (!$tahunAkademik) {
                throw new \Exception('No active academic year found');
            }

            return $this->generateFromTemplate($template, $tahunAkademik->id, $criteria);

        } catch (\Exception $e) {
            Log::error("Error in specific billing generation: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get billing generation statistics
     */
    public function getBillingStatistics($templateId = null)
    {
        $query = TagihanKuliahGroup::query();

        if ($templateId) {
            $query->where('template_id', $templateId);
        }

        $groups = $query->with(['tagihanKuliahs'])->get();

        $stats = [
            'total_groups' => $groups->count(),
            'published_groups' => $groups->where('status', 'Published')->count(),
            'draft_groups' => $groups->where('status', 'Draft')->count(),
            'total_tagihan' => $groups->sum(function ($group) {
                return $group->tagihanKuliahs->count();
            }),
            'total_amount' => $groups->sum(function ($group) {
                return $group->tagihanKuliahs->sum('amount');
            }),
            'pending_amount' => $groups->sum(function ($group) {
                return $group->tagihanKuliahs->where('status', TagihanKuliah::PAYMENT_PENDING)->sum('amount');
            }),
            'paid_amount' => $groups->sum(function ($group) {
                return $group->tagihanKuliahs->where('status', TagihanKuliah::PAYMENT_SUKSES)->sum('amount');
            }),
        ];

        return $stats;
    }

    /**
     * Preview billing generation without actually creating records
     */
    public function previewBillingGeneration($templateId, $criteria = [])
    {
        try {
            $template = BillingTemplate::findOrFail($templateId);

            // Get eligible students
            $students = $template->getEligibleStudents();

            $preview = [
                'template' => [
                    'id' => $template->id,
                    'name' => $template->name,
                    'type' => $template->type,
                    'status' => $template->status
                ],
                'eligible_students_count' => $students->count(),
                'estimated_due_date' => $template->calculateDueDate(),
                'grace_period_days' => $template->grace_period_days,
                'sample_calculations' => []
            ];

            // Show sample calculations for first 5 students
            foreach ($students->take(5) as $student) {
                $amount = $template->calculateAmount($student, $criteria);
                $preview['sample_calculations'][] = [
                    'student_id' => $student->id,
                    'student_name' => $student->name,
                    'student_nim' => $student->nim,
                    'semester' => $student->semester,
                    'program' => $student->prodi->name ?? 'N/A',
                    'calculated_amount' => $amount
                ];
            }

            $preview['total_estimated_amount'] = $students->sum(function ($student) use ($template, $criteria) {
                return $template->calculateAmount($student, $criteria);
            });

            return $preview;

        } catch (\Exception $e) {
            Log::error("Error in billing preview: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Schedule automatic billing generation
     */
    public function scheduleAutomaticGeneration()
    {
        try {
            // Get templates that should auto-generate
            $templates = BillingTemplate::active()
                ->where('auto_generate', true)
                ->where('generation_trigger', BillingTemplate::TRIGGER_SCHEDULED)
                ->get();

            $results = [];

            foreach ($templates as $template) {
                // Check if it's time to generate based on schedule
                if ($this->shouldGenerateNow($template)) {
                    $tahunAkademik = TahunAkademik::where('status', 'Aktif')->first();
                    if ($tahunAkademik) {
                        $result = $this->generateFromTemplate($template, $tahunAkademik->id);
                        $results[] = $result;
                    }
                }
            }

            return $results;

        } catch (\Exception $e) {
            Log::error("Error in scheduled billing generation: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Check if template should generate now based on schedule
     */
    protected function shouldGenerateNow(BillingTemplate $template)
    {
        // Simple implementation - you can enhance this with cron expression parsing
        $schedule = $template->generation_schedule;
        
        if (!$schedule) {
            return false;
        }

        // For now, just check if it's the first day of the month
        if ($schedule === 'monthly' && now()->day === 1) {
            return true;
        }

        // Add more schedule logic as needed
        return false;
    }

    /**
     * Bulk update template settings
     */
    public function bulkUpdateTemplates($templateIds, $updates)
    {
        try {
            DB::beginTransaction();

            $updated = BillingTemplate::whereIn('id', $templateIds)
                ->update(array_merge($updates, [
                    'updated_by' => auth()->id(),
                    'updated_at' => now()
                ]));

            DB::commit();

            Log::info("Bulk updated {$updated} templates", [
                'template_ids' => $templateIds,
                'updates' => $updates
            ]);

            return $updated;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error in bulk template update: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Preview sinkronisasi mahasiswa yang belum bertagihan
     */
    public function previewSyncUnbilledStudents($templateId, $criteria = [])
    {
        $template = BillingTemplate::findOrFail($templateId);
        $tahunAkademik = TahunAkademik::where('status', 'Aktif')->first();
        if (!$tahunAkademik) {
            throw new \Exception('Tahun akademik aktif tidak ditemukan.');
        }

        // Cari group tagihan yang sudah ada untuk template dan tahun akademik ini
        $existingGroup = TagihanKuliahGroup::where('template_id', $template->id)
            ->where('taka_id', $tahunAkademik->id)
            ->latest()
            ->first();

        // Ambil mahasiswa yang eligible
        $eligibleStudents = $template->getEligibleStudents();

        // Ambil ID mahasiswa yang SUDAH punya tagihan untuk template ini di tahun akademik ini
        $billedStudentIds = TagihanKuliah::where('taka_id', $tahunAkademik->id)
            ->where(function($query) use ($existingGroup, $template) {
                if ($existingGroup) {
                    $query->where('group_id', $existingGroup->id);
                } else {
                    $query->whereIn('group_id', TagihanKuliahGroup::where('template_id', $template->id)->pluck('id'));
                }
            })
            ->pluck('mahasiswa_id')
            ->toArray();

        $unbilledStudents = $eligibleStudents->whereNotIn('id', $billedStudentIds);

        $regularStudents = [];
        $beasiswaPartialStudents = [];
        $beasiswaFullStudents = [];

        foreach ($unbilledStudents as $student) {
            $baseAmount = $template->calculateAmount($student, $criteria);
            $activeBeasiswa = $student->getActiveBeasiswa($student->semester, $template->type);

            if ($activeBeasiswa) {
                $calc = $activeBeasiswa->calculateDiscount($baseAmount);
                $info = [
                    'id' => $student->id,
                    'name' => $student->name,
                    'nim' => $student->numb_nim ?: $student->nim,
                    'prodi' => $student->prodi->name ?? '-',
                    'semester' => $student->semester,
                    'original_amount' => $baseAmount,
                    'discount_amount' => $calc['discount_amount'],
                    'final_amount' => $calc['final_amount'],
                    'discount_percentage' => $calc['discount_percentage'],
                    'beasiswa_internal' => $activeBeasiswa->nama_beasiswa_internal,
                    'preset' => $activeBeasiswa->preset_label,
                ];

                if ($calc['is_full_scholarship']) {
                    $beasiswaFullStudents[] = $info;
                } else {
                    $beasiswaPartialStudents[] = $info;
                }
            } else {
                $regularStudents[] = [
                    'id' => $student->id,
                    'name' => $student->name,
                    'nim' => $student->numb_nim ?: $student->nim,
                    'prodi' => $student->prodi->name ?? '-',
                    'semester' => $student->semester,
                    'original_amount' => $baseAmount,
                    'final_amount' => $baseAmount,
                ];
            }
        }

        return [
            'template' => [
                'id' => $template->id,
                'name' => $template->name,
                'type' => $template->type,
            ],
            'tahun_akademik' => $tahunAkademik->name,
            'existing_group_id' => $existingGroup ? $existingGroup->id : null,
            'total_unbilled' => count($unbilledStudents),
            'regular_count' => count($regularStudents),
            'beasiswa_partial_count' => count($beasiswaPartialStudents),
            'beasiswa_full_count' => count($beasiswaFullStudents),
            'regular_students' => $regularStudents,
            'beasiswa_partial_students' => $beasiswaPartialStudents,
            'beasiswa_full_students' => $beasiswaFullStudents,
        ];
    }

    /**
     * Eksekusi sinkronisasi tagihan mahasiswa baru yang belum bertagihan (Safe & Idempotent)
     */
    public function syncUnbilledStudents($templateId, $criteria = [])
    {
        DB::beginTransaction();
        try {
            $template = BillingTemplate::findOrFail($templateId);
            $tahunAkademik = TahunAkademik::where('status', 'Aktif')->first();
            if (!$tahunAkademik) {
                throw new \Exception('Tahun akademik aktif tidak ditemukan.');
            }

            // Cari group yang sudah ada atau buat baru jika belum ada
            $group = TagihanKuliahGroup::where('template_id', $template->id)
                ->where('taka_id', $tahunAkademik->id)
                ->latest()
                ->first();

            if (!$group) {
                $group = $this->createGroupFromTemplate($template, $tahunAkademik->id, $criteria);
            }

            $eligibleStudents = $template->getEligibleStudents();

            $createdCount = 0;
            $createdDetails = [];

            foreach ($eligibleStudents as $student) {
                // Cek ketat apakah sudah punya tagihan di group ini atau untuk template ini
                $existing = TagihanKuliah::where('mahasiswa_id', $student->id)
                    ->where('group_id', $group->id)
                    ->first();

                if ($existing) {
                    continue;
                }

                $baseAmount = $template->calculateAmount($student, $criteria);
                $originalAmount = $baseAmount;
                $finalAmount = $baseAmount;
                $discountAmount = 0;
                $beasiswaPersen = 0;
                $beasiswaId = null;
                $beasiswaKeterangan = null;
                $beasiswaLabelPublik = 'Beasiswa';
                $status = TagihanKuliah::PAYMENT_PENDING;

                $activeBeasiswa = $student->getActiveBeasiswa($student->semester, $template->type);
                if ($activeBeasiswa) {
                    $calc = $activeBeasiswa->calculateDiscount($baseAmount);
                    $finalAmount = $calc['final_amount'];
                    $discountAmount = $calc['discount_amount'];
                    $beasiswaPersen = $calc['discount_percentage'];
                    $beasiswaId = $activeBeasiswa->id;
                    $beasiswaKeterangan = $activeBeasiswa->nama_beasiswa_internal;
                    $beasiswaLabelPublik = $activeBeasiswa->label_publik ?: 'Beasiswa';

                    if ($calc['is_full_scholarship']) {
                        $status = TagihanKuliah::PAYMENT_SUKSES;
                    }
                }

                $dueDate = $template->calculateDueDate();
                $tagihanDescription = $template->use_dynamic_naming 
                    ? $template->generateDynamicName($tahunAkademik, $student->semester)
                    : ($template->description ?: $template->name);

                $tagihan = TagihanKuliah::create([
                    'code' => $this->generateTagihanCode($student),
                    'taka_id' => $tahunAkademik->id,
                    'mahasiswa_id' => $student->id,
                    'group_id' => $group->id,
                    'amount' => $finalAmount,
                    'original_amount' => $originalAmount,
                    'potongan_beasiswa' => $discountAmount,
                    'beasiswa_persen' => $beasiswaPersen,
                    'beasiswa_id' => $beasiswaId,
                    'beasiswa_keterangan' => $beasiswaKeterangan,
                    'beasiswa_label_publik' => $beasiswaLabelPublik,
                    'due_date' => $dueDate,
                    'grace_period_days' => $template->grace_period_days,
                    'status' => $status,
                    'paid_amount' => 0,
                    'remaining_amount' => ($status === TagihanKuliah::PAYMENT_SUKSES) ? 0 : $finalAmount,
                    'paid_at' => ($status === TagihanKuliah::PAYMENT_SUKSES) ? now() : null,
                    'overdue_status' => TagihanKuliah::STATUS_ON_TIME,
                    'payment_priority' => TagihanKuliah::PRIORITY_NORMAL,
                    'desc' => $tagihanDescription,
                    'created_by' => auth()->id(),
                ]);

                $createdCount++;
                $createdDetails[] = [
                    'student_name' => $student->name,
                    'amount' => $finalAmount,
                    'is_beasiswa' => ($discountAmount > 0)
                ];
            }

            if ($createdCount > 0 || $group->tagihanKuliahs()->count() > 0) {
                $group->recalculateAmounts();
                $group->update([
                    'status' => 'Published',
                    'updated_by' => auth()->id()
                ]);
            }

            DB::commit();

            return [
                'success' => true,
                'created_count' => $createdCount,
                'group_id' => $group->id,
                'group_name' => $group->name,
                'details' => $createdDetails
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error syncing unbilled students: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Terapkan beasiswa ke tagihan aktif yang belum dibayar
     */
    public function applyBeasiswaToUnpaidBills(\App\Models\Beasiswa\MahasiswaBeasiswa $beasiswa)
    {
        DB::beginTransaction();
        try {
            $mahasiswa = $beasiswa->mahasiswa;
            if (!$mahasiswa) {
                return 0;
            }

            $unpaidBills = TagihanKuliah::where('mahasiswa_id', $mahasiswa->id)
                ->where('status', TagihanKuliah::PAYMENT_PENDING)
                ->get();

            $updatedCount = 0;

            foreach ($unpaidBills as $bill) {
                $baseAmount = $bill->original_amount > 0 ? (float) $bill->original_amount : (float) $bill->amount;

                $billSemester = $bill->semester ?: ($bill->group->semester ?? null) ?: ($mahasiswa->semester ?? 1);
                if (!$beasiswa->isApplicableForSemester($billSemester)) {
                    continue;
                }

                $calc = $beasiswa->calculateDiscount($baseAmount);

                $updateData = [
                    'original_amount' => $baseAmount,
                    'potongan_beasiswa' => $calc['discount_amount'],
                    'beasiswa_persen' => $calc['discount_percentage'],
                    'beasiswa_id' => $beasiswa->id,
                    'beasiswa_keterangan' => $beasiswa->nama_beasiswa_internal,
                    'beasiswa_label_publik' => $beasiswa->label_publik ?: 'Beasiswa',
                    'amount' => $calc['final_amount'],
                    'remaining_amount' => $calc['final_amount'],
                ];

                if ($calc['is_full_scholarship']) {
                    $updateData['status'] = TagihanKuliah::PAYMENT_SUKSES;
                    $updateData['paid_at'] = now();
                    $updateData['remaining_amount'] = 0;
                    $updateData['overdue_status'] = TagihanKuliah::STATUS_ON_TIME;
                }

                $bill->update($updateData);
                $updatedCount++;
            }

            // Unblock mahasiswa from terminal status if no pending bills remain
            $hasUnpaidRemaining = TagihanKuliah::where('mahasiswa_id', $mahasiswa->id)
                ->where('status', TagihanKuliah::PAYMENT_PENDING)
                ->where('amount', '>', 0)
                ->exists();

            if (!$hasUnpaidRemaining && $mahasiswa->is_terminated) {
                $mahasiswa->is_terminated = false;
                $mahasiswa->termination_reason = null;
                $mahasiswa->terminated_at = null;
                $mahasiswa->terminated_by = null;
                $mahasiswa->save();
            }

            DB::commit();
            return $updatedCount;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error applying beasiswa to unpaid bills: ' . $e->getMessage());
            throw $e;
        }
    }
}
