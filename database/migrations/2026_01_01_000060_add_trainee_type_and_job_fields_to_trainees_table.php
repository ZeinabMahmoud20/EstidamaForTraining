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
            $table->string('trainee_type', 20)->default('citizen')->after('national_id');
            $table->string('employer_name', 200)->nullable()->after('job_title');
            $table->date('hire_date')->nullable()->after('employer_name');
        });

        // Keep existing job data visible by treating trainees who already have
        // job details as employees.
        DB::table('trainees')
            ->where(fn ($query) => $query
                ->whereNotNull('job_title')
                ->orWhereNotNull('job_grade_id')
                ->orWhereNotNull('years_experience'))
            ->update(['trainee_type' => 'employee']);
    }

    public function down(): void
    {
        Schema::table('trainees', function (Blueprint $table) {
            $table->dropColumn(['trainee_type', 'employer_name', 'hire_date']);
        });
    }
};
