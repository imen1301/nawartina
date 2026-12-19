<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
    use Notifiable;
    protected $fillable = ['name', 'email', 'password', 'role'];
    protected $hidden = ['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes', 'cart'];
    protected function casts(): array {
        return [
            'email_verified_at' => 'datetime', 'password' => 'hashed', 'cart' => 'array',
            'two_factor_secret' => 'encrypted', 'two_factor_recovery_codes' => 'encrypted:array',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function hasTwoFactor(): bool { return $this->two_factor_confirmed_at !== null && !empty($this->two_factor_secret); }
    public function orders() { return $this->hasMany(Order::class); }
}
