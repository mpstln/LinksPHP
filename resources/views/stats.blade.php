<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Статистика: {{ $link->short_code }}</title>
</head>
<body>

    <p><a href="{{ route('dashboard') }}">← Назад к списку ссылок</a></p>

    <h1>Статистика ссылки</h1>
    <ul>
        <li><strong>Короткая ссылка:</strong> <a href="{{ url('/' . $link->short_code) }}" target="_blank">{{ url('/' . $link->short_code) }}</a></li>
        <li><strong>Оригинал:</strong> {{ $link->original_url }}</li>
        <li><strong>Всего кликов:</strong> {{ $link->clicks_count }}</li>
        <li><strong>Создана:</strong> {{ $link->created_at->format('d.m.Y H:i') }}</li>
    </ul>

    <hr>

    <h2>Переходы по дням</h2>
    @if ($clicksByDay->isEmpty())
        <p>Переходов пока не было.</p>
    @else
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Дата</th>
                    <th>Клики</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($clicksByDay as $row)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($row->date)->format('d.m.Y') }}</td>
                        <td>{{ $row->count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <hr>

    <h2>Источники трафика (Referer)</h2>
    @if ($topReferers->isEmpty())
        <p>Данных пока нет.</p>
    @else
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Источник</th>
                    <th>Переходы</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($topReferers as $row)
                    <tr>
                        <td>{{ $row->source }}</td>
                        <td>{{ $row->count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <hr>

    <hr>

    <h2>Браузеры</h2>
    @if ($browsers->isEmpty())
        <p>Данных пока нет.</p>
    @else
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Браузер</th>
                    <th>Переходы</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($browsers as $browser => $count)
                    <tr>
                        <td>{{ $browser }}</td>
                        <td>{{ $count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <hr>

    <h2>Операционные системы</h2>
    @if ($platforms->isEmpty())
        <p>Данных пока нет.</p>
    @else
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>ОС</th>
                    <th>Переходы</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($platforms as $platform => $count)
                    <tr>
                        <td>{{ $platform }}</td>
                        <td>{{ $count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <hr>

    <h2>Последние 20 переходов</h2>
    @if ($recentClicks->isEmpty())
        <p>Переходов пока не было.</p>
    @else
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Дата и время</th>
                    <th>IP-адрес</th>
                    <th>Устройство / Браузер</th>
                    <th>Referer</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($recentClicks as $click)
                    <tr>
                        <td>{{ $click->created_at->format('d.m.Y H:i:s') }}</td>
                        <td>{{ $click->ip_address }}</td>
                        <td title="{{ $click->user_agent }}">{{ $click->browser }} ({{ $click->platform }})</td>
                        <td>{{ $click->referer ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</body>
</html>
