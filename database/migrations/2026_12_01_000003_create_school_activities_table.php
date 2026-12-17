<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_activities', function (Blueprint $table) {
            $table->id();
            $table->string('type', 30);
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->date('activity_date')->nullable();
            $table->timestamps();
            $table->index(['type', 'activity_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_activities');
    }
};
