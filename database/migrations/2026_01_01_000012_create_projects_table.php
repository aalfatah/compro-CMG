<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('solution_categories')->nullOnDelete();
            $table->string('slug')->unique();
            $table->string('title_en');
            $table->string('title_id');
            $table->string('client_name')->nullable();
            $table->string('location')->nullable();
            $table->string('project_year', 20)->nullable();
            $table->text('summary_en')->nullable();
            $table->text('summary_id')->nullable();
            $table->longText('description_en')->nullable();
            $table->longText('description_id')->nullable();
            $table->string('cover_image_path')->nullable();
            $table->json('gallery_images_json')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
