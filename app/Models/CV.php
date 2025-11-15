<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CV extends Model
{
    use HasFactory;

    protected $table = 'cvs';

    protected $fillable = [
        'user_id', 'first_name', 'last_name', 'email', 'phone',
        'address', 'photo', 'about', 'theme', 'is_default'
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function experiences(): HasMany
    {
        return $this->hasMany(Experience::class, 'cv_id', 'id')->orderBy('order');
    }

    public function education(): HasMany
    {
        return $this->hasMany(Education::class, 'cv_id', 'id')->orderBy('order');
    }

    public function skills(): HasMany
    {
        return $this->hasMany(Skill::class, 'cv_id', 'id')->orderBy('order');
    }

    public function socialLinks(): HasMany
    {
        return $this->hasMany(SocialLink::class, 'cv_id', 'id')->orderBy('order');
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
