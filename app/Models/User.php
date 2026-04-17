<?php
// ── User Model ────────────────────────────────────────────────────
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    private const ROLE_PERMISSIONS = [
        'admin' => [
            'view_all_pets',
            'manage_pets',
            'view_all_appointments',
            'manage_appointments',
            'update_appointment_status',
            'view_reports',
            'generate_reports',
        ],
        'staff' => [
            'view_all_pets',
            'view_all_appointments',
            'manage_appointments',
            'update_appointment_status',
        ],
        'customer' => [
            'manage_own_pets',
            'manage_own_appointments',
        ],
    ];

    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    public function isAdmin(): bool    { return $this->role === 'admin'; }
    public function isStaff(): bool    { return $this->role === 'staff'; }
    public function isCustomer(): bool { return $this->role === 'customer'; }

    public function permissions(): array
    {
        return self::ROLE_PERMISSIONS[$this->role] ?? [];
    }

    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions(), true);
    }

    public function pets()                { return $this->hasMany(Pet::class); }
    public function appointments()        { return $this->hasMany(Appointment::class); }
    public function assignedAppointments(){ return $this->hasMany(Appointment::class, 'staff_id'); }
}
