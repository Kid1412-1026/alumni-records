<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('alumnis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->string('matric_number')->unique();
            $table->string('personal_email')->unique();
            $table->string('phone');
            $table->string('degree');
            $table->year('intake_year');
            $table->string('current_employed_pose')->nullable();
            $table->string('current_company')->nullable();
            $table->string('company_location')->nullable();
            $table->text('job_description')->nullable();
            $table->string('salary', 10)->nullable();
            $table->string('social_media')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumnis');
    }
};
