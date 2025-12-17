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
        Schema::create('tech_status', function (Blueprint $table) {
            $table->bigIncrements('tech_statusid');
            $table->unsignedBigInteger('techid');
            $table->enum('status', ['Available', 'Working'])->default('Available');
            $table->string('designation')->nullable();
            $table->timestamps();
    
            // Foreign key to the technician table
            $table->foreign('techid')->references('techid')->on('technician')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tech_status');
    }
};
