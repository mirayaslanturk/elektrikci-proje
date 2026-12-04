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
        Schema::create('hizmetler', function (Blueprint $table) {
            $table->id();
            $table->string('baslik');
            $table->text('kisa_aciklama');
            $table->string('ikon')->default('bi bi-lightning-charge');
            $table->boolean('aktif_mi')->default(true);
            $table->unsignedInteger('sira')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hizmetler');
    }
};
