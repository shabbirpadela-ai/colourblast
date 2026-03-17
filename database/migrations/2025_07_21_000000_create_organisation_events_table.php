<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organisation_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->onDelete('cascade');
            $table->string('event_name');
            $table->string('url')->unique();
            $table->decimal('fundraising_goal', 15, 2)->nullable();
            $table->text('about_organisation')->nullable();
            $table->text('fundraising_goal_reason')->nullable();

            // Bank details
            $table->string('bank_name')->nullable();
            $table->string('account_name')->nullable();
            $table->string('bsb_number')->nullable();
            $table->string('account_number')->nullable();
            $table->string('abn_number')->nullable();
            $table->string('crios_code')->nullable();

            // GST
            $table->boolean('gst_registered')->nullable();

            // Images
            $table->string('logo_path')->nullable();
            $table->string('hero_image_path')->nullable();

            // Event Details
            $table->string('event_type')->nullable();
            $table->string('fundraising')->nullable();
            $table->string('fundraising_incentive_program')->nullable();
            $table->string('fundraising_split')->nullable();
            $table->date('event_date')->nullable();
            $table->decimal('colour_blast_cost', 10, 2)->nullable();
            $table->decimal('participant_entry_fee', 10, 2)->nullable();
            $table->decimal('registration_fundraising_amt', 10, 2)->nullable();
            $table->decimal('total_participant_fee', 10, 2)->nullable();
            $table->string('charge_method')->nullable();
            $table->date('registration_start_date')->nullable();
            $table->date('registration_close_date')->nullable();
            $table->date('organisation_registration_end_date')->nullable();
            $table->date('fundraising_start_date')->nullable();
            $table->date('fundraising_end_date')->nullable();
            $table->date('incentives_issued_date')->nullable();
            $table->date('fundraising_settlement_due_date')->nullable();
            $table->string('merchandise_choice')->nullable();
            $table->date('merchandise_order_close_date')->nullable();
            $table->integer('total_number_participants')->nullable();
            $table->integer('offline_registrations')->nullable();
            $table->integer('sponsored_entrants_school')->nullable();
            $table->integer('sponsored_entrants_parents')->nullable();
            $table->integer('refunded_participants')->nullable();
            $table->decimal('total_refunded_donations', 15, 2)->nullable();
            $table->integer('total_donations')->nullable();
            $table->decimal('average_donation_amount', 15, 2)->nullable();

            $table->timestamps();
        });

        Schema::create('organisation_event_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organisation_event_id')->constrained()->onDelete('cascade');
            $table->string('set_label'); // A, B, C, etc.
            $table->json('fields')->nullable(); // Will store class/group fields as JSON
            $table->boolean('show_during_registration')->default(false);
            $table->boolean('show_on_fundraising_pages')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('organisation_event_groups');
        Schema::dropIfExists('organisation_events');
    }
};