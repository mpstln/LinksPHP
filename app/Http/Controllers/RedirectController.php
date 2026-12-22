<?php

namespace App\Http\Controllers;

use App\Jobs\RecordClickJob;
use App\Models\Link;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class RedirectController extends Controller
{
    public function handle(Request $request, string $code)
    {
        $linkData = Cache::remember("link:{$code}", 86400, function () use ($code) {
            $link = Link::where('short_code', $code)->firstOrFail();

            return [
                'id' => $link->id,
                'url' => $link->original_url,
            ];
        });

        RecordClickJob::dispatch(
            $linkData['id'],
            $request->ip(),
            $request->userAgent(),
            $request->header('referer')
        );

        return redirect()->away($linkData['url'], 302);
    }
}
