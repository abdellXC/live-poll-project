<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function gameSessions()
    {
        return $this->hasMany(GameSession::class);
    }

    public function totalScore(): int
    {
        return $this->gameSessions()->sum('score');
    }

    public function gamesPlayed(): int
    {
        return $this->gameSessions()->count();
    }

    public function bestScore(): int
    {
        return $this->gameSessions()->max('score') ?? 0;
    }
}
