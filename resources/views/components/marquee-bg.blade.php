@php
    $rows = [
        'github.com • youtube.com • google.com • telegram.org • wikipedia.org • reddit.com • stackoverflow.com • x.com • instagram.com • linkedin.com • ',
        'laravel.com • habr.com • yandex.ru • vk.com • twitch.tv • discord.com • figma.com • notion.so • openai.com • spotify.com • ',
        'steam.com • medium.com • netflix.com • amazon.com • apple.com • microsoft.com • cloudflare.com • docker.com • gitlab.com • bitbucket.org • ',
        'behance.net • dribbble.com • pinterest.com • quora.com • trello.com • slack.com • zoom.us • dropbox.com • mega.nz • digitalocean.com • ',
        'vercel.com • netlify.com • heroku.com • amazon.com • stripe.com • paypal.com • soundcloud.com • bandcamp.com • vimeo.com • imdb.com • ',
        'kinopoisk.ru • ozon.ru • wildberries.ru • avito.ru • hh.ru • dtf.ru • vc.ru • pikabu.ru • drive2.ru • rutracker.org • ',
        'php.net • packagist.org • npmjs.com • developer.mozilla.org • w3.org • tailwindcss.com • vuejs.org • react.dev • nodejs.org • python.org • ',
        'archlinux.org • ubuntu.com • debian.org • kernel.org • gnu.org • sourceforge.net • archive.org • coursera.org • udemy.com • stepik.org • ',
    ];

    $animations = [
        'scroll-left-slow',
        'scroll-right-slow',
        'scroll-left-medium',
        'scroll-right-medium',
    ];
@endphp

<div class="marquee-bg" aria-hidden="true">
    @for ($i = 0; $i < 150; $i++)
        @php
            $text = str_repeat($rows[$i % count($rows)], 6);
            $anim = $animations[$i % count($animations)];
        @endphp
        <div class="marquee-row {{ $anim }}">
            <span>{{ $text }}</span>
            <span>{{ $text }}</span>
        </div>
    @endfor
</div>
