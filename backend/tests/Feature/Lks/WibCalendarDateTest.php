<?php

namespace Tests\Feature\Lks;

use App\Models\Department;
use App\Models\LksPeriod;
use App\Models\PeriodActivity;
use App\Models\PeriodParticipantSnapshot;
use App\Models\Role;
use App\Models\SantriProfile;
use App\Models\Team;
use App\Models\User;
use App\Services\PeriodActivationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/** Tanggal LKS berganti pukul 00:00 WIB, sedangkan waktu tersimpan dalam UTC. */
class WibCalendarDateTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_morning_before_seven_wib_already_uses_the_new_date(): void
    {
        [$user, $participant, $activity] = $this->participantIn('2026-12-01', '2026-12-31');
        $this->atWib('2026-12-29 06:50');

        $this->actingAs($user)->getJson(route('api.lks.dashboard'))->assertOk()
            ->assertJsonPath('data.selected_date', '2026-12-29')
            ->assertJsonPath('data.activities.0.recording_reason', null);
        $this->record($user, $participant, $activity, '2026-12-29')->assertSuccessful();
        $this->record($user, $participant, $activity, '2026-12-30')->assertUnprocessable();
        // Tanggal terlewat tetap bisa diisi selama periode berjalan.
        $this->record($user, $participant, $activity, '2026-12-02')->assertSuccessful();

        $admin = $this->userWithRole('admin');
        $this->actingAs($admin)->getJson(route('api.lks.admin.participants.checklists.context', [$participant->period_id, $participant->id]))
            ->assertOk()->assertJsonPath('data.date', '2026-12-29');
    }

    public function test_period_opens_and_ends_at_midnight_wib(): void
    {
        [$user, $participant, $activity] = $this->participantIn('2027-01-01', '2027-01-31');

        $this->atWib('2026-12-31 23:59');
        $this->actingAs($user)->getJson(route('api.lks.dashboard'))->assertOk()->assertJsonPath('data.period.is_open', false);
        $this->record($user, $participant, $activity, '2027-01-01')->assertUnprocessable();

        $this->atWib('2027-01-01 00:01');
        $this->actingAs($user)->getJson(route('api.lks.dashboard'))->assertOk()->assertJsonPath('data.selected_date', '2027-01-01');
        $this->record($user, $participant, $activity, '2027-01-01')->assertSuccessful();

        $this->atWib('2027-02-01 00:01');
        $this->record($user, $participant, $activity, '2027-01-31')->assertUnprocessable();
    }

    public function test_dispensation_stage_and_participation_date_follow_wib(): void
    {
        [$user, $participant] = $this->participantIn('2026-12-01', '2026-12-31');
        $participant->update(['gender_snapshot' => 'akhwat']);
        $this->atWib('2026-12-29 06:50');

        $dispense = fn (string $date) => $this->actingAs($user)->postJson(route('api.lks.menstruation-dispensations.store'), ['participant_id' => $participant->id, 'start_date' => $date, 'end_date' => $date]);
        $dispense('2026-12-30')->assertUnprocessable();
        $dispense('2026-12-29')->assertSuccessful();

        // Ulang tahun tiga bulan jatuh pada 29 Desember WIB.
        $profile = $this->profile('2026-09-29');
        $this->assertSame('regular', $profile->current_lks_category);
        $snapshot = app(PeriodActivationService::class)->addParticipant($this->userWithRole('admin'), $participant->period, $profile);
        $this->assertSame('2026-12-29', $snapshot->participation_start_date->toDateString());
    }

    private function atWib(string $time): void
    {
        Carbon::setTestNow(Carbon::parse($time, 'Asia/Jakarta')->utc());
    }

    private function record(User $user, PeriodParticipantSnapshot $participant, PeriodActivity $activity, string $date)
    {
        return $this->actingAs($user)->putJson(route('api.lks.checklists.store'), [
            'participant_id' => $participant->id, 'period_activity_id' => $activity->id, 'checklist_date' => $date, 'is_completed' => true,
        ]);
    }

    /** @return array{User, PeriodParticipantSnapshot, PeriodActivity} */
    private function participantIn(string $start, string $end): array
    {
        $user = $this->userWithRole('santri');
        $period = LksPeriod::query()->create([
            'name' => 'Periode uji', 'start_date' => $start, 'end_date' => $end, 'status' => 'active', 'recording_enabled' => true,
            'final_passing_threshold' => 90, 'created_by' => $user->id,
        ]);
        $participant = PeriodParticipantSnapshot::query()->create([
            'period_id' => $period->id, 'user_id' => $user->id, 'participant_name_snapshot' => $user->name,
            'gender_snapshot' => 'ikhwan', 'level_snapshot' => 'staff', 'category_snapshot' => 'regular', 'participation_start_date' => $start,
        ]);
        $activity = PeriodActivity::query()->create([
            'period_id' => $period->id, 'activity_code_snapshot' => 'SUBUH', 'activity_name_snapshot' => 'Absen Subuh',
            'target_count' => 20, 'minimum_target_count' => 14, 'weight' => 1, 'is_active' => true, 'magang_is_active' => true,
            'magang_target_count' => 20, 'magang_minimum_target_count' => 14, 'sort_order' => 1,
        ]);

        return [$user, $participant, $activity];
    }

    private function profile(string $startedOn): SantriProfile
    {
        $brand = Department::query()->create(['code' => 'A', 'name' => 'Brand A', 'is_active' => true]);
        $team = Team::query()->create(['department_id' => $brand->id, 'code' => 'A1', 'name' => 'Tim', 'is_active' => true]);

        return SantriProfile::query()->create([
            'user_id' => $this->userWithRole('santri')->id, 'gender' => 'ikhwan', 'department_id' => $brand->id, 'team_id' => $team->id,
            'category' => 'regular', 'employment_started_on' => $startedOn, 'level' => 'staff', 'status' => 'active',
        ]);
    }

    private function userWithRole(string $code): User
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::query()->firstOrCreate(['code' => $code], ['name' => ucfirst($code)]));

        return $user;
    }
}
