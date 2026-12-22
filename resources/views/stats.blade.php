<x-app-layout>
    <div class="space-y-6">
        <div>
            <a href="{{ route('dashboard') }}" class="ui-link inline-flex items-center gap-1.5 text-sm">
                <x-icon name="arrow-left" />
                <span>Назад к списку ссылок</span>
            </a>
        </div>

        <section class="ui-card flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1 min-w-0 flex-1">
                <div class="flex items-center gap-3">
                    <a href="{{ url('/' . $link->short_code) }}" target="_blank" class="text-lg font-semibold hover:underline">
                        {{ url('/' . $link->short_code) }}
                    </a>
                    <span class="text-xs text-[var(--text-subtle)]">от {{ $link->created_at->format('d.m.Y H:i') }}</span>
                </div>
                <p class="text-sm text-[var(--text-muted)] truncate" title="{{ $link->original_url }}">
                    {{ $link->original_url }}
                </p>
            </div>

            <div class="flex items-center gap-4 shrink-0">
                <div class="text-right">
                    <div class="text-2xl font-bold">{{ $link->clicks_count }}</div>
                    <div class="text-xs text-[var(--text-muted)]">всего кликов</div>
                </div>
                <div class="qr-box">
                    <img src="{{ route('links.qr', $link->short_code) }}" alt="QR" class="w-12 h-12">
                </div>
            </div>
        </section>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <section class="ui-card">
                <h2 class="ui-section-title">Переходы по дням</h2>
                @if ($clicksByDay->isEmpty())
                <p class="text-sm text-[var(--text-subtle)]">Переходов пока не было.</p>
                @else
                <div class="divide-y divide-[var(--border-color)] text-sm">
                    @foreach ($clicksByDay as $row)
                    <div class="py-2 flex justify-between">
                        <span class="text-[var(--text-muted)]">{{ \Carbon\Carbon::parse($row->date)->format('d.m.Y') }}</span>
                        <span class="font-medium">{{ $row->count }}</span>
                    </div>
                    @endforeach
                </div>
                @endif
            </section>

            <section class="ui-card">
                <h2 class="ui-section-title">Источники (Referer)</h2>
                @if ($topReferers->isEmpty())
                <p class="text-sm text-[var(--text-subtle)]">Данных пока нет.</p>
                @else
                <div class="divide-y divide-[var(--border-color)] text-sm">
                    @foreach ($topReferers as $row)
                    <div class="py-2 flex justify-between gap-4">
                        <span class="text-[var(--text-muted)] truncate" title="{{ $row->source }}">{{ $row->source }}</span>
                        <span class="font-medium shrink-0">{{ $row->count }}</span>
                    </div>
                    @endforeach
                </div>
                @endif
            </section>

            <section class="ui-card">
                <h2 class="ui-section-title">Браузеры</h2>
                @if ($browsers->isEmpty())
                <p class="text-sm text-[var(--text-subtle)]">Данных пока нет.</p>
                @else
                <div class="divide-y divide-[var(--border-color)] text-sm">
                    @foreach ($browsers as $browser => $count)
                    <div class="py-2 flex justify-between">
                        <span class="text-[var(--text-muted)]">{{ $browser }}</span>
                        <span class="font-medium">{{ $count }}</span>
                    </div>
                    @endforeach
                </div>
                @endif
            </section>

            <section class="ui-card">
                <h2 class="ui-section-title">Операционные системы</h2>
                @if ($platforms->isEmpty())
                <p class="text-sm text-[var(--text-subtle)]">Данных пока нет.</p>
                @else
                <div class="divide-y divide-[var(--border-color)] text-sm">
                    @foreach ($platforms as $platform => $count)
                    <div class="py-2 flex justify-between">
                        <span class="text-[var(--text-muted)]">{{ $platform }}</span>
                        <span class="font-medium">{{ $count }}</span>
                    </div>
                    @endforeach
                </div>
                @endif
            </section>
        </div>

        <section class="ui-card-flush">
            <div class="ui-card-header">
                <h2 class="ui-section-title !mb-0">Последние 20 переходов</h2>
            </div>

            @if ($recentClicks->isEmpty())
            <div class="p-6 text-sm text-[var(--text-subtle)]">Переходов пока не было.</div>
            @else
            <div class="overflow-x-auto">
                <table class="ui-table">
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
                            <td class="whitespace-nowrap text-[var(--text-muted)]">
                                {{ $click->created_at->format('d.m.Y H:i:s') }}
                            </td>
                            <td class="font-mono text-xs">{{ $click->ip_address }}</td>
                            <td title="{{ $click->user_agent }}">
                                {{ $click->browser }} <span class="text-[var(--text-subtle)]">({{ $click->platform }})</span>
                            </td>
                            <td class="text-[var(--text-muted)] max-w-xs truncate">
                                {{ $click->referer ?? 'Прямой переход' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </section>

        <section x-data="clicksChart(@js($chartData))" class="ui-card">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                <h2 class="ui-section-title !mb-0">График переходов</h2>

                <div class="chart-tabs self-start">
                    <button type="button" @click="switchTab('30d')" :class="tab === '30d' ? 'chart-tab active' : 'chart-tab'">
                        За 30 дней
                    </button>
                    <button type="button" @click="switchTab('6m')" :class="tab === '6m' ? 'chart-tab active' : 'chart-tab'">
                        За 6 месяцев
                    </button>
                    <button type="button" @click="switchTab('5y')" :class="tab === '5y' ? 'chart-tab active' : 'chart-tab'">
                        За 5 лет
                    </button>
                </div>
            </div>

            <div class="chart-canvas-box">
                <canvas x-ref="canvas"></canvas>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('clicksChart', (datasets) => {
                let chartInstance = null;

                return {
                    tab: '30d',

                    init() {
                        const ctx = this.$refs.canvas.getContext('2d');
                        const gradient = ctx.createLinearGradient(0, 0, 0, 260);
                        gradient.addColorStop(0, 'rgba(59, 130, 246, 0.35)');
                        gradient.addColorStop(1, 'rgba(59, 130, 246, 0.0)');

                        chartInstance = new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: [...datasets[this.tab].labels],
                                datasets: [{
                                    label: 'Переходы',
                                    data: [...datasets[this.tab].values],
                                    borderColor: '#3b82f6',
                                    backgroundColor: gradient,
                                    borderWidth: 2,
                                    pointBackgroundColor: '#3b82f6',
                                    pointBorderColor: '#EDEDEC',
                                    pointBorderWidth: 1.5,
                                    pointRadius: 4,
                                    pointHoverRadius: 6,
                                    pointHitRadius: 12,
                                    fill: true,
                                    tension: 0.25
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                interaction: {
                                    mode: 'index',
                                    intersect: false,
                                },
                                plugins: {
                                    legend: {
                                        display: false
                                    },
                                    tooltip: {
                                        backgroundColor: '#161615',
                                        titleColor: '#A1A09A',
                                        bodyColor: '#EDEDEC',
                                        borderColor: '#2e2e2a',
                                        borderWidth: 1,
                                        padding: 10,
                                        displayColors: false,
                                        callbacks: {
                                            label: (context) => 'Переходов: ' + context.parsed.y
                                        }
                                    }
                                },
                                scales: {
                                    x: {
                                        grid: {
                                            color: 'rgba(255, 255, 255, 0.05)'
                                        },
                                        ticks: {
                                            color: '#A1A09A',
                                            font: {
                                                size: 11
                                            }
                                        }
                                    },
                                    y: {
                                        beginAtZero: true,
                                        grace: '10%',
                                        grid: {
                                            color: 'rgba(255, 255, 255, 0.05)'
                                        },
                                        ticks: {
                                            color: '#A1A09A',
                                            precision: 0,
                                            font: {
                                                size: 11
                                            }
                                        }
                                    }
                                }
                            }
                        });
                    },

                    switchTab(newTab) {
                        this.tab = newTab;
                        if (!chartInstance) return;

                        chartInstance.data.labels = [...datasets[newTab].labels];
                        chartInstance.data.datasets[0].data = [...datasets[newTab].values];
                        chartInstance.update();
                    }
                };
            });
        });
    </script>
</x-app-layout>