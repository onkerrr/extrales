<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'publisher',
    ];

    
    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class, 'books_genres');
    }

    
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    
    public function reviewers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'reviews')
            ->withPivot('score')
            ->withTimestamps();
    }
}
