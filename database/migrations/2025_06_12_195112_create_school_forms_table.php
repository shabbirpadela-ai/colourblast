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
        Schema::create('school_forms', function (Blueprint $table) {
            $table->id();
            $table->string('school_name');
            $table->string('organisation_type');
            $table->string('no_of_participants');
            $table->string('year_level');
            $table->string('address');
            $table->string('street_address');
            $table->string('city');
            $table->string('state');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone');
            $table->string('email')->unique();
            $table->string('role');
            $table->text('enquiry');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_forms');
    }
};
