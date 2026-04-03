<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('spms', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_spm', 50)->unique();
            $table->foreignId('divisi_id')->constrained('divisis');
            $table->date('tanggal_spm');
            $table->integer('total_nilai');
            $table->enum('status', ['draft', 'pending', 'disetujui', 'ditolak'])->default('draft');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('spms');
    }
};