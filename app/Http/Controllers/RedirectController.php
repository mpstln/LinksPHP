<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;

class RedirectController extends Controller
{
    public function handle(Request $request, string $code)
    {
        $link = Link::where('short_code', $code)->firstOrFail();

        // Записываем аналитику перехода
        $link->clicks()->create([
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'referer' => $request->header('referer'),
        ]);

        // Увеличиваем общий счетчик кликов
        $link->increment('clicks_count');

        return redirect()->away($link->original_url, 302);
    }
}
