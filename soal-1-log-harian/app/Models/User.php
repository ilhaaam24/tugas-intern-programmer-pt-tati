<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    const ROLE_KEPALA_DINAS = 'kepala_dinas';
    const ROLE_KEPALA_BIDANG = 'kepala_bidang';
    const ROLE_STAFF = 'staff';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'jabatan',
        'atasan_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the supervisor (atasan) of this user
     */
    public function atasan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'atasan_id');
    }

    /**
     * Get all subordinates (bawahan) of this user
     */
    public function bawahan(): HasMany
    {
        return $this->hasMany(User::class, 'atasan_id');
    }

    /**
     * Get all daily logs owned by this user
     */
    public function logs(): HasMany
    {
        return $this->hasMany(DailyLog::class);
    }

    /**
     * Check if user has any subordinates
     */
    public function hasBawahan(): bool
    {
        return $this->bawahan()->exists();
    }

    /**
     * Get all subordinate IDs (including nested subordinates)
     */
    public function getAllBawahanIds(): array
    {
        $ids = [];
        foreach ($this->bawahan as $bawahan) {
            $ids[] = $bawahan->id;
            $ids = array_merge($ids, $bawahan->getAllBawahanIds());
        }
        return $ids;
    }

    /**
     * Get role label in Indonesian
     */
    public function getRoleLabel(): string
    {
        return match($this->role) {
            self::ROLE_KEPALA_DINAS => 'Kepala Dinas',
            self::ROLE_KEPALA_BIDANG => 'Kepala Bidang',
            self::ROLE_STAFF => 'Staff',
            default => 'Unknown',
        };
    }
}

