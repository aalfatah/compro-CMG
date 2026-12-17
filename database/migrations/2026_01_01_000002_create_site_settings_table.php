<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('company_name')->default('PT Citra Media Group');
            $table->string('legal_name')->default('PT. CITRA MEDIA TECHNOLOGY GROUPS');
            $table->string('tagline_en')->nullable();
            $table->string('tagline_id')->nullable();
            $table->string('logo_dark_path')->nullable();
            $table->string('logo_white_path')->nullable();
            $table->string('favicon_path')->nullable();
            $table->string('og_image_path')->nullable();
            $table->string('meta_title_en')->nullable();
            $table->string('meta_title_id')->nullable();
            $table->text('meta_description_en')->nullable();
            $table->text('meta_description_id')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('phone_primary', 60)->nullable();
            $table->string('phone_secondary', 60)->nullable();
            $table->string('whatsapp_number', 60)->nullable();
            $table->string('email')->nullable();
            $table->string('website_url')->nullable();
            $table->text('address')->nullable();
            $table->text('google_maps_embed')->nullable();
            $table->string('header_cta_label_en')->nullable();
            $table->string('header_cta_label_id')->nullable();
            $table->string('header_cta_url')->nullable();
            $table->string('footer_copyright_en')->nullable();
            $table->string('footer_copyright_id')->nullable();
            $table->json('social_links_json')->nullable();
            $table->string('sister_company_name')->nullable();
            $table->string('sister_company_url')->nullable();
            $table->string('ga_measurement_id', 60)->nullable();
            $table->boolean('show_preloader')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
