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
    Schema::create('assign', function (Blueprint $table) {
        $table->bigIncrements('assignid');
        $table->unsignedBigInteger('techid');
        $table->unsignedBigInteger('id');
        $table->unsignedBigInteger('repairid'); // Add repairid to connect with repair_request
        $table->timestamps();

        // Foreign key to the technician table
        $table->foreign('techid')->references('techid')->on('technician')->onDelete('cascade');

        // Foreign key to the user table
        $table->foreign('id')->references('id')->on('user')->onDelete('cascade');

        // Foreign key to the repair_request table
        $table->foreign('repairid')->references('repairid')->on('repair_request')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assign');
    }
};
