<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use HasUuids;

    protected $fillable = ['code', 'name', 'is_active', 'logo_path', 'partner_logo_path'];

    protected $hidden = ['logo_path', 'partner_logo_path'];

    protected $appends = ['logo_url'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    /** URL logo yang hanya dapat diakses pengguna yang sudah login; versi path memecah cache saat logo diganti. */
    protected function logoUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            $path = $this->attributes['logo_path'] ?? null;

            return $path === null ? null : route('api.lks.departments.logo', ['department' => $this->getKey(), 'v' => substr(sha1($path), 0, 10)]);
        });
    }

    /** @return HasMany<Team, $this> */
    public function teams(): HasMany
    {
        return $this->hasMany(Team::class);
    }

    /** @return HasMany<SantriProfile, $this> */
    public function santriProfiles(): HasMany
    {
        return $this->hasMany(SantriProfile::class);
    }
}
