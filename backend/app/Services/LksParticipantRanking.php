<?php

namespace App\Services;

use Illuminate\Support\Collection;

class LksParticipantRanking
{
    /**
     * @param  Collection<int, array{name: string, level: string, gender: string, final_percentage: float}>  $scores
     * @return array{ikhwan: array{participant_count: int, highest: list<array<string, mixed>>, lowest: list<array<string, mixed>>}, akhwat: array{participant_count: int, highest: list<array<string, mixed>>, lowest: list<array<string, mixed>>}}
     */
    public function forScores(Collection $scores): array
    {
        $staff = $scores->where('level', 'staff');

        return collect(['ikhwan', 'akhwat'])->mapWithKeys(function (string $gender) use ($staff): array {
            $ranked = $staff
                ->where('gender', $gender)
                ->sort(function (array $left, array $right): int {
                    $percentage = $right['final_percentage'] <=> $left['final_percentage'];

                    return $percentage ?: strnatcasecmp($left['name'], $right['name']);
                })
                ->values();
            $highest = $ranked->take(3)->values();

            return [$gender => [
                'participant_count' => $ranked->count(),
                'highest' => $highest->all(),
                'lowest' => $ranked->slice(max($highest->count(), $ranked->count() - 3))->reverse()->values()->all(),
            ]];
        })->all();
    }

    /**
     * Peringkat Mentee dihitung di dalam setiap brand karena tiap brand memiliki aktivitas dan ambang sendiri.
     *
     * @param  Collection<int, array{name: string, level: string, gender: string, final_percentage: float, department_id?: string|null, department?: string|null}>  $scores
     * @return list<array{department_id: string|null, department: string|null, rankings: array<string, mixed>}>
     */
    public function byDepartment(Collection $scores): array
    {
        return array_values($scores
            ->where('level', 'staff')
            ->groupBy(fn (array $score): string => (string) ($score['department_id'] ?? ''))
            ->map(fn (Collection $departmentScores): array => [
                'department_id' => $departmentScores->first()['department_id'] ?? null,
                'department' => $departmentScores->first()['department'] ?? null,
                'rankings' => $this->forScores($departmentScores),
            ])
            ->sortBy(fn (array $group): string => $group['department'] ?? "\u{10FFFF}", SORT_NATURAL | SORT_FLAG_CASE)
            ->all());
    }

    /**
     * Kelompok peringkat untuk dokumen: satu kelompok tanpa judul brand bila peserta hanya dari satu brand,
     * sehingga dokumen periode satu brand tetap sama seperti sebelumnya.
     *
     * @param  Collection<int, array{name: string, level: string, gender: string, final_percentage: float, department_id?: string|null, department?: string|null}>  $scores
     * @return list<array{department_id: string|null, department: string|null, rankings: array<string, mixed>}>
     */
    public function reportGroups(Collection $scores): array
    {
        $groups = $this->byDepartment($scores);

        return count($groups) > 1
            ? $groups
            : [['department_id' => null, 'department' => null, 'rankings' => $this->forScores($scores)]];
    }

    /**
     * Nilai peringkat untuk sidik jari verifikasi; bentuk lama dipertahankan untuk dokumen satu brand.
     *
     * @param  list<array{department_id: string|null, department: string|null, rankings: array<string, mixed>}>  $groups
     * @return array<int|string, mixed>
     */
    public function fingerprint(array $groups): array
    {
        return count($groups) === 1 && $groups[0]['department'] === null ? $groups[0]['rankings'] : $groups;
    }
}
