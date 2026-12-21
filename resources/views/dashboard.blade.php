<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мои ссылки</title>
</head>
<body>

    <header>
        <span>Пользователь: {{ auth()->user()->email }}</span>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit">Выйти</button>
        </form>
    </header>

    <hr>

    <h1>Сократить ссылку</h1>

    @if (session('status'))
        <p><strong>{{ session('status') }}</strong></p>
    @endif

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('links.store') }}">
        @csrf
        <input type="url" name="original_url" placeholder="https://example.com" required>
        <button type="submit">Сократить</button>
    </form>

    <hr>

    <h2>Список ссылок</h2>

    @if ($links->isEmpty())
        <p>Ссылок пока нет.</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Короткая ссылка</th>
                    <th>Оригинал</th>
                    <th>Клики</th>
                    <th>QR-код</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($links as $link)
                    <tr>
                        <td>
                            <a href="{{ url('/' . $link->short_code) }}" target="_blank">
                                {{ url('/' . $link->short_code) }}
                            </a>
                        </td>
                        <td>{{ $link->original_url }}</td>
                        <td>{{ $link->clicks_count }}</td>
                        <td>
                            <img src="{{ route('links.qr', $link->short_code) }}" alt="QR" width="80" height="80">
                            <br>
                            <a href="{{ route('links.qr', $link->short_code) }}" download="qr-{{ $link->short_code }}.svg">Скачать</a>
                        </td>
                        <td>
                            <a href="{{ route('links.stats', $link) }}">Статистика</a>
                            <br><br>
                            <form method="POST" action="{{ route('links.destroy', $link) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</body>
</html>
