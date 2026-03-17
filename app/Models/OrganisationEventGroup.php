<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganisationEventGroup extends Model
{
    protected $fillable = [
        'organisation_event_id', 'set_label', 'fields', 'show_during_registration', 'show_on_fundraising_pages'
    ]; 

    public function event()
    {
        return $this->belongsTo(OrganisationEvent::class);
    }

    public function child()
    {
        return $this->belongsTo(Child::class, 'Class_1');
    }
}