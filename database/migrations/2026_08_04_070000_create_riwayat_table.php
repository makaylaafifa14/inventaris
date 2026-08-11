<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRiwayatTable extends Migration
{
    public function up()
    {
        Schema::create('riwayat', function (Blueprint $table) {

            $table->id();

            $table->foreignId('inventaris_id')
                  ->constrained('inventaris')
                  ->onDelete('cascade');

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->string('aktivitas');

            $table->dateTime('tanggal');

            $table->text('keterangan')->nullable();

            $table->timestamps();

        });
    }

    public function down()
    {
        Schema::dropIfExists('riwayat');
    }
}