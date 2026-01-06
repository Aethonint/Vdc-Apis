<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // public function up(): void
    // {
    //     Schema::create('vehicle_assignments', function (Blueprint $table) {
    //         $table->id();
    //         $table->foreignId('company_id')->constrained()->onDelete('cascade');
    //     $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
    //     $table->foreignId('driver_id')->constrained()->onDelete('cascade');
    //     $table->timestamp('assigned_at');
    //     $table->timestamp('unassigned_at')->nullable();
    //         $table->timestamps();
    //     });
    // }
    public function up() {
    Schema::create('vehicle_assignments', function (Blueprint $table) {
        $table->id();
        
        // 1. Link to Company (The Lock)
        $table->foreignId('company_id')->constrained()->onDelete('cascade');

        // 2. Link to Vehicle
        $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
        
        // 3. Link to User (The Driver) <--- CRITICAL FIX
        // We call the column 'driver_id', but we point it to the 'users' table
        $table->foreignId('driver_id')->constrained('users')->onDelete('cascade'); 
        
        $table->timestamp('assigned_at');
        $table->timestamp('unassigned_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_assignments');
    }
};
