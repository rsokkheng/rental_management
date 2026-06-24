<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('meter_readings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained('rental_contracts')->cascadeOnDelete();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->date('reading_month');
            $table->decimal('water_previous', 10, 2)->default(0);
            $table->decimal('water_current', 10, 2)->default(0);
            $table->decimal('electricity_previous', 10, 2)->default(0);
            $table->decimal('electricity_current', 10, 2)->default(0);
            $table->decimal('water_rate', 8, 4)->nullable();
            $table->decimal('electricity_rate', 8, 4)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['contract_id', 'reading_month']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meter_readings');
    }
};
