<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Social extends Model
{
    public function child()
    {
        return $this->belongsTo(Chlid::class);
    }
}
