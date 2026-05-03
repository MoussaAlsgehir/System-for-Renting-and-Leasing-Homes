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
        Schema::create('addresses', function (Blueprint $table) {

            $table->id();
            $table->enum('city', [
                "Damascus",
                "Aleppo",
                "Homs",
                "Hama",
                "Latakia",
                "Deir ez-Zor",
                "Al-Hasakah",
                "Raqqa",
                "Daraa",
                "Idlib",
                "Tartus",
                "As-Suwayda"
            ]);
            $table->double('longitude');
            $table->double('latitude');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
