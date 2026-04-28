<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       /**
     * Crée la table categories
     */
        Schema::create('categories', function (Blueprint $table) {
            $table->id();                       
            $table->string('name');            
            $table->timestamps();               
        });
    }

    /**
     * Supprime la table si on annule la migration
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};