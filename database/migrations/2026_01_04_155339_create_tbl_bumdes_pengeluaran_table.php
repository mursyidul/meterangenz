<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tbl_bumdes_pengeluaran', function (Blueprint $table) {
            $table->id();
            $table->Integer('id_user');
            $table->Integer('id_kegiatan');
            $table->string('nama');
            $table->decimal('nominal', 15, 2);
            $table->string('gambar', 255);
            $table->text('keterangan')->nullable();
            $table->date('tanggal');
            $table->enum('status', ['Approve', 'Draft', 'Proses'])->default('Draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_bumdes_pengeluaran');
    }
};
