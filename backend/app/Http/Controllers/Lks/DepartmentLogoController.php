<?php

namespace App\Http\Controllers\Lks;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Department;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DepartmentLogoController extends Controller
{
    public function show(Department $department): StreamedResponse
    {
        abort_if($department->logo_path === null || ! Storage::disk('local')->exists($department->logo_path), 404);

        return Storage::disk('local')->response($department->logo_path, null, [
            'Cache-Control' => 'private, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function store(Request $request, Department $department): JsonResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);
        // PNG/JPG saja: SVG dapat membawa skrip, dan dompdf tidak andal membaca WebP.
        // Resolusi dibatasi karena dompdf membuka gambar tanpa kompresi di memori; browser sudah memperkecil ke 1000 px sebelum unggah.
        $request->validate(
            ['logo' => ['required', 'file', 'image', 'mimes:png,jpg,jpeg', 'max:1024', 'dimensions:max_width=3000,max_height=3000']],
            ['logo.dimensions' => 'Resolusi logo maksimal 3000 x 3000 piksel.'],
        );

        $previous = $department->logo_path;
        $path = $request->file('logo')->store('department-logos', 'local');
        $department->update(['logo_path' => $path]);
        if ($previous !== null) {
            Storage::disk('local')->delete($previous);
        }
        $this->audit($request, $department, 'department.logo_updated', $previous !== null);

        return response()->json(['data' => $department->refresh()]);
    }

    public function destroy(Request $request, Department $department): JsonResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);
        $previous = $department->logo_path;
        if ($previous !== null) {
            $department->update(['logo_path' => null]);
            Storage::disk('local')->delete($previous);
            $this->audit($request, $department, 'department.logo_removed', true);
        }

        return response()->json(['data' => $department->refresh()]);
    }

    private function audit(Request $request, Department $department, string $event, bool $hadLogo): void
    {
        AuditLog::create([
            'actor_user_id' => $request->user()->getKey(), 'event' => $event,
            'auditable_type' => $department->getMorphClass(), 'auditable_id' => $department->getKey(),
            'before_data' => ['has_logo' => $hadLogo], 'after_data' => ['has_logo' => $department->logo_path !== null],
        ]);
    }
}
