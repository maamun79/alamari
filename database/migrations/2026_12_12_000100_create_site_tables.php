<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Simple key/value store for company details and editable page text.
        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->longText('value')->nullable();
            $t->timestamps();
        });

        Schema::create('hero_slides', function (Blueprint $t) {
            $t->id();
            $t->string('kicker')->nullable();
            $t->string('title');            // solid part of the headline
            $t->string('title_outline')->nullable(); // outlined last line
            $t->text('text')->nullable();
            $t->string('button_label')->nullable();
            $t->string('button_url')->nullable();
            $t->string('image')->nullable();
            $t->string('image_position')->default('center');
            $t->string('tab_title');        // label in the bar under the hero
            $t->string('tab_text')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('group')->nullable();
            $t->string('icon')->nullable();
            $t->string('short', 500)->nullable();
            $t->text('intro')->nullable();
            $t->text('scope')->nullable();        // one item per line
            $t->text('capabilities')->nullable(); // one item per line
            $t->string('image')->nullable();
            $t->boolean('on_home')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('manpower_groups', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('image')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('manpower_roles', function (Blueprint $t) {
            $t->id();
            $t->foreignId('manpower_group_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('qualifier')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('clients', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('logo')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('features', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->text('text')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('inquiries', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('company')->nullable();
            $t->string('email');
            $t->string('phone')->nullable();
            $t->string('type')->nullable();
            $t->string('service')->nullable();
            $t->text('message')->nullable();
            $t->string('ip', 45)->nullable();
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['inquiries', 'features', 'clients', 'manpower_roles', 'manpower_groups', 'services', 'hero_slides', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
