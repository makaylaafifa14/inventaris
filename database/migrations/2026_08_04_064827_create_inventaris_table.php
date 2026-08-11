<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventarisTable extends Migration
{
    public function up()
    {
        Schema::create('inventaris', function (Blueprint $table) {

            $table->id();

            $table->foreignId('barang_id')
                    ->constrained('barangs')
                    ->onDelete('cascade');

            $table->foreignId('ruangan_id')
                    ->constrained('ruangans')
                    ->onDelete('cascade');

            $table->string('nomor_aset')->unique();

            $table->date('tanggal_masuk');

            $table->integer('jumlah');

            $table->enum('kondisi',[
                'Baik',
                'Rusak Ringan',
                'Rusak Berat'
            ]);

            $table->enum('status',[
                'Tersedia',
                'Dipinjam',
                'Dihapus'
            ]);

            $table->timestamps();

        });
    }

    public function down()
    {
        Schema::dropIfExists('inventaris');
    }
}