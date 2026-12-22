<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Quick Links') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/css/welcome.css'])
</head>

<body>

    <x-marquee-bg />

    <main class="hero-content">
        <h1 class="hero-title">QUICK LINKS</h1>

        @auth
        <a href="{{ route('dashboard') }}" class="btn-enter">Войти</a>
        @else
        <button type="button" onclick="document.getElementById('auth-modal').showModal()" class="btn-enter">
            Войти
        </button>
        @endauth
    </main>

    @guest
    @php $isReg = old('_tab') === 'register'; @endphp

    <dialog id="auth-modal" class="auth-modal" onclick="if (event.target === this) this.close()" data-errors="{{ $errors->any() ? '1' : '0' }}" data-register="{{ $isReg ? '1' : '0' }}">
        <div class="flex justify-between items-center pb-3 mb-5 border-b border-[var(--border-color)] text-sm">
            <div class="flex gap-4">
                <button type="button" id="tab-login" onclick="switchTab('login')" class="font-medium">Вход</button>
                <button type="button" id="tab-register" onclick="switchTab('register')" class="ui-link">Регистрация</button>
            </div>
            <button type="button" onclick="document.getElementById('auth-modal').close()" aria-label="Закрыть" class="ui-link p-1">
                <x-icon name="close" />
            </button>
        </div>

        <!-- Форма входа -->
        <form id="form-login" method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <x-input-label for="login_email" value="Email" />
                <x-text-input id="login_email" class="block mt-1 w-full" type="email" name="email" :value="!$isReg ? old('email') : ''" required />
                @if (!$isReg)
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
                @endif
            </div>

            <div>
                <x-input-label for="login_password" value="Пароль" />
                <x-text-input id="login_password" class="block mt-1 w-full" type="password" name="password" required />
                @if (!$isReg)
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
                @endif
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="inline-flex items-center text-[var(--text-muted)] cursor-pointer">
                    <input type="checkbox" name="remember" class="ui-checkbox">
                    <span class="ms-2">Запомнить</span>
                </label>
                <a href="{{ route('password.request') }}" class="ui-link underline">Забыли пароль?</a>
            </div>

            <div class="pt-2">
                <x-primary-button class="w-full">Войти</x-primary-button>
            </div>
        </form>

        <!-- Форма регистрации -->
        <form id="form-register" method="POST" action="{{ route('register') }}" class="space-y-4 hidden">
            @csrf
            <input type="hidden" name="_tab" value="register">

            <div>
                <x-input-label for="reg_name" value="Имя" />
                <x-text-input id="reg_name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required />
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="reg_email" value="Email" />
                <x-text-input id="reg_email" class="block mt-1 w-full" type="email" name="email" :value="$isReg ? old('email') : ''" required />
                @if ($isReg)
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
                @endif
            </div>

            <div>
                <x-input-label for="reg_password" value="Пароль" />
                <x-text-input id="reg_password" class="block mt-1 w-full" type="password" name="password" required />
                @if ($isReg)
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
                @endif
            </div>

            <div>
                <x-input-label for="reg_password_confirmation" value="Повторите пароль" />
                <x-text-input id="reg_password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
            </div>

            <div class="pt-2">
                <x-primary-button class="w-full">Создать аккаунт</x-primary-button>
            </div>
        </form>
    </dialog>

    <script>
        function switchTab(tab) {
            const isLogin = tab === 'login';
            document.getElementById('form-login').classList.toggle('hidden', !isLogin);
            document.getElementById('form-register').classList.toggle('hidden', isLogin);
            document.getElementById('tab-login').className = isLogin ? 'font-medium' : 'ui-link';
            document.getElementById('tab-register').className = !isLogin ? 'font-medium' : 'ui-link';
        }

        const authModal = document.getElementById('auth-modal');

        if (authModal.dataset.errors === '1') {
            authModal.showModal();
            if (authModal.dataset.register === '1') {
                switchTab('register');
            }
        }
    </script>
    @endguest

</body>

</html>