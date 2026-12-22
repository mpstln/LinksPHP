<x-app-layout>
    <div class="space-y-8">
        <section class="ui-card">
            <h1 class="text-lg font-semibold mb-4">Сократить ссылку</h1>

            @if (session('status'))
            <div class="ui-alert-success mb-4">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('links.store') }}" class="flex flex-col sm:flex-row gap-3">
                @csrf
                <div class="flex-1">
                    <x-text-input
                        type="url"
                        name="original_url"
                        placeholder="https://example.com"
                        class="w-full"
                        :value="old('original_url')"
                        required />
                    <x-input-error :messages="$errors->get('original_url')" class="mt-1.5" />
                </div>

                <x-primary-button class="sm:w-auto h-[42px]">
                    Сократить
                </x-primary-button>
            </form>
        </section>

        <section class="ui-card-flush">
            <div class="ui-card-header">
                <h2 class="text-base font-semibold">Мои ссылки</h2>
                <span class="text-xs text-[var(--text-muted)]">Всего: {{ $links->total() }}</span>
            </div>

            @if ($links->isEmpty())
            <div class="p-8 text-center text-sm text-[var(--text-muted)]">
                У вас пока нет сокращенных ссылок. Вставьте длинный URL выше, чтобы создать первую.
            </div>
            @else
            <div class="overflow-x-auto">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th>Короткая ссылка</th>
                            <th>Оригинал</th>
                            <th class="text-center">Клики</th>
                            <th class="text-center">QR-код</th>
                            <th class="text-right">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($links as $link)
                        @php $shortUrl = url('/' . $link->short_code); @endphp
                        <tr>
                            <td class="whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <a href="{{ $shortUrl }}" target="_blank" class="font-medium hover:underline">
                                        {{ $shortUrl }}
                                    </a>
                                    <button
                                        type="button"
                                        onclick="
                                            navigator.clipboard.writeText('{{ $shortUrl }}');
                                            this.querySelector('.icon-copy').classList.add('hidden');
                                            this.querySelector('.icon-check').classList.remove('hidden');
                                            setTimeout(() => {
                                                this.querySelector('.icon-copy').classList.remove('hidden');
                                                this.querySelector('.icon-check').classList.add('hidden');
                                            }, 1200);
                                        "
                                        title="Копировать ссылку"
                                        class="btn-copy">
                                        <span class="icon-copy"><x-icon name="copy" class="w-3.5 h-3.5" /></span>
                                        <span class="icon-check hidden text-emerald-400"><x-icon name="check" class="w-3.5 h-3.5" /></span>
                                    </button>
                                </div>
                                <div class="text-xs text-[var(--text-subtle)] mt-1">
                                    {{ $link->created_at->format('d.m.Y H:i') }}
                                </div>
                            </td>

                            <td class="max-w-xs truncate text-[var(--text-muted)]" title="{{ $link->original_url }}">
                                {{ $link->original_url }}
                            </td>

                            <td class="text-center font-semibold">
                                {{ $link->clicks_count }}
                            </td>

                            <td class="text-center">
                                <div class="inline-flex flex-col items-center gap-1">
                                    <div class="qr-box">
                                        <img src="{{ route('links.qr', $link->short_code) }}" alt="QR" class="w-14 h-14">
                                    </div>
                                    <a href="{{ route('links.qr', $link->short_code) }}" download="qr-{{ $link->short_code }}.svg" class="ui-link text-xs underline">
                                        SVG
                                    </a>
                                </div>
                            </td>

                            <td class="text-right whitespace-nowrap space-x-3">
                                <a href="{{ route('links.stats', $link) }}" class="text-xs font-medium hover:underline">
                                    Статистика
                                </a>

                                <form method="POST" action="{{ route('links.destroy', $link) }}" class="inline" onsubmit="return confirm('Удалить эту ссылку?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-red-400 hover:text-red-300 transition">
                                        Удалить
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($links->hasPages())
            <div class="px-6 py-4 border-t border-[var(--border-color)]">
                {{ $links->links() }}
            </div>
            @endif
            @endif
        </section>
    </div>
</x-app-layout>