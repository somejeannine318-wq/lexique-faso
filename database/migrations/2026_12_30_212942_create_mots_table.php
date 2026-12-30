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
        Schema::create('mots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('langue_id')->constrained()->cascadeOnDelete();  // 1 langues, N mots
            $table->foreignId('categorie_id')->constrained()->cascadeOnDelete();   // 1 catégorie, N mots
            $table->string('mot_francais');
            $table->string('traduction');
            $table->string('prononciation')->nullable();
            $table->text('exemple_phrase')->nullable();
            $table->timestamps();
            $table->unique(['langue_id', 'mot_francais']);  // pas de doublon dans une langue
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mots');
    }
};
