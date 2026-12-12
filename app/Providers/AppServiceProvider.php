<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Bridge\Brevo\Transport\BrevoTransportFactory;
use Symfony\Component\Mailer\Transport\Dsn;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
        \Illuminate\Auth\Notifications\ResetPassword::toMailUsing(function (object $notifiable, string $token) {
    $url = url(route('password.reset', [
        'token' => $token,
        'email' => $notifiable->getEmailForPasswordReset(),
    ], false));

    return (new \Illuminate\Notifications\Messages\MailMessage)
        ->subject('Recuperar contraseña - LinguaCheck')
        ->greeting('¡Hola, ' . $notifiable->name . '!')
        ->line('Recibes este correo porque se solicitó restablecer la contraseña de tu cuenta.')
        ->action('Restablecer contraseña', $url)
        ->line('Este enlace caducará en 60 minutos.')
        ->salutation('Un saludo, el equipo de LinguaCheck');
    });
    Mail::extend('brevo', function (array $config = []) {
                return (new BrevoTransportFactory())->create(
                    new Dsn('brevo+api', 'default', config('services.brevo.key'))
                );
            });
    }
}