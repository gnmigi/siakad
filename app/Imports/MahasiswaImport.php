<?php

namespace App\Imports;

use App\Models\Mahasantri;
use App\Models\Akademik\ProgramStudi;
use App\Models\Akademik\Kelas;
use App\Models\Akademik\TahunAkademik;
use App\Models\Akademik\JenisKelas;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MahasiswaImport implements ToCollection, WithHeadingRow
{
    protected $replaceExisting;
    protected $importStats = [
        'imported' => 0,
        'skipped' => 0,
        'updated' => 0,
        'failed' => 0,
        'errors' => [],
        'warnings' => [],
        'success_details' => []
    ];

    public function __construct($replaceExisting = false)
    {
        $this->replaceExisting = $replaceExisting;
    }

    public function getImportStats()
    {
        return $this->importStats;
    }

    public function collection(Collection $rows)
    {
        DB::beginTransaction();
        $importedCount = 0;

        try {
            foreach ($rows as $index => $row) {
                // Debug: Log row data with more detail
                Log::info('Processing row ' . ($index + 1), [
                    'raw_data' => $row->toArray(),
                    'program_studi_value' => $row['program studi'] ?? 'NOT_FOUND',
                    'all_keys' => array_keys($row->toArray())
                ]);

                $nama = trim((string)$this->getRowValue($row, ['nama', 'name', 'nama lengkap', 'nama santri', 'nama mahasiswa'], ''));
                $nim = trim((string)$this->getRowValue($row, ['nim', 'numb_nim', 'nis', 'nomor induk'], ''));
                $emailInput = trim((string)$this->getRowValue($row, ['email', 'surel', 'e-mail'], ''));

                // Skip completely empty rows
                if (empty($nama) && empty($emailInput) && empty($nim)) {
                    Log::warning('Skipping empty row ' . $index);
                    continue;
                }

                // Validate required fields (only nama and nim are strictly required)
                $missingFields = [];
                if (empty($nama)) $missingFields[] = 'nama';
                if (empty($nim)) $missingFields[] = 'nim';
                if (count($missingFields) > 0) {
                    $this->importStats['failed']++;
                    $this->importStats['errors'][] = "Baris " . ($index + 2) . ": Field wajib kosong (" . implode(', ', $missingFields) . ")";
                    Log::warning('Skipping row due to missing required fields: ' . implode(', ', $missingFields));
                    continue;
                }

                // Find existing mahasiswa with strict identity matching:
                // 1) NIM (primary identity)
                // 2) Email (fallback)
                // NOTE: Do NOT match by name because duplicate names are common and can cause wrong updates.
                $existing = null;
                if (!empty($nim)) {
                    $existing = Mahasantri::where('numb_nim', $nim)->first();
                }
                if (!$existing && !empty($emailInput)) {
                    $existing = Mahasantri::where('email', $emailInput)->first();
                }

                // Map Program Studi by name (case-insensitive and flexible matching)
                $prodi = null;
                $prodiName = trim((string)$this->getRowValue($row, [
                    'program studi', 'program_studi', 'programstudi', 'prodi', 
                    'jurusan', 'fakultas', 'study program', 'major'
                ], ''));
                
                if (!empty($prodiName)) {
                    // Try exact match first (case-insensitive)
                    $prodi = ProgramStudi::whereRaw('LOWER(name) = ?', [strtolower($prodiName)])->first();
                    
                    // If not found, try partial match
                    if (!$prodi) {
                        $prodi = ProgramStudi::whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($prodiName) . '%'])->first();
                    }
                    
                    // If still not found, try reverse partial match
                    if (!$prodi) {
                        $prodi = ProgramStudi::whereRaw('LOWER(?) LIKE CONCAT("%", LOWER(name), "%")', [$prodiName])->first();
                    }
                    
                    if (!$prodi) {
                        Log::warning('Program Studi not found: ' . $prodiName);
                        $this->importStats['warnings'][] = "Baris " . ($index + 2) . ": Program Studi tidak ditemukan (" . $prodiName . ")";
                        
                        // Log available program studi for debugging
                        $availableProdi = ProgramStudi::pluck('name')->toArray();
                        Log::info('Available Program Studi: ' . implode(', ', $availableProdi));
                    } else {
                        Log::info('Found Program Studi: ' . $prodi->name . ' for: ' . $prodiName);
                    }
                } else {
                    Log::warning('No Program Studi column found in row ' . ($index + 2));
                    $this->importStats['warnings'][] = "Baris " . ($index + 2) . ": Kolom Program Studi tidak ditemukan / kosong";
                }

                // Map Kelas by name with smart resolution & auto-create
                $kelas = null;
                $rawKelas = trim((string)$this->getRowValue($row, ['kelas', 'class', 'rombel'], ''));
                if (!empty($rawKelas)) {
                    Log::info('Processing kelas: ' . $rawKelas);
                    
                    // Strategy 1: Try exact match with full name (e.g. "BAS 1 - Reguler")
                    $kelas = $this->findKelasByFullName($rawKelas);
                    
                    // Strategy 2: If not found, try parsing class name and jenis kelas separately
                    if (!$kelas) {
                        $kelas = $this->findKelasByParsedName($rawKelas);
                    }

                    // Strategy 3: Try simple exact name match (with same prodi if known)
                    if (!$kelas) {
                        $kelasQuery = Kelas::whereRaw('LOWER(name) = ?', [strtolower($rawKelas)]);
                        if ($prodi) {
                            $kelasQuery->where('prodi_id', $prodi->id);
                        }
                        $kelas = $kelasQuery->first();
                    }
                    
                    // Strategy 4: If still not found, AUTO-CREATE the Kelas in database!
                    if (!$kelas) {
                        $kelas = $this->autoCreateKelas($rawKelas, $prodi);
                    }
                }

                // Handle password from Excel (default to NIM if password is empty)
                $rawPassword = $this->getRowValue($row, ['password', 'kata sandi']);
                $password = $this->handlePassword($rawPassword, $nim);

                // Handle phone number - generate temporary unique phone if empty
                $rawPhone = trim((string)$this->getRowValue($row, [
                    'no telepon', 'no_telepon', 'phone', 'telepon', 'no hp', 'hp', 
                    'no telepon orang tua', 'no telepon ayah'
                ], ''));
                $phone = $rawPhone;
                if (empty($phone)) {
                    $phone = '08' . time() . rand(100, 999);
                } else {
                    if (!$this->replaceExisting) {
                        $phoneQuery = Mahasantri::where('phone', $phone);
                        if ($existing) {
                            $phoneQuery->where('id', '!=', $existing->id);
                        }
                        if ($phoneQuery->exists()) {
                            $phone = $phone . '_' . time() . rand(100, 999);
                            Log::info('Phone already exists, generated unique phone: ' . $phone);
                        }
                    }
                }

                // Handle email - generate unique email if empty or duplicate
                $rawEmail = $emailInput;
                $email = $rawEmail;
                if (empty($email)) {
                    // Generate email based on NIM
                    $cleanNim = !empty($nim) ? preg_replace('/[^a-zA-Z0-9]/', '', $nim) : time();
                    $email = strtolower($cleanNim) . '@student.maalamin.ac.id';
                }

                if (!$this->replaceExisting) {
                    $emailQuery = Mahasantri::where('email', $email);
                    if ($existing) {
                        $emailQuery->where('id', '!=', $existing->id);
                    }
                    if ($emailQuery->exists()) {
                        $emailParts = explode('@', $email);
                        $email = $emailParts[0] . '_' . time() . rand(10, 99) . '@' . ($emailParts[1] ?? 'student.maalamin.ac.id');
                        Log::info('Email already exists, generated unique email: ' . $email);
                    }
                }

                // Personal / Bio fields
                $rawGender = $this->getRowValue($row, ['jenis kelamin', 'gender', 'jk', 'sex']);
                $gender = null;
                if (!empty($rawGender)) {
                    $g = strtolower(trim((string)$rawGender));
                    if (in_array($g, ['l', 'laki-laki', 'laki laki', 'laki', 'pria', 'male', 'm'])) {
                        $gender = 'Laki-laki';
                    } elseif (in_array($g, ['p', 'perempuan', 'wanita', 'female', 'f'])) {
                        $gender = 'Perempuan';
                    } else {
                        $gender = trim((string)$rawGender);
                    }
                }

                $rawStatus = $this->getRowValue($row, ['status', 'type mahasiswa', 'type mahasantri', 'type']);
                $type = $this->mapMahasiswaType($rawStatus) ?? 1;

                $data = [
                    'code' => 'MHS-' . uniqid(),
                    'password' => $password,
                    'name' => $nama,
                    'email' => $email,
                    'phone' => $phone,
                    'numb_nim' => $nim,
                    'prodi_id' => $prodi ? $prodi->id : null,
                    'kelas_id' => $kelas ? $kelas->id : null,
                    'semester' => $this->getRowValue($row, ['semester', 'smt']) ?? 1,
                    'takhasus' => $this->getRowValue($row, ['takhasus', 'takhassus']),
                    'type' => $type, // Default to Mahasantri Aktif (1)
                    'bio_gender' => $gender,
                    'bio_placebirth' => $this->getRowValue($row, ['tempat lahir', 'kota lahir', 'birth place']),
                    'bio_datebirth' => $this->formatDateValue($this->getRowValue($row, ['tanggal lahir', 'tgl lahir', 'birth date'])),
                    'bio_religion' => $this->getRowValue($row, ['agama', 'religion']),
                    'bio_nationality' => $this->getRowValue($row, ['kewarganegaraan', 'nationality']) ?? 'WNI',
                    'numb_ktp' => $this->getRowValue($row, ['no ktp nik', 'no ktp/nik', 'no ktp', 'nik', 'ktp']),
                    'numb_kk' => $this->getRowValue($row, ['no kk', 'no kartu keluarga', 'kartu keluarga']),
                    'numb_nisn' => $this->getRowValue($row, ['nisn', 'nomor nisn']),
                    'ktp_addres' => $this->getRowValue($row, ['alamat ktp', 'alamat', 'alamat rumah']),
                    'ktp_rt' => $this->getRowValue($row, ['rt']),
                    'ktp_rw' => $this->getRowValue($row, ['rw']),
                    'ktp_village' => $this->getRowValue($row, ['kelurahan desa', 'kelurahan/desa', 'kelurahan', 'desa']),
                    'ktp_subdistrict' => $this->getRowValue($row, ['kecamatan']),
                    'ktp_city' => $this->getRowValue($row, ['kota/kabupaten', 'kota kabupaten', 'kota', 'kabupaten']),
                    'ktp_province' => $this->getRowValue($row, ['provinsi', 'propinsi']),
                    'ktp_poscode' => $this->getRowValue($row, ['kode pos', 'kodepos']),
                    'father_name' => $this->getRowValue($row, ['nama ayah', 'ayah']),
                    'father_phone' => $this->getRowValue($row, ['no telepon ayah', 'telepon ayah', 'hp ayah', 'no telepon orang tua', 'telepon orang tua']),
                    'father_occupation' => $this->getRowValue($row, ['pekerjaan ayah']),
                    'mother_name' => $this->getRowValue($row, ['nama ibu', 'ibu']),
                    'mother_phone' => $this->getRowValue($row, ['no telepon ibu', 'telepon ibu', 'hp ibu']),
                    'mother_occupation' => $this->getRowValue($row, ['pekerjaan ibu']),
                    'edu1_type' => $this->mapEdu1Type($this->getRowValue($row, ['jenjang pendidikan terakhir', 'pendidikan terakhir'])) ?? 'SMA/SMK',
                    'edu1_place' => $this->getRowValue($row, ['nama sekolah universitas', 'nama sekolah/universitas', 'sekolah']),
                    'edu1_major' => $this->getRowValue($row, ['jurusan pendidikan terakhir', 'jurusan']),
                    'edu1_graduate_year' => $this->getRowValue($row, ['tahun lulus pendidikan terakhir', 'tahun lulus']),
                    'updated_by' => auth()->id() ?? null,
                    'created_by' => auth()->id() ?? null,
                ];

                try {
                    if ($existing) {
                        if ($this->replaceExisting) {
                            // When replacing, we need to handle potential conflicts with other records
                            // Check for phone conflicts with other records (not the current one)
                            $phoneConflict = Mahasantri::where('phone', $phone)
                                ->where('id', '!=', $existing->id)
                                ->first();
                            
                            if ($phoneConflict) {
                                // Generate unique phone to avoid conflict
                                $phone = $phone . '_' . time() . rand(100, 999);
                                $data['phone'] = $phone;
                                Log::info('Phone conflict detected during replace, generated unique phone: ' . $phone);
                            }
                            
                            // Check for email conflicts with other records (not the current one)
                            $emailConflict = Mahasantri::where('email', $email)
                                ->where('id', '!=', $existing->id)
                                ->first();
                            
                            if ($emailConflict) {
                                // Generate unique email to avoid conflict
                                $emailParts = explode('@', $email);
                                $email = $emailParts[0] . '_' . time() . rand(100, 999) . '@' . $emailParts[1];
                                $data['email'] = $email;
                                Log::info('Email conflict detected during replace, generated unique email: ' . $email);
                            }
                            
                            $existing->update($data);
                            $this->importStats['updated']++;
                            $this->importStats['success_details'][] = [
                                'row' => $index + 2,
                                'action' => 'updated',
                                'message' => 'Data mahasiswa berhasil diperbarui',
                                'type' => 'info',
                                'name' => $data['name'],
                                'nim' => $data['numb_nim'],
                                'email' => $data['email']
                            ];
                            Log::info('Updated existing mahasiswa: ' . $data['name']);
                        } else {
                            $this->importStats['skipped']++;
                            $this->importStats['success_details'][] = [
                                'row' => $index + 2,
                                'action' => 'skipped',
                                'message' => 'Data mahasiswa dilewati (duplikat)',
                                'type' => 'warning',
                                'name' => $data['name'],
                                'nim' => $data['numb_nim'],
                                'email' => $data['email']
                            ];
                            $this->importStats['warnings'][] = "Baris " . ($index + 2) . ": Data sudah ada, dilewati (" . $data['name'] . ")";
                            Log::info('Skipping existing mahasiswa: ' . $data['name']);
                        }
                    } else {
                        // For new records, check for conflicts and generate unique values if needed
                        $phoneConflict = Mahasantri::where('phone', $phone)->first();
                        if ($phoneConflict) {
                            $phone = $phone . '_' . time() . rand(100, 999);
                            $data['phone'] = $phone;
                            Log::info('Phone conflict detected for new record, generated unique phone: ' . $phone);
                        }
                        
                        $emailConflict = Mahasantri::where('email', $email)->first();
                        if ($emailConflict) {
                            $emailParts = explode('@', $email);
                            $email = $emailParts[0] . '_' . time() . rand(100, 999) . '@' . $emailParts[1];
                            $data['email'] = $email;
                            Log::info('Email conflict detected for new record, generated unique email: ' . $email);
                        }
                        
                        $mahasiswa = Mahasantri::create($data);
                        $this->importStats['imported']++;
                        $this->importStats['success_details'][] = [
                            'row' => $index + 2,
                            'action' => 'imported',
                            'message' => 'Data mahasiswa berhasil diimport',
                            'type' => 'success',
                            'name' => $data['name'],
                            'nim' => $data['numb_nim'],
                            'email' => $data['email']
                        ];
                        Log::info('Created new mahasiswa: ' . $data['name'] . ' with ID: ' . $mahasiswa->id);
                    }
                } catch (\Exception $rowException) {
                    $this->importStats['failed']++;
                    $errorMessage = $rowException->getMessage();
                    
                    // If it's still a constraint violation, try one more time with completely unique values
                    if (strpos($errorMessage, 'Integrity constraint violation') !== false) {
                        try {
                            // Generate completely unique phone and email
                            $data['phone'] = '08' . time() . rand(1000, 9999);
                            $data['email'] = 'import_' . time() . rand(1000, 9999) . '@generated.com';
                            
                            if ($existing && $this->replaceExisting) {
                                $existing->update($data);
                                $this->importStats['updated']++;
                                $this->importStats['failed']--; // Remove from failed count
                                Log::info('Retry successful - Updated existing mahasiswa with unique values: ' . $data['name']);
                            } else if (!$existing) {
                                $mahasiswa = Mahasantri::create($data);
                                $this->importStats['imported']++;
                                $this->importStats['failed']--; // Remove from failed count
                                Log::info('Retry successful - Created new mahasiswa with unique values: ' . $data['name']);
                            }
                        } catch (\Exception $retryException) {
                            $this->importStats['errors'][] = [
                                'row' => $index + 2,
                                'columns' => 'Phone/Email',
                                'errors' => 'Gagal mengatasi duplikasi data: ' . $retryException->getMessage(),
                                'type' => 'duplicate_data'
                            ];
                            Log::error('Retry failed for row ' . ($index + 2) . ': ' . $retryException->getMessage());
                        }
                    } else {
                        $this->importStats['errors'][] = [
                            'row' => $index + 2,
                            'columns' => 'Data tidak valid',
                            'errors' => $errorMessage,
                            'type' => 'validation'
                        ];
                        Log::error('Failed to process row ' . ($index + 2) . ': ' . $errorMessage);
                    }
                }
            }

            DB::commit();
            Log::info('Import completed successfully. Total imported: ' . $importedCount);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Import failed: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            throw $e;
        }
    }

    /**
     * Map education level from Excel to database ENUM values
     * 
     * @param string|null $educationLevel
     * @return string|null
     */
    private function mapEdu1Type($educationLevel)
    {
        if (empty($educationLevel)) {
            return null;
        }

        // Convert to lowercase and trim for case-insensitive matching
        $educationLevel = strtolower(trim($educationLevel));

        // Define mapping patterns
        $mappings = [
            'SMA/SMK' => [
                'sma', 'smk', 'sma/smk', 'sekolah menengah atas', 'sekolah menengah kejuruan',
                'ma', 'mak', 'madrasah aliyah', 'madrasah aliyah kejuruan',
                'high school', 'senior high school', 'vocational high school'
            ],
            'Diploma' => [
                'diploma', 'd1', 'd2', 'd3', 'd4', 'diploma 1', 'diploma 2', 'diploma 3', 'diploma 4',
                'ahli madya', 'sarjana terapan', 'associate degree', 'polytechnic'
            ],
            'Sarjana' => [
                'sarjana', 's1', 'strata 1', 'strata satu', 'bachelor', 'bachelor degree',
                'sarjana pendidikan', 'sarjana ekonomi', 'sarjana teknik', 'sarjana hukum',
                'sarjana komputer', 'sarjana sains', 'undergraduate'
            ],
            'Magister' => [
                'magister', 's2', 'strata 2', 'strata dua', 'master', 'master degree',
                'magister pendidikan', 'magister manajemen', 'magister teknik', 'magister hukum',
                'magister komputer', 'magister sains', 'graduate', 'postgraduate'
            ],
            'Doktor' => [
                'doktor', 's3', 'strata 3', 'strata tiga', 'phd', 'ph.d', 'doctor', 'doctorate',
                'doktor pendidikan', 'doktor teknik', 'doktor hukum', 'doktor sains'
            ]
        ];

        // Check each mapping
        foreach ($mappings as $enumValue => $patterns) {
            foreach ($patterns as $pattern) {
                if (strpos($educationLevel, $pattern) !== false) {
                    return $enumValue;
                }
            }
        }

        // If no match found, return null (will use default 'SMA/SMK')
        return null;
    }

    /**
     * Map mahasiswa type from Excel to database integer values
     * 
     * @param string|null $mahasiswaType
     * @return int|null
     */
    private function mapMahasiswaType($mahasiswaType)
    {
        if (empty($mahasiswaType)) {
            return null;
        }

        // Convert to lowercase and trim for case-insensitive matching
        $mahasiswaType = strtolower(trim((string)$mahasiswaType));

        // Define mapping patterns based on Mahasantri model
        $mappings = [
            0 => [ // Calon Mahasantri Baru
                'calon mahasiswa baru', 'camaba', 'calon mahasiswa', 'pendaftar', 'new student',
                'calon mahasantri', 'calon'
            ],
            1 => [ // Mahasantri Aktif
                'mahasiswa aktif', 'aktif', 'active', 'active student', 'mahasiswa',
                'mahasantri aktif', 'mahasantri'
            ],
            2 => [ // Mahasantri Non-Aktif
                'mahasiswa non-aktif', 'non-aktif', 'nonaktif', 'inactive', 'inactive student', 'cuti',
                'non-aktif / cuti'
            ],
            3 => [ // Mahasantri Alumni
                'mahasiswa alumni', 'alumni', 'graduate', 'graduated', 'lulus',
                'alumni / lulus'
            ]
        ];

        // If numeric value supplied (0, 1, 2, 3)
        if (is_numeric($mahasiswaType) && in_array((int)$mahasiswaType, [0, 1, 2, 3])) {
            return (int)$mahasiswaType;
        }

        // Check each mapping
        foreach ($mappings as $typeValue => $patterns) {
            foreach ($patterns as $pattern) {
                if (strpos($mahasiswaType, $pattern) !== false) {
                    return $typeValue;
                }
            }
        }

        // If no match found, return null (will use default 1 = Mahasantri Aktif)
        return null;
    }

    /**
     * Get value from row by checking multiple candidate column keys (case/underscore/space-insensitive)
     *
     * @param mixed $row
     * @param array $keys
     * @param mixed $default
     * @return mixed
     */
    private function getRowValue($row, array $keys, $default = null)
    {
        $rowArray = is_array($row) ? $row : (method_exists($row, 'toArray') ? $row->toArray() : (array)$row);

        // 1. Fast direct check with common variants
        foreach ($keys as $candidate) {
            $lower = strtolower(trim((string)$candidate));
            $variants = [
                $lower,
                str_replace([' ', '-', '/'], '_', $lower),
                str_replace([' ', '-', '_', '/'], '', $lower),
            ];

            foreach ($variants as $var) {
                if (array_key_exists($var, $rowArray) && $rowArray[$var] !== null && trim((string)$rowArray[$var]) !== '') {
                    return is_string($rowArray[$var]) ? trim($rowArray[$var]) : $rowArray[$var];
                }
            }
        }

        // 2. Normalized fallback check across all available keys in row
        foreach ($rowArray as $k => $v) {
            if ($v === null || (is_string($v) && trim($v) === '')) {
                continue;
            }
            $normKey = strtolower(preg_replace('/[^a-z0-9]/', '', (string)$k));
            foreach ($keys as $candidate) {
                $normCand = strtolower(preg_replace('/[^a-z0-9]/', '', (string)$candidate));
                if ($normKey === $normCand) {
                    return is_string($v) ? trim($v) : $v;
                }
            }
        }

        return $default;
    }

    /**
     * Format Excel date value into standard Y-m-d format
     *
     * @param mixed $value
     * @return string|null
     */
    private function formatDateValue($value)
    {
        if (empty($value)) {
            return null;
        }

        if (is_numeric($value) && (float)$value > 1000) {
            try {
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject((float)$value)->format('Y-m-d');
            } catch (\Throwable $t) {
                // Ignore and fall through to string parsing
            }
        }

        try {
            $timestamp = strtotime((string)$value);
            if ($timestamp !== false && $timestamp > 0) {
                return date('Y-m-d', $timestamp);
            }
        } catch (\Throwable $t) {
            // Ignore
        }

        return (string)$value;
    }

    /**
     * Handle password from Excel - detect if encrypted or plain text, or default to NIM
     * 
     * @param string|null $password
     * @param string|null $nim
     * @return string
     */
    private function handlePassword($password, $nim = null)
    {
        // If password is empty, default to NIM (or '12345678' if NIM is empty)
        if (empty($password)) {
            $defaultPassword = !empty($nim) ? trim($nim) : '12345678';
            return bcrypt($defaultPassword);
        }

        $password = trim($password);

        // Check if password is already encrypted (Laravel bcrypt starts with $2y$)
        if (preg_match('/^\$2[ayb]\$.{56}$/', $password)) {
            // Password is already encrypted, use as is
            Log::info('Using encrypted password from Excel');
            return $password;
        } else {
            // Password is plain text, encrypt it
            Log::info('Encrypting plain text password from Excel: ' . $password);
            return bcrypt($password);
        }
    }

    /**
     * Strategy 1: Find kelas by exact full name match (including jenis kelas)
     * This handles cases where Excel contains "bas 1 - reg A" format
     * 
     * @param string $kelasName
     * @return \App\Models\Akademik\Kelas|null
     */
    private function findKelasByFullName($kelasName)
    {
        // Try to find kelas where the combination of name + jenis kelas matches
        $kelas = Kelas::with('jenisKelas')->get()->first(function($k) use ($kelasName) {
            $jenisKelas = $k->jenisKelas ? $k->jenisKelas->name : 'Reguler';
            $fullName = $k->name . ' - ' . $jenisKelas;
            
            // Case-insensitive exact match
            return strtolower(trim($fullName)) === strtolower(trim($kelasName));
        });

        if ($kelas) {
            Log::info('Found kelas by full name match: ' . $kelas->name . ' - ' . ($kelas->jenisKelas ? $kelas->jenisKelas->name : 'Reguler'));
        }

        return $kelas;
    }

    /**
     * Strategy 2: Find kelas by parsing class name and jenis kelas separately
     * This handles cases where we need to extract parts from "bas 1 - reg A"
     * 
     * @param string $kelasName
     * @return \App\Models\Akademik\Kelas|null
     */
    private function findKelasByParsedName($kelasName)
    {
        // Parse the kelas name to extract base name and jenis kelas
        if (strpos($kelasName, ' - ') !== false) {
            $parts = explode(' - ', $kelasName, 2);
            $baseName = trim($parts[0]);
            $jenisKelasName = trim($parts[1]);
            
            Log::info("Parsing kelas: base='{$baseName}', jenis='{$jenisKelasName}'");
            
            // Find kelas by base name and jenis kelas
            $kelas = Kelas::with('jenisKelas')
                ->whereRaw('LOWER(name) = ?', [strtolower($baseName)])
                ->get()
                ->first(function($k) use ($jenisKelasName) {
                    if (!$k->jenisKelas) {
                        return strtolower('reguler') === strtolower($jenisKelasName);
                    }
                    return strtolower($k->jenisKelas->name) === strtolower($jenisKelasName);
                });

            if ($kelas) {
                Log::info('Found kelas by parsed name: ' . $kelas->name . ' - ' . ($kelas->jenisKelas ? $kelas->jenisKelas->name : 'Reguler'));
                return $kelas;
            }
            
            // Try partial matching on jenis kelas name
            $kelas = Kelas::with('jenisKelas')
                ->whereRaw('LOWER(name) = ?', [strtolower($baseName)])
                ->get()
                ->first(function($k) use ($jenisKelasName) {
                    if (!$k->jenisKelas) {
                        return strpos(strtolower('reguler'), strtolower($jenisKelasName)) !== false ||
                               strpos(strtolower($jenisKelasName), strtolower('reguler')) !== false;
                    }
                    return strpos(strtolower($k->jenisKelas->name), strtolower($jenisKelasName)) !== false ||
                           strpos(strtolower($jenisKelasName), strtolower($k->jenisKelas->name)) !== false;
                });

            if ($kelas) {
                Log::info('Found kelas by parsed name (partial jenis match): ' . $kelas->name . ' - ' . ($kelas->jenisKelas ? $kelas->jenisKelas->name : 'Reguler'));
            }

            return $kelas;
        }

        return null;
    }

    /**
     * Auto-create a new Kelas if not found in master data
     *
     * @param string $kelasName
     * @param \App\Models\Akademik\ProgramStudi|null $prodi
     * @return \App\Models\Akademik\Kelas|null
     */
    private function autoCreateKelas($kelasName, $prodi)
    {
        try {
            $baseName = trim($kelasName);
            $jenisKelasName = 'Reguler';

            if (strpos($kelasName, ' - ') !== false) {
                $parts = explode(' - ', $kelasName, 2);
                $baseName = trim($parts[0]);
                $jenisKelasName = trim($parts[1]);
            }

            // Find or fallback Jenis Kelas
            $jenisKelas = JenisKelas::whereRaw('LOWER(name) = ?', [strtolower($jenisKelasName)])->first();
            if (!$jenisKelas) {
                $jenisKelas = JenisKelas::where('name', 'LIKE', '%' . $jenisKelasName . '%')->first();
            }
            if (!$jenisKelas) {
                $jenisKelas = JenisKelas::where('name', 'LIKE', '%Reguler%')->first() ?? JenisKelas::first();
            }

            // Find Active Tahun Akademik
            $activeTaka = TahunAkademik::getActive() ?? TahunAkademik::latest()->first();
            $takaId = $activeTaka ? $activeTaka->id : 1;

            // Determine Prodi
            $prodiId = $prodi ? $prodi->id : (ProgramStudi::first()?->id ?? 1);

            // Double check if a class with same name and prodi already exists
            $existing = Kelas::whereRaw('LOWER(name) = ?', [strtolower($baseName)])
                ->where('prodi_id', $prodiId)
                ->first();
            if ($existing) {
                return $existing;
            }

            // Generate clean code
            $codeSlug = strtoupper(Str::slug($baseName, '-'));
            $code = 'KLS-' . date('Y') . '-' . ($codeSlug ?: 'NEW') . '-' . rand(100, 999);
            
            // Ensure unique code
            while (Kelas::where('code', $code)->exists()) {
                $code = 'KLS-' . date('Y') . '-' . ($codeSlug ?: 'NEW') . '-' . rand(1000, 9999);
            }

            $newKelas = Kelas::create([
                'taka_id' => $takaId,
                'prodi_id' => $prodiId,
                'jenis_kelas_id' => $jenisKelas ? $jenisKelas->id : 1,
                'capacity' => 40,
                'name' => $baseName,
                'code' => $code,
            ]);

            Log::info("Auto-created new Kelas during import: ID {$newKelas->id}, Name: {$newKelas->name}, Code: {$newKelas->code}");
            $this->importStats['warnings'][] = "Kelas baru dibuat otomatis: {$baseName} (Tahun: " . ($activeTaka->name ?? 'Aktif') . ")";

            return $newKelas;
        } catch (\Exception $e) {
            Log::error('Failed to auto-create kelas during import: ' . $e->getMessage());
            $this->importStats['warnings'][] = "Gagal membuat kelas otomatis '{$kelasName}': " . $e->getMessage();
            return null;
        }
    }
}
