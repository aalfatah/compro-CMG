<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('company_name', 160)->nullable();
            $table->string('email', 160);
            $table->string('phone', 60)->nullable();
            $table->string('subject', 200);
            $table->string('solution_interest', 160)->nullable();
            $table->text('message');
            $table->string('status', 30)->default('unread')->index(); // unread, read, replied
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_inquiries');
    }
};
