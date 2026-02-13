<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKaryawansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('karyawans', function (Blueprint $table) {
        $table->id();
        $table->string('nama_karyawan');
        $table->string('nik')->unique();
        $table->string('jabatan');
        $table->unsignedBigInteger('departemen_id');
        $table->string('no_hp')->nullable();
        $table->text('alamat')->nullable();
        $table->enum('status_karyawan', ['Aktif', 'Nonaktif'])->default('Aktif');
        $table->timestamps();

        $table->foreign('departemen_id')
            ->references('id')
            ->on('departemens')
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
        Schema::dropIfExists('karyawans');
    }
}
