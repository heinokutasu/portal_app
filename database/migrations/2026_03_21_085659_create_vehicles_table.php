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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->nullable()->constrained('staff')->nullOnDelete();
            $table->string('license_plate')->unique();
            $table->string('registered_owner')->nullable();
            $table->string('brand');
            $table->string('model');
            $table->enum('vehicle_type', ['Car', 'Motorcycle']);
            $table->year('manufacture_year')->nullable();
            $table->string('color')->nullable();
            $table->string('vin')->nullable();
            $table->string('engine_number')->nullable();
            $table->date('tax_expiry_date')->nullable();
            $table->string('insurance_name')->nullable();
            $table->date('insurance_expiry_date')->nullable();
            $table->enum('status', ['Available', 'Assigned', 'Maintenance', 'Disposed'])->default('Available');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
