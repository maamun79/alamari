<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The banner at the top of each inner page (About, Services, Manpower, Clients, Contact).
        Schema::create('page_heroes', function (Blueprint $t) {
            $t->id();
            $t->string('page')->unique();            // about, services, manpower, clients, contact
            $t->string('title');                     // solid part of the headline
            $t->string('title_outline')->nullable(); // outlined second line
            $t->text('lead')->nullable();
            $t->string('image')->nullable();
            $t->string('image_position')->default('center');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_heroes');
    }
};
