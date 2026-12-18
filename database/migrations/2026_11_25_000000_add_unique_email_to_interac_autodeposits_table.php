<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $duplicateEmail = DB::table('interac_autodeposits')
            ->selectRaw('LOWER(email) as normalized_email')
            ->groupByRaw('LOWER(email)')
            ->havingRaw('COUNT(*) > 1')
            ->value('normalized_email');

        if ($duplicateEmail !== null) {
            throw new RuntimeException(
                'Cannot make interac_autodeposits.email unique: duplicate email records exist. '
                . 'Resolve duplicates manually, then rerun this migration.'
            );
        }

        Schema::table('interac_autodeposits', function (Blueprint $table) {
            $table->unique('email', 'interac_autodeposits_email_unique');
        });
    }

    public function down(): void
    {
        Schema::table('interac_autodeposits', function (Blueprint $table) {
            $table->dropUnique('interac_autodeposits_email_unique');
        });
    }
};
