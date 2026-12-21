<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Link extends Model
{
    protected $fillable = [
        'user_id',
        'original_url',
        'short_code',
        'clicks_count',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function clicks(): HasMany
    {
        return $this->hasMany(Click::class);
    }

    // Кодирование ID в Base62
    public static function encodeBase62(int $id): string
    {
        $alphabet = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $base = strlen($alphabet); // 62
        
        // Смещение, чтобы первые ссылки были длиной от 4 символов и не выдавали счетчик БД
        $number = $id + 238328; // 62^3 = 238328 -> старт с "1000"
        $encoded = '';

        while ($number > 0) {
            $remainder = $number % $base;
            $encoded = $alphabet[$remainder] . $encoded;
            $number = intdiv($number, $base);
        }

        return $encoded;
    }
}
