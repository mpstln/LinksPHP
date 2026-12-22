<nav x-data="{ open: false }" class="app-nav">
    <div class="app-container">
        <div class="flex justify-between h-14">
            <div class="flex items-center gap-8">
                <a href="/" class="brand-logo">QUICK LINKS</a>

                <div class="hidden sm:flex items-center gap-6 text-sm">
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'font-medium' : 'ui-link' }}">
                        Мои ссылки
                    </a>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48" contentClasses="dropdown-panel">
                    <x-slot name="trigger">
                        <button class="ui-link inline-flex items-center gap-1.5 px-3 py-1.5 text-sm">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <a href="{{ route('profile.edit') }}" class="dropdown-item">Профиль</a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item ui-link">Выйти</button>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="flex items-center sm:hidden">
                <button @click="open = ! open" class="ui-link p-2">
                    <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-[var(--border-color)] px-4 py-3 space-y-2 text-sm">
        <a href="{{ route('dashboard') }}" class="block py-1">Мои ссылки</a>
        <a href="{{ route('profile.edit') }}" class="block py-1 ui-link">Профиль</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="block py-1 ui-link">Выйти</button>
        </form>
    </div>
</nav>
