<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Child extends Model
{
    //

    public function parent()
    {
        return $this->belongsTo(Parents::class);
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function eventGroup()
    {
        return $this->hasMany(OrganisationEventGroup::class);
    }

    public function social()
    {
        return $this->hasMany(Social::class, 'type');
    }
}
