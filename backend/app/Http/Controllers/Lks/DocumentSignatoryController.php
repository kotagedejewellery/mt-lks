<?php

namespace App\Http\Controllers\Lks;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Department;
use App\Models\DocumentLogo;
use App\Models\DocumentSignatory;
use App\Services\DocumentSignatories;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DocumentSignatoryController extends Controller
{
    public function __construct(private readonly DocumentSignatories $signatories) {}

    public function index(Request $request): JsonResponse
    {
        $this->ensureAdmin($request);
        $this->signatories->ensureCentral();
        $logos = DocumentLogo::settings();
        $centralPartnerUrl = collect($logos)->firstWhere('slot', 'partner')['url'];

        return response()->json([
            'data' => $this->signatories->central()
                ->map(fn (DocumentSignatory $signatory): array => $this->payload($signatory))
                ->values(),
            // Setiap brand menampilkan pejabat efektifnya: diatur khusus brand atau mengikuti pusat.
            'departments' => Department::query()->orderByDesc('is_active')->orderBy('name')->get()
                ->map(fn (Department $department): array => [
                    'id' => $department->getKey(),
                    'code' => $department->code,
                    'name' => $department->name,
                    'is_active' => $department->is_active,
                    'logo_url' => $department->logo_url,
                    'signatories' => $this->signatories->effective($department->getKey()),
                    // Logo mitra efektif brand: khusus brand atau mengikuti logo mitra pusat.
                    'partner_logo' => DocumentLogo::departmentPartner($department, $centralPartnerUrl),
                ])->values(),
            // Logo kop PDF (kiri dan kanan) dikelola pada halaman yang sama.
            'logos' => $logos,
        ]);
    }

    public function update(Request $request, DocumentSignatory $signatory): JsonResponse
    {
        $this->ensureAdmin($request);
        abort_unless($signatory->department_id === null && array_key_exists($signatory->role, DocumentSignatories::ROLES), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
        ]);

        DB::transaction(function () use ($request, $signatory, $data): void {
            $before = $signatory->only(['role', 'title', 'name']);
            $signatory->update([
                'name' => $data['name'],
                'updated_by' => $request->user()->getKey(),
            ]);
            AuditLog::create([
                'actor_user_id' => $request->user()->getKey(),
                'event' => 'document_signatory.updated',
                'auditable_type' => $signatory->getMorphClass(),
                'auditable_id' => $signatory->getKey(),
                'before_data' => $before,
                'after_data' => $signatory->only(['role', 'title', 'name']),
            ]);
        });

        return response()->json(['data' => $this->payload($signatory->refresh())]);
    }

    /** Mengatur jabatan dan nama pejabat khusus brand; berlaku pada periode yang diaktifkan berikutnya. */
    public function updateDepartment(Request $request, Department $department, string $role): JsonResponse
    {
        $this->ensureAdmin($request);
        abort_unless(array_key_exists($role, DocumentSignatories::ROLES), 404);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'name' => ['required', 'string', 'max:150'],
        ]);

        DB::transaction(function () use ($request, $department, $role, $data): void {
            $signatory = DocumentSignatory::query()->firstOrNew(['department_id' => $department->getKey(), 'role' => $role]);
            $before = $signatory->exists ? $signatory->only(['role', 'title', 'name']) : null;
            $signatory->fill(['title' => $data['title'], 'name' => $data['name'], 'updated_by' => $request->user()->getKey()])->save();
            AuditLog::create([
                'actor_user_id' => $request->user()->getKey(),
                'event' => 'document_signatory.department_updated',
                'auditable_type' => $department->getMorphClass(),
                'auditable_id' => $department->getKey(),
                'before_data' => $before,
                'after_data' => $signatory->only(['role', 'title', 'name']),
            ]);
        });

        return response()->json(['data' => $this->effectiveRole($department, $role)]);
    }

    /** Mengembalikan jabatan brand agar mengikuti pejabat pusat. */
    public function destroyDepartment(Request $request, Department $department, string $role): JsonResponse
    {
        $this->ensureAdmin($request);
        abort_unless(array_key_exists($role, DocumentSignatories::ROLES), 404);

        DB::transaction(function () use ($request, $department, $role): void {
            $signatory = DocumentSignatory::query()->where('department_id', $department->getKey())->where('role', $role)->first();
            if ($signatory === null) {
                return;
            }
            $before = $signatory->only(['role', 'title', 'name']);
            $signatory->delete();
            AuditLog::create([
                'actor_user_id' => $request->user()->getKey(),
                'event' => 'document_signatory.department_reset',
                'auditable_type' => $department->getMorphClass(),
                'auditable_id' => $department->getKey(),
                'before_data' => $before,
                'after_data' => ['role' => $role, 'source' => 'central'],
            ]);
        });

        return response()->json(['data' => $this->effectiveRole($department, $role)]);
    }

    /** @return array{role: string, title: string, name: string|null, source: string} */
    private function effectiveRole(Department $department, string $role): array
    {
        return collect($this->signatories->effective($department->getKey()))->firstWhere('role', $role);
    }

    /** @return array<string, mixed> */
    private function payload(DocumentSignatory $signatory): array
    {
        return [
            'id' => $signatory->getKey(),
            'role' => $signatory->role,
            'title' => $signatory->title,
            'name' => $signatory->name,
            'verification_configured' => filled($signatory->name),
            'updated_at' => $signatory->updated_at?->toIso8601String(),
        ];
    }

    private function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()?->isAdmin(), 403);
    }
}
