<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('legal_name');
            $table->string('tagline_en')->nullable();
            $table->string('tagline_id')->nullable();
            $table->string('headline_en')->nullable();
            $table->string('headline_id')->nullable();
            $table->text('overview_en')->nullable();
            $table->text('overview_id')->nullable();
            $table->string('established_year', 20)->nullable();
            $table->string('director_name')->nullable();
            $table->string('director_title_en')->nullable();
            $table->string('director_title_id')->nullable();
            $table->string('commissioner_name')->nullable();
            $table->string('commissioner_title_en')->nullable();
            $table->string('commissioner_title_id')->nullable();
            $table->text('vision_en')->nullable();
            $table->text('vision_id')->nullable();
            $table->text('mission_en')->nullable();
            $table->text('mission_id')->nullable();
            $table->string('about_image_path')->nullable();
            $table->string('vision_image_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_profiles');
    }
};
