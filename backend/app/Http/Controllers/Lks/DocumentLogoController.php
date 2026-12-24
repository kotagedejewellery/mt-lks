<?php

namespace App\Http\Controllers\Lks;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Department;
use App\Models\DocumentLogo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Logo kiri (lembaga) dan kanan (mitra) pada kop PDF; berlaku langsung pada PDF berikutnya. */
class DocumentLogoController extends Controller
{
    public function show(Request $request, string $slot): StreamedResponse
    {
        $this->ensureAdmin($request);
        $logo = $this->logo($slot);
        abort_if($logo === null || ! Storage::disk('local')->exists($logo->path), 404);

        return Storage::disk('local')->response($logo->path, null, [
            'Cache-Control' => 'private, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function store(Request $request, string $slot): JsonResponse
    {
        $this->ensureAdmin($request);
        $this->ensureSlot($slot);
        $this->validateLogo($request);

        $logo = DocumentLogo::query()->firstOrNew(['slot' => $slot]);
        $previous = $logo->exists ? $logo->path : null;
        $logo->fill(['path' => $request->file('logo')->store('document-logos', 'local'), 'updated_by' => $request->user()->getKey()])->save();
        if ($previous !== null) {
            Storage::disk('local')->delete($previous);
        }
        $this->audit($request, $logo, 'document_logo.updated', $previous !== null, true);

        return response()->json(['data' => DocumentLogo::settings()]);
    }

    /** Menghapus logo unggahan sehingga kop PDF kembali memakai logo bawaan. */
    public function destroy(Request $request, string $slot): JsonResponse
    {
        $this->ensureAdmin($request);
        $this->ensureSlot($slot);
        $logo = $this->logo($slot);
        if ($logo !== null) {
            $logo->delete();
            Storage::disk('local')->delete($logo->path);
            $this->audit($request, $logo, 'document_logo.removed', true, false);
        }

        return response()->json(['data' => DocumentLogo::settings()]);
    }

    public function showDepartment(Request $request, Department $department): StreamedResponse
    {
        $this->ensureAdmin($request);
        $path = $department->partner_logo_path;
        abort_if($path === null || ! Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, null, [
            'Cache-Control' => 'private, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /** Logo mitra khusus brand; menggantikan logo mitra pusat hanya pada PDF individu peserta brand ini. */
    public function storeDepartment(Request $request, Department $department): JsonResponse
    {
        $this->ensureAdmin($request);
        $this->validateLogo($request);

        $previous = $department->partner_logo_path;
        $department->update(['partner_logo_path' => $request->file('logo')->store('document-logos', 'local')]);
        if ($previous !== null) {
            Storage::disk('local')->delete($previous);
        }
        $this->auditDepartment($request, $department, 'department.partner_logo_updated', $previous !== null);

        return response()->json(['data' => $this->departmentPayload($department)]);
    }

    /** Menghapus logo mitra khusus sehingga brand kembali mengikuti logo mitra pusat. */
    public function destroyDepartment(Request $request, Department $department): JsonResponse
    {
        $this->ensureAdmin($request);
        $previous = $department->partner_logo_path;
        if ($previous !== null) {
            $department->update(['partner_logo_path' => null]);
            Storage::disk('local')->delete($previous);
            $this->auditDepartment($request, $department, 'department.partner_logo_removed', true);
        }

        return response()->json(['data' => $this->departmentPayload($department)]);
    }

    /** @return array{custom: bool, url: string} */
    private function departmentPayload(Department $department): array
    {
        return DocumentLogo::departmentPartner($department->refresh(), collect(DocumentLogo::settings())->firstWhere('slot', 'partner')['url']);
    }

    private function auditDepartment(Request $request, Department $department, string $event, bool $hadCustom): void
    {
        AuditLog::create([
            'actor_user_id' => $request->user()->getKey(), 'event' => $event,
            'auditable_type' => $department->getMorphClass(), 'auditable_id' => $department->getKey(),
            'before_data' => ['custom_partner_logo' => $hadCustom], 'after_data' => ['custom_partner_logo' => $department->partner_logo_path !== null],
        ]);
    }

    private function validateLogo(Request $request): void
    {
        // Aturan sama dengan logo brand: PNG/JPG saja (SVG dapat membawa skrip), resolusi dibatasi demi memori dompdf.
        $request->validate(
            ['logo' => ['required', 'file', 'image', 'mimes:png,jpg,jpeg', 'max:1024', 'dimensions:max_width=3000,max_height=3000']],
            ['logo.dimensions' => 'Resolusi logo maksimal 3000 x 3000 piksel.'],
        );
    }

    private function logo(string $slot): ?DocumentLogo
    {
        return DocumentLogo::query()->where('slot', $slot)->first();
    }

    private function audit(Request $request, DocumentLogo $logo, string $event, bool $hadCustom, bool $hasCustom): void
    {
        AuditLog::create([
            'actor_user_id' => $request->user()->getKey(), 'event' => $event,
            'auditable_type' => $logo->getMorphClass(), 'auditable_id' => $logo->getKey(),
            'before_data' => ['slot' => $logo->slot, 'custom' => $hadCustom], 'after_data' => ['slot' => $logo->slot, 'custom' => $hasCustom],
        ]);
    }

    private function ensureSlot(string $slot): void
    {
        abort_unless(array_key_exists($slot, DocumentLogo::SLOTS), 404);
    }

    private function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()?->isAdmin(), 403);
    }
}
