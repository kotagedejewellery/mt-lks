<?php

namespace App\Services;

use App\Models\Department;
use App\Models\DocumentSignatory;
use App\Models\LksPeriod;
use Illuminate\Support\Collection;

/**
 * Menentukan pejabat dokumen yang berlaku. Pejabat pusat (department_id kosong) menandatangani dokumen lintas brand;
 * dokumen brand memakai jabatan yang diatur khusus untuk brand itu, dan jabatan yang tidak diatur mengikuti pusat.
 */
class DocumentSignatories
{
    /** Urutan jabatan menentukan label PDF: yang pertama "Disetujui oleh", berikutnya "Diketahui oleh". */
    public const ROLES = [
        'general_manager' => 'General Manager',
        'kabid_pengembangan_spiritual' => 'Kabid. Pengembangan Spiritual',
    ];

    public function ensureCentral(): void
    {
        foreach (self::ROLES as $role => $title) {
            DocumentSignatory::query()->whereNull('department_id')->firstOrCreate(['role' => $role, 'department_id' => null], ['title' => $title]);
        }
    }

    /** @return Collection<string, DocumentSignatory> pejabat pusat, diurutkan dan dikunci berdasarkan jabatan */
    public function central(): Collection
    {
        return $this->ordered(DocumentSignatory::query()->whereNull('department_id')->whereIn('role', array_keys(self::ROLES))->get());
    }

    /**
     * Pejabat efektif sebuah brand, dengan sumbernya ("department" atau "central").
     *
     * @return list<array{role: string, title: string, name: string|null, source: string}>
     */
    public function effective(?string $departmentId): array
    {
        $central = $this->central();
        $overrides = $departmentId === null ? collect() : DocumentSignatory::query()->where('department_id', $departmentId)->get()->keyBy('role');

        return collect(array_keys(self::ROLES))
            ->map(function (string $role) use ($central, $overrides): array {
                $signatory = $overrides->get($role);
                $source = $signatory === null ? 'central' : 'department';
                $signatory ??= $central->get($role);

                return ['role' => $role, 'title' => $signatory?->title ?? self::ROLES[$role], 'name' => $signatory?->name, 'source' => $source];
            })->all();
    }

    /** @return array<string, list<array{role: string, title: string, name: string|null}>> snapshot pejabat efektif setiap brand */
    public function snapshotByDepartment(): array
    {
        return Department::query()->pluck('id')
            ->mapWithKeys(fn (string $id): array => [$id => $this->withoutSource($this->effective($id))])
            ->all();
    }

    /**
     * Pejabat untuk dokumen sebuah periode. Periode yang sudah diaktifkan memakai snapshot-nya; periode lama tanpa
     * snapshot brand tetap memakai snapshot pusat. Periode draft menampilkan pejabat yang berlaku saat ini.
     *
     * @return list<array{role: string, title: string, name: string|null}>
     */
    public function forPeriod(LksPeriod $period, ?string $departmentId = null): array
    {
        $central = collect($period->signatories_snapshot ?? []);
        if ($central->isNotEmpty()) {
            $departmentSnapshot = $departmentId === null ? null : ($period->department_signatories_snapshot[$departmentId] ?? null);

            return array_values($departmentSnapshot ?? $central->all());
        }

        return $this->withoutSource($this->effective($departmentId));
    }

    /** @param  Collection<int, DocumentSignatory>  $signatories */
    private function ordered(Collection $signatories): Collection
    {
        return $signatories->sortBy(fn (DocumentSignatory $signatory): int => array_search($signatory->role, array_keys(self::ROLES), true))->keyBy('role');
    }

    /**
     * @param  list<array{role: string, title: string, name: string|null, source: string}>  $signatories
     * @return list<array{role: string, title: string, name: string|null}>
     */
    private function withoutSource(array $signatories): array
    {
        return array_map(fn (array $signatory): array => ['role' => $signatory['role'], 'title' => $signatory['title'], 'name' => $signatory['name']], $signatories);
    }
}
