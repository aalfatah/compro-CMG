<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('badge_en')->nullable();
            $table->string('badge_id')->nullable();
            $table->string('title_en');
            $table->string('title_id');
            $table->text('subtitle_en')->nullable();
            $table->text('subtitle_id')->nullable();
            $table->string('cta_label_en')->nullable();
            $table->string('cta_label_id')->nullable();
            $table->string('cta_url')->nullable();
            $table->string('secondary_cta_label_en')->nullable();
            $table->string('secondary_cta_label_id')->nullable();
            $table->string('secondary_cta_url')->nullable();
            $table->string('background_image_path')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
