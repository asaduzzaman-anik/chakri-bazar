<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $duplicates = DB::table('job_applications')
            ->select('user_id', 'job_list_id')
            ->groupBy('user_id', 'job_list_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $duplicate) {
            $keepId = DB::table('job_applications')
                ->where('user_id', $duplicate->user_id)
                ->where('job_list_id', $duplicate->job_list_id)
                ->orderBy('id')
                ->value('id');

            DB::table('job_applications')
                ->where('user_id', $duplicate->user_id)
                ->where('job_list_id', $duplicate->job_list_id)
                ->where('id', '!=', $keepId)
                ->delete();
        }

        Schema::table('job_applications', function (Blueprint $table) {
            $table->unique(['job_list_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            $table->dropUnique(['job_list_id', 'user_id']);
        });
    }
};
