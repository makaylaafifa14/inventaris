<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


class CreateBarangsTable extends Migration
{

    public function up()
    {

        Schema::create('barangs', function (Blueprint $table) {


            $table->id();


            $table->string('kode_barang');


            $table->string('nama_barang');


            $table->unsignedBigInteger('kategori_id');


            $table->unsignedBigInteger('supplier_id');


            $table->string('merk')->nullable();


            $table->text('spesifikasi')->nullable();


            $table->decimal('harga',12,2);


            $table->string('satuan');


            $table->string('foto')->nullable();


            $table->timestamps();



            $table->foreign('kategori_id')
            ->references('id')
            ->on('kategoris')
            ->onDelete('cascade');



            $table->foreign('supplier_id')
            ->references('id')
            ->on('suppliers')
            ->onDelete('cascade');


        });


    }



    public function down()
    {

        Schema::dropIfExists('barangs');

    }

}