<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganisationEvent extends Model
{
    protected $fillable = [
        'event_name', 'url', 'fundraising_goal', 'about_organisation', 'fundraising_goal_reason',
        'bank_name', 'account_name', 'bsb_number', 'account_number', 'abn_number', 'crios_code',
        'gst_registered', 'logo_path', 'hero_image_path',
        'event_type', 'fundraising', 'fundraising_incentive_program', 'fundraising_split',
        'event_date', 'colour_blast_cost', 'participant_entry_fee', 'registration_fundraising_amt',
        'total_participant_fee', 'charge_method', 'registration_start_date', 'registration_close_date',
        'organisation_registration_end_date', 'fundraising_start_date', 'fundraising_end_date',
        'incentives_issued_date', 'fundraising_settlement_due_date', 'merchandise_choice',
        'merchandise_order_close_date', 'total_number_participants', 'offline_registrations',
        'sponsored_entrants_school', 'sponsored_entrants_parents', 'refunded_participants',
        'total_refunded_donations', 'total_donations', 'average_donation_amount'
    ];

    public function groups()
    {
        return $this->hasMany(OrganisationEventGroup::class);
    }
}