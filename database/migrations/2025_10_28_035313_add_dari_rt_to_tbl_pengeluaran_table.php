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
        Schema::table('tbl_pengeluaran', function (Blueprint $table) {
            $table->integer('dari_rt')->after('id_user');
            $table->enum('status', ['Approve', 'Proses'])->default('Proses');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_pengeluaran', function (Blueprint $table) {
            $table->dropColumn(['dari_rt', 'status']);
        });
    }
};
