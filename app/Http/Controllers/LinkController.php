<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class LinkController extends Controller
{
    // Список ссылок в личном кабинете
    public function index(Request $request)
    {
        $links = $request->user()->links()->latest()->paginate(10);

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

        Cache::forget("link:{$link->short_code}");
        Cache::forget("qr:{$link->short_code}");

        $link->delete();

        return redirect()->route('dashboard')->with('status', 'Ссылка удалена.');
    }

    // Генерация QR-кода (SVG)
    public function qr(string $code)
    {
        $svg = Cache::remember("qr:{$code}", 86400, function () use ($code) {
            $link = Link::where('short_code', $code)->firstOrFail();
            $shortUrl = url('/' . $link->short_code);

            return (string) QrCode::size(250)->margin(1)->generate($shortUrl);
        });

        return response($svg)->header('Content-Type', 'image/svg+xml');
    }

    public function stats(Request $request, Link $link)
    {
        abort_if($link->user_id !== $request->user()->id, 403);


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

        // 4. Данные для графика (30 дней, 6 месяцев, 5 лет)
        // А) За 30 дней (по дням)
        $raw30d = $link->clicks()
            ->where('created_at', '>=', now()->subDays(29)->startOfDay())
            ->select(DB::raw('DATE(created_at) as period'), DB::raw('count(*) as count'))
            ->groupBy('period')
            ->pluck('count', 'period');

        $labels30d = [];
        $data30d = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $key = $date->format('Y-m-d');
            $labels30d[] = $date->format('d.m');
            $data30d[] = $raw30d[$key] ?? 0;
        }

        // Б) За 6 месяцев (по месяцам)
        $raw6m = $link->clicks()
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->select(DB::raw("DATE_FORMAT(created_at, '%Y-%m') as period"), DB::raw('count(*) as count'))
            ->groupBy('period')
            ->pluck('count', 'period');

        $labels6m = [];
        $data6m = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $key = $date->format('Y-m');
            $labels6m[] = $date->format('m.Y');
            $data6m[] = $raw6m[$key] ?? 0;
        }

        // В) За 5 лет (по годам)
        $raw5y = $link->clicks()
            ->where('created_at', '>=', now()->subYears(4)->startOfYear())
            ->select(DB::raw('YEAR(created_at) as period'), DB::raw('count(*) as count'))
            ->groupBy('period')
            ->pluck('count', 'period');

        $labels5y = [];
        $data5y = [];
        for ($i = 4; $i >= 0; $i--) {
            $year = now()->subYears($i)->year;
            $labels5y[] = (string) $year;
            $data5y[] = $raw5y[$year] ?? 0;
        }

        $chartData = [
            '30d' => ['labels' => $labels30d, 'values' => $data30d],
            '6m'  => ['labels' => $labels6m,  'values' => $data6m],
            '5y'  => ['labels' => $labels5y,  'values' => $data5y],
        ];

        return view('stats', compact(
            'link',
            'clicksByDay',
            'topReferers',
            'browsers',
            'platforms',
            'recentClicks',
            'chartData'
        ));
    }
}
