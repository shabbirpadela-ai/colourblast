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
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('campaign_name');
            $table->date('registration_start_date')->nullable();
            $table->date('registration_end_date')->nullable();
            $table->date('registration_rego_end_date')->nullable();
            $table->date('fundraising_end_date')->nullable();
            $table->date('event_date')->nullable();
            $table->string('event_type')->nullable();
            $table->string('bank_details')->nullable();
            $table->string('fundraising_event')->nullable();
            $table->string('fundraising_split')->nullable();
            $table->string('registered_for_gst')->nullable();
            $table->string('child_entry_fee')->nullable();
            $table->string('colour_blast_fee')->nullable();
            $table->string('merchandise')->nullable();
            $table->string('merch_order_end_date')->nullable();
            $table->string('total_funds_raised')->nullable();
            $table->string('total_profiles')->nullable();
            $table->string('total_revenue_registration_and_merch')->nullable();
            $table->string('total_revenue_donations')->nullable();
            $table->text('event_information')->nullable();
            $table->string('incentives')->nullable();
            $table->date('incentives_end_date')->nullable();
            $table->string('fundraising')->nullable();
            $table->string('colour_blast_invoice')->nullable();
            $table->string('school_contact_name')->nullable();
            $table->string('school_contact_email')->nullable();
            $table->string('school_contact_mobile')->nullable();
            $table->string('Leader_board')->nullable();
            $table->string('Leader_board_class_donations')->nullable();
            $table->string('offline_sponsorship_form')->nullable();
            $table->string('event_flyer')->nullable();
            $table->string('parent_letter_temp')->nullable(); 
            $table->string('school_poster_1_a4')->nullable();
            $table->string('school_poster_1_a3')->nullable();
            $table->string('school_poster_2_a4')->nullable();
            $table->string('school_poster_2_a3')->nullable();
            $table->string('sm_image_1')->nullable();
            $table->string('sm_image_2')->nullable();
            $table->string('sm_cover_photo')->nullable();
            $table->string('hf_digital_certificate')->nullable();
            $table->string('fundraising_certificate')->nullable();
            $table->string('school_logo')->nullable();
            $table->string('school_state')->nullable();
            $table->string('sponsor_page')->nullable();
            $table->string('Fundraising_settlement_due_date')->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};
