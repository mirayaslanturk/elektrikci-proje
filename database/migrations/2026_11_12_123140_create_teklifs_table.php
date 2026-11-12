<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teklifler', function (Blueprint $table) {
            $table->id();
            $table->string('ad_soyad');
            $table->string('telefon');
            $table->string('hizmet_turu');
            $table->text('detay');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teklifler');
    }
}; 