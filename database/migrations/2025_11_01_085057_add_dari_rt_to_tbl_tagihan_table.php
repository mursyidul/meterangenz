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
        Schema::table('tbl_tagihan', function (Blueprint $table) {
            $table->integer('dari_rt')->after('id_role');
            $table->decimal('harga_air', 15, 2);
            $table->decimal('harga_sampah', 15, 2);
            $table->integer('total_meteran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_tagihan', function (Blueprint $table) {
            $table->dropColumn(['dari_rt', 'harga_air', 'harga_sampah', 'total_meteran']);
        });
    }
};
