<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_dues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('period_key', 32);
            $table->string('period_label', 64);
            $table->unsignedBigInteger('amount');
            $table->foreignId('transaction_id')->nullable()->constrained('transactions')->nullOnDelete();
            $table->timestamp('paid_at');
            $table->timestamps();

            $table->unique(['student_id', 'period_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_dues');
    }
};
