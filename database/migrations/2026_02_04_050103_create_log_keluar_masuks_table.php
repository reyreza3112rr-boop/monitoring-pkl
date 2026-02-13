<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLogKeluarMasuksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('log_keluar_masuks', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('karyawan_id');
        $table->unsignedBigInteger('user_id');
        $table->date('tanggal');
        $table->time('jam');
        $table->enum('status', ['Masuk', 'Keluar']);
        $table->string('keterangan')->nullable();
        $table->timestamps();

        $table->foreign('karyawan_id')
            ->references('id')
            ->on('karyawans')
            ->onDelete('cascade');

        $table->foreign('user_id')
            ->references('id')
            ->on('users')
            ->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('log_keluar_masuks');
    }
}
