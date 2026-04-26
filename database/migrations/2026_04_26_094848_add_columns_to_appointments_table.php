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
        Schema::table('appointments', function (Blueprint $table) {
            $table->string('client_name')->after('id');
            $table->string('client_email')->after('client_name');
            $table->foreignId('service_id')->constrained()->cascadeOnDelete()->after('client_email');
            $table->date('appointment_date')->after('service_id');
            $table->time('appointment_time')->after('appointment_date');
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending')->after('appointment_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropColumn(['client_name', 'client_email', 'service_id', 'appointment_date', 'appointment_time', 'status']);
        });
    }
};
