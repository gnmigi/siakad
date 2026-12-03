<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pertemuan_kuliahs', function (Blueprint $table) {
            if (!Schema::hasColumn('pertemuan_kuliahs', 'asdos_id')) {
                $table->unsignedBigInteger('asdos_id')->nullable()->after('dosen_id');
                $table->foreign('asdos_id')->references('id')->on('dosens')->onDelete('set null');
            }
        });

        // Sinkronisasi data lama: jika ada pertemuan yang dosen_id-nya adalah asdos (type == 2),
        // set asdos_id = dosen_id tersebut, lalu kembalikan dosen_id ke dosen1_id dari mata_kuliahs
        try {
            $asdosMeetings = DB::table('pertemuan_kuliahs')
                ->join('dosens', 'pertemuan_kuliahs.dosen_id', '=', 'dosens.id')
                ->join('mata_kuliahs', 'pertemuan_kuliahs.mata_kuliah_id', '=', 'mata_kuliahs.id')
                ->where('dosens.type', 2)
                ->select('pertemuan_kuliahs.id as p_id', 'pertemuan_kuliahs.dosen_id as asdos_user_id', 'mata_kuliahs.dosen1_id as main_dosen_id')
                ->get();

            foreach ($asdosMeetings as $am) {
                DB::table('pertemuan_kuliahs')
                    ->where('id', $am->p_id)
                    ->update([
                        'asdos_id' => $am->asdos_user_id,
                        'dosen_id' => $am->main_dosen_id ?: $am->asdos_user_id
                    ]);
            }
        } catch (\Exception $e) {
            // Abaikan jika tabel atau data belum siap
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pertemuan_kuliahs', function (Blueprint $table) {
            if (Schema::hasColumn('pertemuan_kuliahs', 'asdos_id')) {
                $table->dropForeign(['asdos_id']);
                $table->dropColumn('asdos_id');
            }
        });
    }
};

