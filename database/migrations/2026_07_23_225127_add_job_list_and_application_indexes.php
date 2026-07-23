<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Indexes target hot paths:
     * - Public board / homepage: status + latest (created_at)
     * - Filters: job_type, experience (equality)
     * - Employer dashboard: company_id + status
     * - Applicant dashboard / reports: application status
     *
     * Leading-wildcard LIKE filters (keyword, location) are not indexed;
     * a B-tree index would not help those queries.
     */
    public function up(): void
    {
        Schema::table('job_lists', function (Blueprint $table) {
            $table->index(['status', 'created_at']);
            $table->index('job_type');
            $table->index('experience');
            $table->index(['company_id', 'status']);
        });

        Schema::table('job_applications', function (Blueprint $table) {
            $table->index('status');
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_lists', function (Blueprint $table) {
            $table->dropIndex(['status', 'created_at']);
            $table->dropIndex(['job_type']);
            $table->dropIndex(['experience']);
            $table->dropIndex(['company_id', 'status']);
        });

        Schema::table('job_applications', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['user_id', 'created_at']);
        });
    }
};
