<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuarios';

    public const ROLE_MIEMBRO = 'miembro';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_SUPERVISOR = 'supervisor';

    protected $fillable = [
        'nombre',
        'apellido',
        'ci',
        'correo',
        'rol',
        'password',
        'deuda_monto',
        'deuda_vencimiento',
        'deuda_estado',
        'ultimo_promedio_experiencia',
        'logia',
        'valle',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'deuda_monto' => 'float',
        'deuda_vencimiento' => 'date',
        'ultimo_promedio_experiencia' => 'float',
    ];

    protected $appends = [
        'nombre_completo',
    ];

    public function setPasswordAttribute($value): void
    {
        if ($value === null) {
            $this->attributes['password'] = null;
            return;
        }

        if (is_string($value) && strlen($value) === 60 && str_starts_with($value, '$2y$')) {
            $this->attributes['password'] = $value;
            return;
        }

        $this->attributes['password'] = Hash::make($value);
    }

    public function experiencias(): HasMany
    {
        return $this->hasMany(Experiencia::class, 'user_id');
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim(sprintf('%s %s', $this->nombre ?? '', $this->apellido ?? ''));
    }

    public function tieneDeudaActiva(): bool
    {
        if ($this->deuda_estado === 'none' || $this->deuda_estado === 'pagada') {
            return false;
        }

        return (float) $this->deuda_monto > 0 && in_array($this->deuda_estado, ['pendiente', 'vencida'], true);
    }

    public function actualizarPromedioExperiencia(): void
    {
        $promedio = $this->experiencias()->avg('score');
        $this->ultimo_promedio_experiencia = $promedio !== null ? (float) $promedio : null;
        $this->save();
    }

    public function hasRole($roles): bool
    {
        $roles = is_array($roles) ? $roles : [$roles];
        return in_array($this->rol, $roles, true);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(self::ROLE_ADMIN);
    }

    public function isSupervisor(): bool
    {
        return $this->hasRole(self::ROLE_SUPERVISOR);
    }

    public function puedeAccederAgente(): bool
    {
        $rolesPermitidos = [
            self::ROLE_MIEMBRO,
            self::ROLE_SUPERVISOR,
            self::ROLE_ADMIN,
        ];

        return $this->hasRole($rolesPermitidos) && ! $this->tieneDeudaActiva();
    }

    public function scopeByRole(Builder $query, $roles): Builder
    {
        $roles = is_array($roles) ? $roles : [$roles];
        return $query->whereIn('rol', $roles);
    }

    public function scopeWithActiveDebt(Builder $query): Builder
    {
        return $query->whereIn('deuda_estado', ['pendiente', 'vencida'])
                     ->where('deuda_monto', '>', 0);
    }

    public function scopeByLogia(Builder $query, $logia): Builder
    {
        return $query->where('logia', $logia);
    }

    public function scopeByValle(Builder $query, $valle): Builder
    {
        return $query->where('valle', $valle);
    }
}