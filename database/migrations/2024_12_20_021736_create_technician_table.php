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
        Schema::create('technician', function (Blueprint $table) {
            $table->bigIncrements('techid'); // Changed 'id' to 'techid'
            $table->string('fname'); // First name
            $table->string('mname')->nullable(); // Middle name (optional)
            $table->string('lname'); // Last name
            $table->unsignedBigInteger('adminid')->nullable(); // Connect technician to admin
            //$table->longText('image')->charset('binary'); // LONGBLOB
            $table->timestamps();
    
            // Foreign key constraint to reference adminid from the admin table
            $table->foreign('adminid')->references('adminid')->on('admin')->onDelete('cascade');
        });
    }
    

    


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('technician');
    }
};
