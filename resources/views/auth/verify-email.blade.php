<x-guest-layout>
    <div class="mb-4 text-sm text-[var(--text-muted)]">
        Спасибо за регистрацию! Перед началом работы подтвердите ваш email, перейдя по ссылке из письма, которое мы только что отправили. Если письмо не пришло, мы можем отправить его повторно.
    </div>

    @if (session('status') == 'verification-link-sent')
    <div class="mb-4 font-medium text-sm text-emerald-400">
        Новая ссылка для подтверждения отправлена на ваш email.
    </div>
    @endif

    <div class="mt-6 flex items-center justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>
                Отправить повторно
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="ui-link underline text-sm">
                Выйти
            </button>
        </form>
    </div>
</x-guest-layout>