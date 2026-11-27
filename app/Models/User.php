<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['id', 'name', 'email', 'password', 'google_id', 'city', 'xp', 'streak', 'last_login_date', 'role', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasUuids, Notifiable;

    protected $keyType = 'string';

    public $incrementing = false;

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

    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    public function tracker()
    {
        return $this->hasOne(Tracker::class);
    }

    public function getXpTotalAttribute(): int
    {
        return $this->attributes['xp'] ?? $this->attributes['xp_total'] ?? 0;
    }

    public function getStreakCountAttribute(): int
    {
        return $this->attributes['streak'] ?? $this->attributes['streak_count'] ?? 0;
    }

    public function getLevelAttribute(): int
    {
        $xp = $this->xp_total;
        if ($xp >= 2000) {
            return 10;
        }
        if ($xp >= 1500) {
            return 9;
        }
        if ($xp >= 1200) {
            return 8;
        }
        if ($xp >= 900) {
            return 7;
        }
        if ($xp >= 700) {
            return 6;
        }
        if ($xp >= 500) {
            return 5;
        }
        if ($xp >= 350) {
            return 4;
        }
        if ($xp >= 200) {
            return 3;
        }
        if ($xp >= 80) {
            return 2;
        }

        return 1;
    }

    public function getLevelNameAttribute(): string
    {
        return match ($this->level) {
            1 => 'Pemula (Thalibul Ilmi)',
            2 => 'Penuntut Ilmu',
            3 => 'Penghafal Muda',
            4 => 'Pembaca Fasih',
            5 => 'Ahli Tajwid',
            6 => 'Mufradat Master',
            7 => 'Penghafal Juz Amma',
            8 => 'Duta Quran',
            9 => 'Cendekiawan Muslim',
            10 => 'Master Quran & Tajwid',
            default => 'Pemula',
        };
    }

    public function getNextLevelXpAttribute(): int
    {
        return match ($this->level) {
            1 => 80,
            2 => 200,
            3 => 350,
            4 => 500,
            5 => 700,
            6 => 900,
            7 => 1200,
            8 => 1500,
            9 => 2000,
            10 => 2000, // Max level
            default => 80,
        };
    }

    public function getLevelProgressPercentAttribute(): int
    {
        $xp = $this->xp_total;
        $next = $this->next_level_xp;
        $prev = match ($this->level) {
            1 => 0,
            2 => 80,
            3 => 200,
            4 => 350,
            5 => 500,
            6 => 700,
            7 => 900,
            8 => 1200,
            9 => 1500,
            10 => 2000,
            default => 0,
        };

        $range = max(1, $next - $prev);
        $current = max(0, $xp - $prev);

        return (int) min(100, round(($current / $range) * 100));
    }
}
