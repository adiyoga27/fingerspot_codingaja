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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained()->onDelete('cascade');
            $table->string('pin');
            $table->string('name')->nullable();
            $table->integer('privilege')->default(0); // 0: Normal, 1: Super Admin
            $table->string('password')->nullable();
            $table->string('rfid')->nullable();
            $table->timestamps();
            
            $table->unique(['device_id', 'pin']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
