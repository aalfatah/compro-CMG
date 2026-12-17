<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('section_configs', function (Blueprint $table) {
            $table->id();
            $table->string('section_key', 60)->unique();
            $table->string('eyebrow_en')->nullable();
            $table->string('eyebrow_id')->nullable();
            $table->string('title_en');
            $table->string('title_id');
            $table->text('subtitle_en')->nullable();
            $table->text('subtitle_id')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('section_configs');
    }
};
