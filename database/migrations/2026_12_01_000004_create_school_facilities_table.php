<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_facilities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index('sort_order');
        });

        $profile = DB::table('school_profiles')->select('facilities')->orderBy('id')->first();
        $facilities = $profile ? json_decode($profile->facilities ?: '[]', true) : [];

        if (!is_array($facilities)) {
            return;
        }

        $now = now();
        $rows = [];

        foreach ($facilities as $index => $facility) {
            if (!is_array($facility) || empty($facility['name'])) {
                continue;
            }

            $rows[] = [
                'name' => $facility['name'],
                'description' => $facility['desc'] ?? $facility['description'] ?? null,
                'sort_order' => $index,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if ($rows !== []) {
            DB::table('school_facilities')->insert($rows);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('school_facilities');
    }
};
