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
        Schema::create('children', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('class_1');
            $table->string('class_2');
            $table->string('fundraising_goal')->nullable();
            $table->string('nickname_option')->nullable();
            $table->string('nickname')->nullable();
            $table->string('avatar_option')->nullable();
            $table->string('avatar')->nullable();
            $table->string('tshirt_size')->nullable();
            $table->string('tshirt_qty')->nullable();
            $table->string('tshirt_price')->nullable();
            $table->string('hat_size')->nullable();
            $table->string('hat_qty')->nullable();
            $table->string('hat_price')->nullable();
            $table->foreignId('parent_id');
            $table->foreignId('school_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('children');
    }
};
