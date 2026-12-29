<?php

namespace App\Http\Controllers\Lks;

use App\Http\Controllers\Controller;
use App\Models\LksPeriod;
use App\Services\DocumentSignatories;
use App\Services\LksParticipantRanking;
use App\Services\LksScoreCalculator;
use App\Services\LksSpreadsheetWriter;
use App\Support\LksClock;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PeriodSpreadsheetController extends Controller
{
    public function __invoke(Request $request, LksPeriod $period, LksScoreCalculator $calculator, LksParticipantRanking $ranking, LksSpreadsheetWriter $writer): JsonResponse
    {
        abort_unless($request->user()->isAdmin(), 403);
        abort_unless(in_array($period->status, ['active', 'closed'], true), 404);
        $filters = $request->validate([
            'report' => ['nullable', 'in:all,department,leaders,staff'],
            'department_id' => ['required_if:report,department', 'nullable', 'string', 'max:36'],
            'sort' => ['nullable', 'in:individual,team,name'],
        ]);
        $report = $filters['report'] ?? 'all';
        $scores = $calculator->calculatePeriod($period);
        $title = match ($report) {
            'all' => 'Seluruh organisasi - Mentee',
            'department' => 'Rekap brand',
            'leaders' => 'Rekap Mentor',
            'staff' => 'Peringkat Mentee Ikhwan dan Akhwat',
        };
        $rows = [
            [$title],
            ['Organisasi', config('lks-export.organization_name')],
            ['Periode', $period->name, $period->start_date->toDateString(), $period->end_date->toDateString()],
            ['Status', $period->status === 'closed' ? 'Hasil akhir' : 'Capaian sementara'],
            ['Dibuat', LksClock::now()->format('d-m-Y H:i')],
        ];

        if ($report === 'all' || $report === 'department') {
            $selected = $report === 'all' ? $scores->where('level', 'staff')->values() : $scores->filter(
                fn (array $score): bool => ($score['department_id'] ?? 'unassigned') === $filters['department_id'],
            )->values();
            if ($report === 'department' && $selected->isEmpty()) abort(404);
            if ($report === 'department') {
                $title = 'Rekap brand - '.($selected->first()['department'] ?? 'Tanpa brand');
                $rows[0] = [$title];
            }
            $columns = $period->periodActivities->filter(fn ($activity): bool => $activity->is_active || $activity->magang_is_active)->values();
            if ($report === 'all') {
                $rows[] = ['Jumlah Mentee', $selected->count(), 'Rata-rata (%)', round($selected->avg('final_percentage') ?? 0, 2), 'Tuntas', $selected->where('final_status', 'tuntas')->count(), 'Belum tuntas', $selected->where('final_status', 'belum_tuntas')->count()];
            }
            $groups = $selected->groupBy(fn (array $score): string => $score['department_id'] ?? 'unassigned')
                ->sort(fn (Collection $left, Collection $right): int => strnatcasecmp($left->first()['department'] ?? 'Tanpa brand', $right->first()['department'] ?? 'Tanpa brand'));
            foreach ($groups as $group) {
                $rows[] = ['Brand', $group->first()['department'] ?? 'Tanpa brand', 'Peserta', $group->count(), 'Rata-rata (%)', round($group->avg('final_percentage') ?? 0, 2), 'Tuntas', $group->where('final_status', 'tuntas')->count(), 'Belum tuntas', $group->where('final_status', 'belum_tuntas')->count()];
                $rows[] = ['Nama', 'Jenis kelamin', 'Kelompok', 'Level', 'Tahap Mentoring', ...$columns->pluck('activity_name_snapshot')->all(), 'Total nilai aktivitas', 'Nilai (%)', 'Ambang (%)', 'Status', 'Predikat', 'Rekomendasi'];
                foreach ($group->sort(fn (array $a, array $b): int => strnatcasecmp($a['name'], $b['name'])) as $score) {
                    $activities = collect($score['activities'])->keyBy('id');
                    $rows[] = [$score['name'], $score['gender'] === 'akhwat' ? 'Akhwat' : 'Ikhwan', $score['team'] ?? '—', $score['level'] === 'leader' ? 'Mentor' : 'Mentee', $score['category'] === 'magang' ? 'Tahap Awal' : 'Tahap Lanjutan', ...$columns->map(fn ($column) => $activities->get($column->id)['percentage'] ?? '—')->all(), round($activities->sum('percentage'), 2), (float) $score['final_percentage'], (float) $score['passing_threshold'], $score['final_status'] === 'tuntas' ? 'Tuntas' : 'Belum tuntas', $score['grade'] ?? '—', $score['recommendation'] ?? ''];
                }
            }
            if ($groups->isEmpty()) $rows[] = ['Tidak ada Mentee pada periode ini.'];
        } elseif ($report === 'leaders') {
            $teamGroups = $scores->groupBy(fn (array $score): string => $score['leader_user_id'] ?? 'unassigned');
            $teamAverages = $teamGroups->map(fn (Collection $group): float => round($group->avg('final_percentage') ?? 0, 2));
            $sort = $filters['sort'] ?? 'individual';
            $leaders = $scores->where('level', 'leader')->map(fn (array $score): array => [
                'id' => $score['user_id'], 'name' => $score['name'], 'score' => $score,
                'team_average' => $teamAverages->get($score['user_id']),
            ])->values();
            foreach ($teamGroups as $id => $group) {
                if ($leaders->contains(fn (array $leader): bool => $leader['id'] === $id)) continue;
                $leaders->push([
                    'id' => $id, 'name' => $group->first()['leader'] ?? 'Belum ditetapkan',
                    'score' => null, 'team_average' => $teamAverages->get($id),
                ]);
            }
            $collator = class_exists(\Collator::class) ? new \Collator('id') : null;
            $leaders = $leaders->sort(function (array $a, array $b) use ($sort, $collator): int {
                $left = $sort === 'team' ? $a['team_average'] : ($a['score']['final_percentage'] ?? null);
                $right = $sort === 'team' ? $b['team_average'] : ($b['score']['final_percentage'] ?? null);
                if ($sort !== 'name') {
                    if ($left === null && $right !== null) return 1;
                    if ($left !== null && $right === null) return -1;
                    if ($left !== null && $right !== null && round((float) $left, 1) !== round((float) $right, 1)) return (float) $right <=> (float) $left;
                }
                return $collator ? $collator->compare($a['name'], $b['name']) : strcasecmp($a['name'], $b['name']);
            });
            $rows[] = ['Nama', 'Brand', 'Kelompok', 'Tahap Mentoring', 'Nilai individu (%)', 'Rata-rata kelompok (%)', 'Ambang (%)', 'Status', 'Kelompok tuntas', 'Jumlah kelompok'];
            foreach ($leaders as $leader) {
                $score = $leader['score'];
                $team = $teamGroups->get($leader['id']);
                $rows[] = [
                    $leader['name'], $score['department'] ?? '—', $score['team'] ?? '—',
                    $score === null ? '—' : ($score['category'] === 'magang' ? 'Tahap Awal' : 'Tahap Lanjutan'),
                    $score === null ? '—' : (float) $score['final_percentage'], $leader['team_average'] ?? '—',
                    $score === null ? '—' : (float) $score['passing_threshold'],
                    $score === null ? ($leader['id'] === 'unassigned' ? 'Mentor belum ditetapkan' : 'Mentor tidak tercatat sebagai peserta') : ($score['final_status'] === 'tuntas' ? 'Tuntas' : 'Belum tuntas'),
                    $team === null ? '—' : $team->where('final_status', 'tuntas')->count(), $team === null ? '—' : $team->count(),
                ];
            }
            if ($leaders->isEmpty()) $rows[] = ['Tidak ada Mentor pada periode ini.'];
        }
        if ($report === 'staff' || $report === 'all') {
            foreach ($ranking->reportGroups($scores) as $rankingGroup) foreach ($rankingGroup['rankings'] as $gender => $groups) {
                foreach (['highest' => 'Tertinggi', 'lowest' => 'Terendah'] as $key => $label) {
                    $rows[] = ['Mentee '.ucfirst($gender).' - '.$label.($rankingGroup['department'] ? ' ('.$rankingGroup['department'].')' : '')];
                    $rows[] = ['Nama', 'Brand', 'Kelompok', 'Tahap Mentoring', 'Nilai (%)', 'Ambang (%)', 'Status'];
                    foreach ($groups[$key] as $score) $rows[] = [$score['name'], $score['department'] ?? '—', $score['team'] ?? '—', $score['category'] === 'magang' ? 'Tahap Awal' : 'Tahap Lanjutan', (float) $score['final_percentage'], (float) $score['passing_threshold'], $score['final_status'] === 'tuntas' ? 'Tuntas' : 'Belum tuntas'];
                    if ($groups[$key] === []) $rows[] = ['Tidak ada peserta.'];
                }
            }
        }

        // Rekap brand memakai pejabat brand; rekap lintas brand memakai pejabat pusat.
        $departmentId = $report === 'department' && Str::isUuid($filters['department_id'] ?? '') ? $filters['department_id'] : null;
        $signatories = collect(app(DocumentSignatories::class)->forPeriod($period, $departmentId));
        $rows[] = ['Tanggal pengesahan', config('lks-export.document_location').', '.$period->end_date->copy()->locale('id')->translatedFormat('j F Y')];
        foreach ($signatories->values() as $index => $signatory) {
            $rows[] = [$index === 0 ? 'Disetujui oleh' : 'Diketahui oleh', $signatory['title'] ?? '', ($signatory['name'] ?? null) ?: 'Belum dikonfigurasi'];
        }

        return response()->json(['data' => ['rows' => $rows, 'filename' => Str::slug('rekap-lks-'.$period->name.'-'.$title).'.xlsx', 'xlsx' => base64_encode($writer->write($rows))]])
            ->header('Cache-Control', 'private, no-store');
    }
}
