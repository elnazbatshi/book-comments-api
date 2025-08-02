<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Comment extends Model
{
    protected $fillable=[
        'book_id',
        'name',
        'content',
        'reported',
    ];
    public function book():BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
    public function report(): MorphMany
    {
        return $this->morphMany(Report::class, 'reportable');
    }
}
