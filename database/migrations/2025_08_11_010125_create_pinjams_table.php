<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePinjamsTable extends Migration
{
    /**
     * Run the migrations.
     * 
     * @return void
     */
    public function up()
    {
        Schema::create('pinjams', function (Blueprint $table) {
            $table->id(); //primary key
            $table->foreignId('buku_id')->constrained('bukus')->onDelete('cascade'); // Foreign key to 'bukus' table
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Foreign key to 'users' table
            $table->date('tgl_pinjam'); // Date of borrowing
            $table->date('tgl_kembali')->nullable(); // Date of return, (nullable)
            $table->enum('status', ['pinjam', 'kembali'])->nullable(); // Status of the borrowing
            $table->softDeletes();
            $table->timestamps(); // Created at and updated at 
        });
    }

    /**
     * Reverse the migrations.
     * 
     *  @return void 
     */
    public function down()
    {
        Schema::dropIfExists('pinjams');
    }
}
