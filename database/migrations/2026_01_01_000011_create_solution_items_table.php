<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solution_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('solution_id')->constrained('solutions')->cascadeOnDelete();
            $table->string('group_label_en')->nullable();
            $table->string('group_label_id')->nullable();
            $table->string('title_en');
            $table->string('title_id');
            $table->text('description_en')->nullable();
            $table->text('description_id')->nullable();
            $table->json('bullets_en_json')->nullable();
            $table->json('bullets_id_json')->nullable();
            $table->string('image_path')->nullable();
            $table->string('icon_class', 80)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solution_items');
    }
};
