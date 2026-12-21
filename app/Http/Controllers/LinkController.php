<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\DB;

class LinkController extends Controller
{
    // Список ссылок в личном кабинете
    public function index(Request $request)
    {
        $links = $request->user()->links()->latest()->get();

        return view('dashboard', compact('links'));
    }

    // Сохранение новой короткой ссылки
    public function store(Request $request)
    {
        $validated = $request->validate([
            'original_url' => ['required', 'url', 'max:2048'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            $link = $request->user()->links()->create([
                'original_url' => $validated['original_url'],
            ]);

            $link->update([
                'short_code' => Link::encodeBase62($link->id),
            ]);
        });

        return redirect()->route('dashboard')->with('status', 'Ссылка успешно сокращена!');
    }

    // Удаление ссылки
    public function destroy(Request $request, Link $link)
    {
        abort_if($link->user_id !== $request->user()->id, 403);

        $link->delete();

        return redirect()->route('dashboard')->with('status', 'Ссылка удалена.');
    }

    // Генерация QR-кода (SVG)
    public function qr(string $code)
    {
        $link = Link::where('short_code', $code)->firstOrFail();
        $shortUrl = url('/' . $link->short_code);

        $svg = QrCode::size(250)->margin(1)->generate($shortUrl);

        return response($svg)->header('Content-Type', 'image/svg+xml');
    }

    public function stats(Request $request, Link $link)
    {
        abort_if($link->user_id !== $request->user()->id, 403);

        // 1. Клики по дням (за последние 14 дней)
        $clicksByDay = $link->clicks()
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->limit(14)
            ->get();

        // 2. Топ источников перехода (Referer)
        $topReferers = $link->clicks()
            ->select(DB::raw('COALESCE(referer, "Прямой переход") as source'), DB::raw('count(*) as count'))
            ->groupBy('source')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        // 3. Все клики для группировки по браузерам и ОС
        $allClicks = $link->clicks()->latest('created_at')->get();

        $browsers = $allClicks->countBy('browser')->sortDesc();
        $platforms = $allClicks->countBy('platform')->sortDesc();
        $recentClicks = $allClicks->take(20);

        return view('stats', compact(
            'link',
            'clicksByDay',
            'topReferers',
            'browsers',
            'platforms',
            'recentClicks'
        ));
    }
}
