<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    use HasFactory;

    protected $primaryKey = 'member_id';

    protected $fillable = [
        'member_code',
        'full_name',
        'email',
        'phone',
        'address',
        'joined_at',
    ];

    protected function casts(): array
    {
        return [
            'joined_at' => 'datetime',
        ];
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'member_id', 'member_id');
    }

    public static function generateNextCode(): string
    {
        $maxId = (int) static::max('member_id');
        $next = $maxId + 1;

        while (static::where('member_code', sprintf('MEM-%04d', $next))->exists()) {
            $next++;
        }

        return sprintf('MEM-%04d', $next);
    }
}
