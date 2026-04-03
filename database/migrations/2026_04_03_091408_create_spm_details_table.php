<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('spm_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('spm_id')->constrained()->onDelete('cascade');
            $table->string('item'); // Nama Barang/Item Belanja
            $table->bigInteger('nominal'); // Harga per item
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('spm_details');
    }
};