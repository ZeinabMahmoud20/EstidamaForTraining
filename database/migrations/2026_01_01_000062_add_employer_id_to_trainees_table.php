<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trainees', function (Blueprint $table) {
            $table->foreignId('employer_id')
                ->nullable()
                ->after('employer_name')
                ->constrained('employers')
                ->nullOnDelete();
        });

        // Preserve any employer names entered before the dropdown existed.
        $names = DB::table('trainees')
            ->whereNotNull('employer_name')
            ->where('employer_name', '<>', '')
            ->distinct()
            ->pluck('employer_name');

        foreach ($names as $name) {
            $employerId = DB::table('employers')->where('name', $name)->value('id');

            if (! $employerId) {
                $employerId = DB::table('employers')->insertGetId([
                    'name' => $name,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('trainees')
                ->where('employer_name', $name)
                ->update(['employer_id' => $employerId]);
        }

        Schema::table('trainees', function (Blueprint $table) {
            $table->dropColumn('employer_name');
        });
    }

    public function down(): void
    {
        Schema::table('trainees', function (Blueprint $table) {
            $table->string('employer_name', 200)->nullable()->after('job_title');
            $table->dropConstrainedForeignId('employer_id');
        });
    }
};
