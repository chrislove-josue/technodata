<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('category'); // app-web | hosting | reseaux
            $t->string('image');
            $t->string('client')->nullable(); // maître d'ouvrage
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
