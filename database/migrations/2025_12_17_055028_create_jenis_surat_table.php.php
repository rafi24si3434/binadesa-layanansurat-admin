<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('jenis_surat', function (Blueprint $table) {
            $table->id('jenis_id');
            $table->string('kode')->unique();          // contoh: SKTM, SKU
            $table->string('nama_jenis');              // contoh: Surat Keterangan Tidak Mampu
            $table->json('syarat_json')->nullable();   // list persyaratan dinamis
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_surat');
    }
};

