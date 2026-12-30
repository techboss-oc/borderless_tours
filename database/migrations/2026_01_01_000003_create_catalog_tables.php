<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Geographical categories (Europe, Asia, Africa ...).
        Schema::create('regions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('tagline')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->timestamps();
        });

        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('region_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('country')->nullable()->index();
            $table->string('tagline')->nullable();
            $table->string('short_description', 400)->nullable();
            $table->longText('description')->nullable();
            $table->json('highlights')->nullable();
            $table->string('image')->nullable();
            $table->json('gallery')->nullable();
            $table->string('best_time')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->timestamps();
        });

        Schema::create('tour_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon', 40)->nullable();
            $table->string('short_description', 400)->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_featured')->default(false); // shows in the homepage "Find Your Kind of Extraordinary" grid
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->timestamps();
        });

        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('tour_category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('country')->nullable()->index();
            $table->string('featured_image')->nullable();
            $table->string('short_description', 500)->nullable();
            $table->longText('description')->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->string('currency', 3)->default('USD');
            $table->decimal('discount_price', 12, 2)->nullable();
            $table->string('duration')->nullable();
            $table->unsignedSmallInteger('days')->nullable();
            $table->unsignedSmallInteger('nights')->nullable();
            $table->text('accommodation')->nullable();
            $table->json('inclusions')->nullable();
            $table->json('exclusions')->nullable();
            $table->text('important_info')->nullable();
            $table->longText('terms')->nullable();
            $table->json('faqs')->nullable();
            $table->unsignedSmallInteger('max_travellers')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_published')->default(false)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['is_published', 'is_featured']);
        });

        Schema::create('tour_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('alt')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('tour_itineraries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('day_number')->default(1);
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('meals')->nullable();
            $table->string('overnight')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('tour_departures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained()->cascadeOnDelete();
            $table->date('departs_on')->index();
            $table->date('returns_on')->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->unsignedSmallInteger('seats')->nullable();
            $table->string('status', 20)->default('open'); // open | limited | sold_out
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['tour_departures', 'tour_itineraries', 'tour_images', 'tours', 'tour_categories', 'destinations', 'regions'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};

