<?php

use App\Enums\Gender;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Bring existing trainees/trainers in line with the national-ID rule:
 * the 13th digit of a 14-digit national ID determines gender
 * (odd = male, even = female).
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['trainees', 'trainers'] as $table) {
            DB::table($table)
                ->select('id', 'national_id')
                ->whereNotNull('national_id')
                ->orderBy('id')
                ->chunkById(200, function ($rows) use ($table): void {
                    foreach ($rows as $row) {
                        $gender = Gender::fromNationalId((string) $row->national_id);

                        if ($gender === null) {
                            continue;
                        }

                        DB::table($table)
                            ->where('id', $row->id)
                            ->update(['gender' => $gender->value]);
                    }
                });
        }
    }

    public function down(): void
    {
        // Previous gender values cannot be restored safely.
    }
};
