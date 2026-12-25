<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property list<array{department_id: string, final_passing_threshold: float, staff_passing_threshold: float, magang_passing_threshold: float|null}>|null $department_passing_thresholds
 */
class LksPeriod extends Model
{
    use HasUuids;

    protected $fillable = [
        'name', 'start_date', 'end_date', 'status', 'recording_enabled', 'target_proration_enabled', 'final_passing_threshold', 'staff_passing_threshold', 'magang_passing_threshold',
        'activated_at', 'closed_at', 'created_by', 'signatories_snapshot', 'department_signatories_snapshot', 'department_passing_thresholds',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'activated_at' => 'datetime',
            'closed_at' => 'datetime',
            'recording_enabled' => 'boolean',
            'target_proration_enabled' => 'boolean', 'weekly_target_capacity_enabled' => 'boolean',
            'final_passing_threshold' => 'decimal:2',
            'staff_passing_threshold' => 'decimal:2',
            'magang_passing_threshold' => 'decimal:2',
            'signatories_snapshot' => 'array',
            'department_signatories_snapshot' => 'array',
            'department_passing_thresholds' => 'array',
        ];
    }

    /**
     * Ambang tuntas yang berlaku untuk satu brand; brand tanpa ambang khusus memakai ambang periode.
     *
     * @return array{final_passing_threshold: float, staff_passing_threshold: float, magang_passing_threshold: float}
     */
    public function passingThresholdsFor(?string $departmentId): array
    {
        $override = collect($this->department_passing_thresholds ?? [])
            ->first(fn (array $row): bool => $departmentId !== null && $row['department_id'] === $departmentId);

        return [
            'final_passing_threshold' => (float) ($override['final_passing_threshold'] ?? $this->final_passing_threshold),
            'staff_passing_threshold' => (float) ($override['staff_passing_threshold'] ?? $this->staff_passing_threshold ?? 85),
            'magang_passing_threshold' => (float) ($override['magang_passing_threshold'] ?? $this->magang_passing_threshold ?? 75),
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** @return HasMany<PeriodActivity, $this> */
    public function periodActivities(): HasMany
    {
        return $this->hasMany(PeriodActivity::class, 'period_id');
    }

    /** @return HasMany<PeriodParticipantSnapshot, $this> */
    public function participants(): HasMany
    {
        return $this->hasMany(PeriodParticipantSnapshot::class, 'period_id');
    }

    /** @return HasMany<PeriodHolidaySnapshot, $this> */
    public function holidaySnapshots(): HasMany
    {
        return $this->hasMany(PeriodHolidaySnapshot::class, 'period_id');
    }
}
