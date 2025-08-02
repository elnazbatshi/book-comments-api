<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Book extends Model
{
    use HasFactory;
    protected $fillable=[
        'title',
        'description',
    ];
    public function authors():BelongsToMany
    {
        return $this->belongsToMany(Author::class);
    }
    public function categories():BelongsToMany
    {
        return $this->belongsToMany(Categories ::class);
    }
    public function comments():HasMany
    {
        return $this->hasMany(Comment::class);
    }
    public function report(): MorphMany
    {
        return $this->morphMany(Report::class, 'reportable');
    }
}
