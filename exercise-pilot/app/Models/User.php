<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Campos habilitados para asignación masiva.
     * Incluimos 'role' y 'status' según las especificaciones del CMS.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',   // admin / editor
        'status', // activo / inactivo
    ];

    /**
     * Campos ocultos en las respuestas serializadas a JSON (Seguridad).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Conversión de tipos de datos nativos.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relación relacional: Un usuario (como autor) puede escribir muchos artículos[cite: 9, 28].
     */
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'user_id');
    }
}
