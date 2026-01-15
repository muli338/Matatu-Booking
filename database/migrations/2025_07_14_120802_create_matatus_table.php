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
    Schema::create('matatus', function (Blueprint $table) {
        $table->id();
        $table->string('plate_number')->unique();
        $table->string('type'); // e.g. 14-seater, minibus, coach
        $table->integer('capacity');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matatus');
    }
};
