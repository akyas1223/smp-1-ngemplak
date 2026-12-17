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
        Schema::create('school_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('school_name')->default('SMP Negeri 1 Ngemplak');
            $table->string('npsn', 20)->default('Belum diisi');
            $table->string('accreditation', 10)->default('A');
            $table->string('status', 30)->default('Negeri');
            $table->string('principal_name')->default('Drs. H. Bambang Sutrisno, M.Pd.');
            $table->string('principal_nip', 50)->nullable()->default('19680512 199303 1 008');
            $table->string('principal_photo')->nullable();
            $table->text('welcome_speech');
            $table->text('vision');
            $table->text('mission');
            $table->text('history')->nullable();
            $table->text('address');
            $table->string('phone', 30)->nullable();
            $table->string('whatsapp', 30)->nullable();
            $table->string('email', 100)->nullable();
            $table->text('maps_embed')->nullable();
            $table->string('facebook')->nullable();
            $table->string('instagram')->nullable();
            $table->string('youtube')->nullable();
            $table->json('facilities')->nullable();
            $table->unsignedInteger('student_count')->default(864);
            $table->unsignedInteger('teacher_count')->default(54);
            $table->unsignedInteger('class_count')->default(24);
            $table->unsignedInteger('accreditation_score')->default(96);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_profiles');
    }
};
