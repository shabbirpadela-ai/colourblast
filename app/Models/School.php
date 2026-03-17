<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    //

    public function parent()
    {
        return $this->hasOne(Parents::class);
    }

    public function student()
    {
        return $this->hasOne(Child::class);
    }
}
