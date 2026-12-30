<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visa_services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('country')->nullable()->index();
            $table->string('category', 80)->nullable()->index(); // e.g. Tourist visa, Visa extension
            $table->string('short_description', 400)->nullable();
            $table->longText('description')->nullable();
            $table->json('requirements')->nullable();
            $table->json('documents')->nullable();
            $table->text('processing_info')->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->string('currency', 3)->default('USD');
            $table->string('price_note')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_uae_deal')->default(false)->index();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->timestamps();
        });

        Schema::create('private_transfers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('vehicle_type', 80)->nullable();
            $table->unsignedSmallInteger('passenger_capacity')->nullable();
            $table->unsignedSmallInteger('luggage_capacity')->nullable();
            $table->string('short_description', 400)->nullable();
            $table->longText('description')->nullable();
            $table->json('locations')->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->string('currency', 3)->default('USD');
            $table->string('price_note')->nullable();
            $table->string('image')->nullable();
            $table->json('gallery')->nullable();
            $table->boolean('is_published')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('private_transfers');
        Schema::dropIfExists('visa_services');
    }
};

