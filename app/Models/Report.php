<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Report extends Model
{
    protected $fillable=[
        'reportable_id',
        'reportable_type',
        'content',
        'user_name',
    ];
    public function reportable(): MorphTo
    {
        return $this->morphTo();
    }
}
