<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parents extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'password',
        'school_id',
        'user_id',
        'registration_organiser',
        'hide_profile',
        'payment_id', // ✅ Add this line
        'status',
        'type',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function student()
    {
        return $this->hasMany(Child::class);
    }
}
