<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('job_lists', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();

            $table->string('title');
            $table->string('slug')->unique();

            $table->text('description');
            $table->text('responsibilities')->nullable();
            $table->text('requirements')->nullable();

            $table->string('location');
            $table->string('job_type');
            $table->string('salary_range')->nullable();
            $table->string('experience')->nullable();

            $table->date('deadline')->nullable();

            $table->enum('status', [
                'pending',
                'active',
                'rejected',
                'closed',
            ])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_lists');
    }
};
