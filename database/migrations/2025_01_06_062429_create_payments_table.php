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
        Schema::create('payments', function (Blueprint $table) {
            $table->id('paymentsid');  // Changed 'id' to 'paymentsid'
            $table->decimal('price', 20, 2);  // Added price field
            $table->date('date_of_payment');  // Added date of payment field
    
            // Foreign key to the 'plan' table, referencing 'planid'
            $table->foreignId('planid')->constrained('plan', 'planid')->onDelete('cascade'); // Use 'planid' for both table and reference
            $table->foreignId('user_id')->constrained('user')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
