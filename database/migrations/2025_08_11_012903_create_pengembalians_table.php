<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePengembaliansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pengembalians', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->foreignId('pinjam_id')->constrained('pinjams')->onDelete('cascade'); // Foreign key to 'pinjams' table
            $table->date('tgl_kembali'); // Date of return
            $table->integer('denda')->default(0); // Fine amount (default 0)
            $table->string('keterangan')->nullable(); // Additional notes (nullable)
            $table->softDeletes();
            $table->timestamps(); // Created at and updated at
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pengembalians');
    }
}
