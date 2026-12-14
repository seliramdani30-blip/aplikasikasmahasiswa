<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_settings', function (Blueprint $table) {
            $table->id();
            $table->enum('active_period_type', ['weekly', 'monthly'])->default('monthly');
            $table->string('active_period_key', 32);
            $table->string('active_period_label', 64);
            $table->unsignedBigInteger('default_dues_amount')->default(20000);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_settings');
    }
};
