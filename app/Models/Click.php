<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Click extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'link_id',
        'ip_address',
        'user_agent',
        'referer',
    ];

    public function link(): BelongsTo
    {
        return $this->belongsTo(Link::class);
    }

    // Определение браузера ($click->browser)
    public function getBrowserAttribute(): string
    {
        $ua = $this->user_agent ?? '';

        return match (true) {
            str_contains($ua, 'YaBrowser') => 'Yandex Browser',
            str_contains($ua, 'Edg') => 'Edge',
            str_contains($ua, 'OPR') || str_contains($ua, 'Opera') => 'Opera',
            str_contains($ua, 'Chrome') && !str_contains($ua, 'Chromium') => 'Chrome',
            str_contains($ua, 'Firefox') => 'Firefox',
            str_contains($ua, 'Safari') && !str_contains($ua, 'Chrome') => 'Safari',
            str_contains($ua, 'TelegramBot') || str_contains($ua, 'bot') || str_contains($ua, 'crawl') => 'Бот',
            default => 'Другой',
        };
    }

    // Определение ОС / устройства ($click->platform)
    public function getPlatformAttribute(): string
    {
        $ua = $this->user_agent ?? '';

        return match (true) {
            str_contains($ua, 'iPhone') || str_contains($ua, 'iPad') => 'iOS',
            str_contains($ua, 'Android') => 'Android',
            str_contains($ua, 'Windows') => 'Windows',
            str_contains($ua, 'Macintosh') || str_contains($ua, 'Mac OS') => 'macOS',
            str_contains($ua, 'Linux') => 'Linux',
            default => 'Неизвестно',
        };
    }
}
