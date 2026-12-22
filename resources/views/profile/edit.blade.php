<x-app-layout>
    <div class="max-w-2xl space-y-6">
        <!-- 1. Данные профиля -->
        <section class="ui-card">
            <h2 class="text-base font-semibold">Данные профиля</h2>
            <p class="mt-1 text-sm text-[var(--text-muted)]">Обновите имя и адрес электронной почты.</p>

            <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                @csrf
            </form>

            <form method="post" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('patch')

                <div>
                    <x-input-label for="name" value="Имя" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required />
                    <x-input-error class="mt-1.5" :messages="$errors->get('name')" />
                </div>

                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required />
                    <x-input-error class="mt-1.5" :messages="$errors->get('email')" />

                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                        <div class="mt-2 text-sm text-amber-400">
                            Ваш email не подтвержден.
                            <button form="send-verification" class="underline hover:text-amber-300">
                                Отправить письмо повторно
                            </button>
                        </div>
                    @endif
                </div>

                <div class="flex items-center gap-4 pt-2">
                    <x-primary-button>Сохранить</x-primary-button>

                    @if (session('status') === 'profile-updated')
                        <span class="text-sm text-emerald-400">Сохранено.</span>
                    @endif
                </div>
            </form>
        </section>

        <!-- 2. Смена пароля -->
        <section class="ui-card">
            <h2 class="text-base font-semibold">Смена пароля</h2>
            <p class="mt-1 text-sm text-[var(--text-muted)]">Используйте надежный пароль для защиты аккаунта.</p>

            <form method="post" action="{{ route('password.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('put')

                <div>
                    <x-input-label for="current_password" value="Текущий пароль" />
                    <x-text-input id="current_password" name="current_password" type="password" class="mt-1 block w-full" />
                    <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="password" value="Новый пароль" />
                    <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" />
                    <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" value="Повторите новый пароль" />
                    <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" />
                    <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1.5" />
                </div>

                <div class="flex items-center gap-4 pt-2">
                    <x-primary-button>Обновить пароль</x-primary-button>

                    @if (session('status') === 'password-updated')
                        <span class="text-sm text-emerald-400">Пароль обновлен.</span>
                    @endif
                </div>
            </form>
        </section>

        <!-- 3. Удаление аккаунта -->
        <section class="ui-card border-red-900/40">
            <h2 class="text-base font-semibold text-red-400">Удаление аккаунта</h2>
            <p class="mt-1 text-sm text-[var(--text-muted)]">
                Все ваши ссылки и статистика переходов будут удалены безвозвратно.
            </p>

            <div class="mt-5">
                <button type="button" onclick="document.getElementById('delete-account-modal').showModal()" class="ui-btn-danger">
                    Удалить аккаунт
                </button>
            </div>

            <dialog id="delete-account-modal" onclick="if (event.target === this) this.close()" class="ui-modal">
                <form method="post" action="{{ route('profile.destroy') }}" class="space-y-4">
                    @csrf
                    @method('delete')

                    <h3 class="text-base font-semibold">Подтвердите удаление аккаунта</h3>
                    <p class="text-sm text-[var(--text-muted)]">
                        Введите текущий пароль для подтверждения.
                    </p>

                    <div>
                        <x-input-label for="delete_password" value="Пароль" />
                        <x-text-input id="delete_password" name="password" type="password" class="mt-1 block w-full" required />
                        <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1.5" />
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" onclick="document.getElementById('delete-account-modal').close()" class="ui-link px-3 py-2 text-xs font-semibold uppercase">
                            Отмена
                        </button>
                        <button type="submit" class="ui-btn-danger">
                            Удалить навсегда
                        </button>
                    </div>
                </form>
            </dialog>
        </section>
    </div>

    @if ($errors->userDeletion->isNotEmpty())
        <script>
            document.getElementById('delete-account-modal').showModal();
        </script>
    @endif
</x-app-layout>
