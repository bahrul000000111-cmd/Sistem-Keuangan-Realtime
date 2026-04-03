<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('spms', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->after('id'); // Tambahin kolom user_id
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null'); // Relasi ke tabel users
        });
    }

    public function down()
    {
        Schema::table('spms', function (Blueprint $table) {
            $table->dropForeign(['user_id']); // Hapus relasi
            $table->dropColumn('user_id'); // Hapus kolom
        });
    }
};