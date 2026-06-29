<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// 🔥 TAMBAHAN
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class User extends Authenticatable implements MustVerifyEmail
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'photo',
        'status',
        'cabang_id'
    
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function sendEmailVerificationNotification()
    {
        $this->notify(new class($this) extends VerifyEmail {
    
            protected $user;
    
            public function __construct($user)
            {
                $this->user = $user;
            }
    
            public function toMail($notifiable)
            {
                return (new MailMessage)
                    ->subject('Verifikasi Email Kamu')
                    ->greeting('Halo '.$this->user->name.' 👋')
                    ->line('Silakan klik tombol di bawah untuk verifikasi email.')
                    ->action(
                        'Verifikasi Email',
                        $this->verificationUrl($notifiable)
                    )
                    ->line(
                        'Jika kamu tidak merasa mendaftar, abaikan saja email ini.'
                    );
            }
        });
    }
    
    // LETAKKAN DI LUAR METHOD
    public function cabang()
    {
        return $this->belongsTo(Cabang::class);
    }
}