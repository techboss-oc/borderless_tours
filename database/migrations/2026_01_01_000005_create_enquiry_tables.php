<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // General customer enquiries (tour booking enquiries, transfers, general). 
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('type', 30)->default('general')->index(); // tour | transfer | general
            $table->foreignId('tour_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('private_transfer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 40)->nullable();
            $table->date('travel_date')->nullable();
            $table->unsignedSmallInteger('travellers')->nullable();
            $table->text('message')->nullable();
            $table->string('status', 20)->default('new')->index();
            $table->text('admin_notes')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('visa_enquiries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visa_service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone', 40);
            $table->string('nationality', 100);
            $table->string('country_of_residence', 100);
            $table->string('destination_country', 100);
            $table->string('visa_category', 100)->nullable();
            $table->date('travel_date')->nullable();
            $table->text('additional_info')->nullable();
            $table->string('status', 20)->default('new')->index();
            $table->text('admin_notes')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('flight_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('trip_type', 10)->default('return'); // oneway | return
            $table->string('departure_airport', 120);
            $table->string('destination_airport', 120);
            $table->date('departure_date');
            $table->date('return_date')->nullable();
            $table->unsignedTinyInteger('adults')->default(1);
            $table->unsignedTinyInteger('children')->default(0);
            $table->unsignedTinyInteger('infants')->default(0);
            $table->string('full_name');
            $table->string('email');
            $table->string('phone', 40);
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('new')->index();
            $table->text('admin_notes')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('medical_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone', 40);
            $table->string('country_of_residence', 100)->nullable();
            $table->string('preferred_destination', 100)->nullable();
            $table->string('treatment_type', 150)->nullable();
            $table->date('preferred_date')->nullable();
            $table->text('message')->nullable();
            $table->boolean('consent')->default(false);
            $table->string('status', 20)->default('new')->index();
            $table->text('admin_notes')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone', 40);
            $table->string('email');
            $table->string('subject');
            $table->text('message');
            $table->string('status', 20)->default('new')->index();
            $table->text('admin_notes')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['contact_messages', 'medical_enquiries', 'flight_enquiries', 'visa_enquiries', 'enquiries'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};

