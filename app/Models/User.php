<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function corrections()
    {
        return $this->hasMany(Correction::class);
    }
    public function sendPasswordResetNotification($token): void
{
    $url = url(route('password.reset', [
        'token' => $token,
        'email' => $this->getEmailForPasswordReset(),
    ], false));

    $mail = (new MailMessage)
        ->subject('Recuperar contraseña - LinguaCheck')
        ->greeting('¡Hola, ' . $this->name . '!')
        ->line('Has recibido este correo porque se solicitó un restablecimiento de contraseña para tu cuenta en LinguaCheck.')
        ->action('Restablecer contraseña', $url)
        ->line('Este enlace caducará en 60 minutos.')
        ->line('Si no solicitaste este cambio, puedes ignorar este mensaje.');

    $notification = new ResetPassword($token);
    \Illuminate\Support\Facades\Mail::to($this->email)->send(
        new class($mail) extends \Illuminate\Mail\Mailable {
            public function __construct(private MailMessage $mailMessage) {}
            public function build()
            {
                return $this->subject($this->mailMessage->subject)
                    ->html((string) $this->mailMessage->render());
            }
        }
    );
}
}
