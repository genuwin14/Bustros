<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('member', function (Blueprint $table) {
        $table->id('memberid');
        $table->string('name');
        $table->string('email')->unique();
        $table->string('contact_no');
        $table->date('date_joined');
        $table->string('plan');
        $table->string('price'); // Changed from decimal to string
        $table->timestamps();
    });
}



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('member');
    }
};
