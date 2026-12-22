<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\MessageConverter;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Mail::extend('gas', function () {
            return new class extends AbstractTransport {
                protected function doSend(SentMessage $message): void
                {
                    $email = MessageConverter::toEmail($message->getOriginalMessage());

                    Http::post(config('services.gas.url'), [
                        'token' => config('services.gas.token'),
                        'to' => $email->getTo()[0]->getAddress(),
                        'subject' => $email->getSubject(),
                        'html' => $email->getHtmlBody(),
                    ]);
                }

                public function __toString(): string
                {
                    return 'gas';
                }
            };
        });

        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            return (new MailMessage)
                ->subject('Подтверждение регистрации — Quick Links')
                ->greeting('Здравствуйте!')
                ->line('Нажмите на кнопку ниже, чтобы подтвердить ваш адрес электронной почты.')
                ->action('Подтвердить Email', $url)
                ->line('Если вы не регистрировались в сервисе, просто проигнорируйте это письмо.')
                ->salutation('С уважением, команда Quick Links');
        });

        ResetPassword::toMailUsing(function (object $notifiable, string $token) {
            $url = url(route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));

            return (new MailMessage)
                ->subject('Сброс пароля — Quick Links')
                ->greeting('Здравствуйте!')
                ->line('Вы получили это письмо, потому что мы получили запрос на сброс пароля для вашей учетной записи.')
                ->action('Сбросить пароль', $url)
                ->line('Ссылка для сброса пароля истечет через 60 минут.')
                ->line('Если вы не запрашивали сброс пароля, никаких действий не требуется.')
                ->salutation('С уважением, команда Quick Links');
        });
    }
}
