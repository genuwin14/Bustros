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
        Schema::create('repair_request', function (Blueprint $table) {
            $table->bigIncrements('repairid');
            $table->unsignedBigInteger('id');
            $table->enum('repair_status', ['request', 'approved_request','pending', 'ongoing', 'complete']); // No default value
            $table->enum('problem', ['damaged_wire', 'connection_issue', 'hardware_failure', 'other']); // No default value
            $table->date('request_date'); // New column to store the request date
            $table->date('finish_request')->nullable();
            $table->timestamps();
    
            // Foreign key to the user table
            $table->foreign('id')->references('id')->on('user')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('repair_request');
    }
};
