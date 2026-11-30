<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_sections', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('title');
            $table->string('title_suffix')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('image_alt')->nullable();
        });

        Schema::create('home_links', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('placement', 20);
            $table->unsignedSmallInteger('position');
            $table->string('title');
            $table->string('href');
            $table->unique(['placement', 'position']);
        });

        Schema::create('home_slides', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->unsignedSmallInteger('position')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('background');
            $table->string('image');
            $table->text('image_alt');
            $table->unsignedSmallInteger('image_width');
            $table->unsignedSmallInteger('image_height');
            $table->foreignId('link_id')->nullable()->constrained('home_links')->nullOnDelete();
        });

        Schema::create('home_promotions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->unsignedSmallInteger('position')->unique();
            $table->string('badge');
            $table->string('title');
            $table->string('condition');
            $table->text('details')->nullable();
        });

        Schema::create('home_phones', function (Blueprint $table) {
            $table->id();
            $table->string('number', 25)->unique();
            $table->string('label', 50);
            $table->unsignedSmallInteger('position')->unique();
        });

        Schema::create('home_locations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('city');
            $table->string('address');
            $table->unsignedSmallInteger('position')->unique();
        });

        Schema::create('home_page_settings', function (Blueprint $table) {
            $table->string('page', 40)->primary();
            $table->foreignId('default_location_id')->constrained('home_locations')->restrictOnDelete();
        });

        Schema::create('home_activity_categories', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->unsignedSmallInteger('position')->unique();
            $table->string('title');
            $table->text('description');
            $table->string('image');
            $table->string('href');
        });

        Schema::create('home_age_groups', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->unsignedSmallInteger('position')->unique();
            $table->unsignedTinyInteger('minimum_age');
            $table->unsignedTinyInteger('maximum_age');
            $table->string('name');
            $table->string('theme', 20);
            $table->unsignedSmallInteger('autoplay_delay')->default(0);
            $table->text('note');
        });

        Schema::create('home_attractions', function (Blueprint $table) {
            $table->id();
            $table->string('href')->unique();
            $table->string('title');
            $table->string('image');
        });

        Schema::create('home_age_group_attraction', function (Blueprint $table) {
            $table->foreignId('age_group_id')->constrained('home_age_groups')->cascadeOnDelete();
            $table->foreignId('attraction_id')->constrained('home_attractions')->cascadeOnDelete();
            $table->unsignedSmallInteger('position');
            $table->primary(['age_group_id', 'attraction_id']);
            $table->unique(['age_group_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_age_group_attraction');
        Schema::dropIfExists('home_attractions');
        Schema::dropIfExists('home_age_groups');
        Schema::dropIfExists('home_activity_categories');
        Schema::dropIfExists('home_page_settings');
        Schema::dropIfExists('home_locations');
        Schema::dropIfExists('home_phones');
        Schema::dropIfExists('home_promotions');
        Schema::dropIfExists('home_slides');
        Schema::dropIfExists('home_links');
        Schema::dropIfExists('home_sections');
    }
};
