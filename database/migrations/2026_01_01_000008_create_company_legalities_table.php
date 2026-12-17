<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_legalities', function (Blueprint $table) {
            $table->id();
            $table->string('category', 40)->index(); // registration, deed, board_member, kbli
            $table->string('code_or_number', 100);
            $table->string('title_en');
            $table->string('title_id');
            $table->string('authority_or_role_en')->nullable();
            $table->string('authority_or_role_id')->nullable();
            $table->text('description_en')->nullable();
            $table->text('description_id')->nullable();
            $table->string('issued_date', 60)->nullable();
            $table->string('document_image_path')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_legalities');
    }
};
