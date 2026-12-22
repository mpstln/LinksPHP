<x-guest-layout>
    <div class="mb-4 text-sm text-[var(--text-muted)]">
        Это защищенная область приложения. Пожалуйста, подтвердите ваш пароль перед продолжением.
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div>
            <x-input-label for="password" value="Пароль" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex justify-end mt-6">
            <x-primary-button>
                Подтвердить
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>