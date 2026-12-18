<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    protected $primaryKey = 'book_id';

    public const CATEGORIES = [
        'Software Engineering',
        'Web & Cloud Technology',
        'Database Systems',
        'Computer Networks',
        'Algorithms & Data Structures',
        'Operating Systems',
        'Artificial Intelligence',
        'Cybersecurity',
    ];

    protected $fillable = [
        'title',
        'author',
        'isbn',
        'category',
        'publisher',
        'published_year',
        'total_copies',
        'available_copies',
        'shelf',
    ];

    protected function casts(): array
    {
        return [
            'published_year' => 'integer',
            'total_copies' => 'integer',
            'available_copies' => 'integer',
        ];
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'book_id', 'book_id');
    }
}
