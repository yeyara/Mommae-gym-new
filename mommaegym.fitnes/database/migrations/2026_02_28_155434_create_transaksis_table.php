<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->onDelete('cascade');
            $table->foreignId('paket_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->date('tgl_mulai');
            $table->date('tgl_akhir');
            $table->decimal('total_bayar', 10, 2);
            $table->enum('status_member', ['aktif', 'expired'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('transaksis');
    }
};