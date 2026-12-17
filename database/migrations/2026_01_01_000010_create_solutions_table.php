<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solutions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('solution_categories')->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->string('title_en');
            $table->string('title_id');
            $table->string('subtitle_en')->nullable();
            $table->string('subtitle_id')->nullable();
            $table->text('summary_en')->nullable();
            $table->text('summary_id')->nullable();
            $table->longText('content_en')->nullable();
            $table->longText('content_id')->nullable();
            $table->string('thumbnail_path')->nullable();
            $table->string('banner_path')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solutions');
    }
};
