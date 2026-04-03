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
    Schema::create('carts', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id'); // kasir yang input
        $table->unsignedBigInteger('paket_id');
        $table->integer('quantity')->default(1);
        $table->string('session_id')->nullable();
        $table->timestamps();
        
        $table->foreign('user_id')->references('id')->on('users');
        $table->foreign('paket_id')->references('id')->on('pakets');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
