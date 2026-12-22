<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Пароль" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="ui-checkbox" name="remember">
                <span class="ms-2 text-sm text-[var(--text-muted)]">Запомнить меня</span>
            </label>

            @if (Route::has('password.request'))
            <a class="ui-link underline text-sm" href="{{ route('password.request') }}">
                Забыли пароль?
            </a>
            @endif
        </div>

        <div class="flex items-center justify-between mt-6 pt-4 border-t border-[var(--border-color)]">
            @if (Route::has('register'))
            <a class="ui-link text-sm" href="{{ route('register') }}">
                Нет аккаунта? <span class="underline">Регистрация</span>
            </a>
            @endif

            <x-primary-button>
                Войти
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>