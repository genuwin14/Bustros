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
        Schema::create('plan', function (Blueprint $table) {
            $table->id('planid');  // Plan ID (Primary key)

            // Foreign key to the 'user' table, referencing the 'id' column
            $table->foreignId('user_id')->constrained('user')->onDelete('cascade');  // Corrected the foreign key

            $table->string('firstname');
            $table->string('lastname');
            $table->string('mobile_number');
            $table->text('address');

            // Enum for Plan
            $table->enum('plan', ['2599', '1599', '300']);
            
            // Enum for Validity
            $table->enum('validity', ['1 month']);
            
            // Enum for Payment Method
            $table->enum('payment_method', ['GCASH', 'WALK-IN']);
            $table->date('dateofplan');
            $table->date('date_expiration')->nullable();
            
            // Enum for status (pending or paid)
            $table->enum('status', ['pending', 'paid'])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plan');
    }
};
