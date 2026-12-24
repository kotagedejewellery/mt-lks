<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Logo kop PDF yang dapat diganti Admin. Slot tanpa unggahan memakai file bawaan di public/brand.
 */
class DocumentLogo extends Model
{
    use HasUuids;

    /** @var array<string, array{label: string, placement: string, default: string}> */
    public const SLOTS = [
        'institution' => ['label' => 'Logo lembaga', 'placement' => 'Kiri kop PDF individu dan semua rekap PDF.', 'default' => 'brand/yayasan-riyadhul-jannah.png'],
        'partner' => ['label' => 'Logo mitra', 'placement' => 'Kanan kop PDF individu.', 'default' => 'brand/kotagede-jewellery.png'],
    ];

    protected $fillable = ['slot', 'path', 'updated_by'];

    /** Path file absolut untuk dompdf: logo unggahan terbaru, atau file bawaan bila belum ada. */
    public static function pdfPath(string $slot): ?string
    {
        $uploaded = static::query()->where('slot', $slot)->value('path');
        if ($uploaded !== null && Storage::disk('local')->exists($uploaded)) {
            return Storage::disk('local')->path($uploaded);
        }
        $default = public_path(self::SLOTS[$slot]['default']);

        return is_file($default) ? $default : null;
    }

    /** Logo mitra untuk PDF individu brand: logo khusus brand bila ada, selain itu logo mitra pusat. */
    public static function partnerPdfPath(?string $departmentId): ?string
    {
        $path = $departmentId === null || ! Str::isUuid($departmentId) ? null : Department::query()->whereKey($departmentId)->value('partner_logo_path');
        if ($path !== null && Storage::disk('local')->exists($path)) {
            return Storage::disk('local')->path($path);
        }

        return static::pdfPath('partner');
    }

    /** @return array{custom: bool, url: string} */
    public static function departmentPartner(Department $department, string $centralUrl): array
    {
        $path = $department->partner_logo_path;

        return [
            'custom' => $path !== null,
            'url' => $path === null ? $centralUrl : route('api.lks.admin.departments.partner-logo.show', ['department' => $department->getKey(), 'v' => substr(sha1($path), 0, 10)]),
        ];
    }

    /** @return array<int, array{slot: string, label: string, placement: string, custom: bool, url: string}> */
    public static function settings(): array
    {
        $uploaded = static::query()->pluck('path', 'slot');

        return collect(self::SLOTS)->map(function (array $config, string $slot) use ($uploaded): array {
            $path = $uploaded[$slot] ?? null;

            return [
                'slot' => $slot,
                'label' => $config['label'],
                'placement' => $config['placement'],
                'custom' => $path !== null,
                // Versi path memecah cache browser saat logo diganti.
                'url' => $path === null ? asset($config['default']) : route('api.lks.admin.document-logos.show', ['slot' => $slot, 'v' => substr(sha1($path), 0, 10)]),
            ];
        })->values()->all();
    }
}
