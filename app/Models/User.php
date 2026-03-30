<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable
{
    use HasFactory, Notifiable, HasUuids, SoftDeletes;
    /**
     * Los atributos que se pueden asignar masivamente.
     * Solo los campos necesarios (no el password ni campos internos).
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];
    /**
     * Atributos que nunca se serializan en JSON.
     * Protege contra exposición accidental de datos sensibles.
     */
    protected $hidden = [
        'password',
        'remember_token',
        'deleted_at',
    ];
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}