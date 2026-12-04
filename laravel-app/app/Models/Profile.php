<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'full_name',
        'initials',
        'headline',
        'role_tags',
        'bio',
        'education_summary',
        'avatar_path',
        'cv_path',
        'cv_original_name',
        'cv_updated_at',
        'email',
        'github_url',
        'whatsapp_number',
        'is_available_for_roles',
    ];

    protected function casts(): array
    {
        return [
            'cv_updated_at' => 'datetime',
            'is_available_for_roles' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getAvatarUrlAttribute(): ?string
    {
        if (! $this->avatar_path) {
            return null;
        }

        if (str_starts_with($this->avatar_path, 'http://') || str_starts_with($this->avatar_path, 'https://')) {
            return $this->avatar_path;
        }

        return Storage::disk('public')->url($this->avatar_path);
    }

    public function getHasCvAttribute(): bool
    {
        return ! empty($this->cv_path) && Storage::disk('public')->exists($this->cv_path);
    }

    public function getGithubDisplayAttribute(): string
    {
        if (! $this->github_url) {
            return '';
        }

        return preg_replace('#^https?://(www\.)?#', '', rtrim($this->github_url, '/')) ?? $this->github_url;
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        if (! $this->whatsapp_number) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $this->whatsapp_number);

        return $digits ? "https://wa.me/{$digits}" : null;
    }
}
