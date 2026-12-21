<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vacancy_id')->constrained()->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('email', 160);
            $table->string('phone', 30);
            $table->string('city', 120)->nullable();
            $table->string('linkedin_url')->nullable();
            $table->text('message')->nullable();
            $table->string('resume_path');
            $table->string('resume_name');
            $table->string('status', 20)->default('nova')->index();
            $table->text('notes')->nullable();
            $table->timestamp('viewed_at')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['vacancy_id', 'email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
