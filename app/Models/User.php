<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\{Companies, Profile};

/**
 * @property mixed $ip_address
 * @property mixed $group_id
 * @property mixed $status
 * @property mixed $company_id
 * @method static findOrFail($id)
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'group_id',
        'dob',
        'avatar',
        'status',
        'phone',
        'first_name',
        'last_name',
        'ip_address',
        'company_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->avatar)
            ? asset('storage/' . $this->avatar)
            : asset('placeholder.svg');
    }

    public function isActive(): bool
    {
        return in_array(strtolower((string) $this->status), ['1', 'active'], true);
    }

    public function groups(): BelongsTo
    {
        return $this->belongsTo(Groups::class, 'group_id');

    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }
    public function company(): BelongsTo
    {
        return $this->belongsTo(Companies::class);
    }

    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

}
