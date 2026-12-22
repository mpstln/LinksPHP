<x-guest-layout>
    <div class="mb-4 text-sm text-[var(--text-muted)]">
        Забыли пароль? Укажите ваш email, и мы отправим ссылку для создания нового пароля.
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-6">
            <a href="/" class="ui-link inline-flex items-center gap-1.5 text-sm">
                <x-icon name="arrow-left" />
                <span>На главную</span>
            </a>

            <x-primary-button>
                Отправить ссылку
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>