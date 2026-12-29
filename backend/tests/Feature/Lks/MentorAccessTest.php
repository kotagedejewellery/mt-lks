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
use App\Services\LksScoreCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MentorAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_make_an_early_stage_participant_a_mentor_and_team_leader(): void
    {
        $admin = $this->userWithRole('admin');
        $team = $this->team($this->brand('Brand A'), 'Owner');

        $profile = $this->actingAs($admin)->postJson(route('api.lks.admin.santri.store'), [
            'name' => 'Owner A', 'email' => 'owner-a@example.test',
            'temporary_password' => 'Sementara#2026x', 'temporary_password_confirmation' => 'Sementara#2026x',
            'gender' => 'ikhwan', 'team_id' => $team->id, 'employment_started_on' => today()->subMonth()->toDateString(), 'level' => 'leader',
        ])->assertCreated()->assertJsonPath('data.current_lks_category', 'magang')->json('data');

        $this->assertTrue(User::query()->findOrFail($profile['user_id'])->hasRole('leader'));
        $this->actingAs($admin)->getJson(route('api.lks.admin.organization.index'))->assertOk()
            ->assertJsonPath('data.team_leader_options.0.user_id', $profile['user_id']);
        $this->actingAs($admin)->patchJson(route('api.lks.admin.teams.update', $team), ['leader_user_id' => $profile['user_id']])
            ->assertOk()->assertJsonPath('data.leader_user_id', $profile['user_id']);
    }

    public function test_early_stage_mentor_uses_early_stage_targets_with_the_mentor_threshold(): void
    {
        $period = $this->period('active');
        $this->activity($period);
        $brand = $this->brand('Brand A');
        $team = $this->team($brand, 'Owner');
        $this->participant($period, $this->member($brand, $team, 'Mentor Baru', 'leader'), $team, ['category_snapshot' => 'magang']);
        $this->participant($period, $this->member($brand, $team, 'Mentee Baru'), $team, ['category_snapshot' => 'magang']);

        $scores = app(LksScoreCalculator::class)->calculatePeriod($period)->keyBy('name');

        $this->assertSame([2], $scores['Mentor Baru']['activities']->pluck('target_count')->all());
        $this->assertSame(90.0, $scores['Mentor Baru']['passing_threshold']);
        $this->assertSame([2], $scores['Mentee Baru']['activities']->pluck('target_count')->all());
        $this->assertSame(75.0, $scores['Mentee Baru']['passing_threshold']);
    }

    public function test_brand_overseer_sees_every_team_of_their_own_brand_only(): void
    {
        [$owner, $period] = $this->brandWithTwoTeams(oversees: true);
        $closed = $this->brandHistory($owner);

        foreach ([$period, $closed] as $scope) {
            $recap = $this->actingAs($owner)->getJson(route('api.lks.recap', ['period_id' => $scope->id]))->assertOk();
            $this->assertEqualsCanonicalizing(['Anggota Owner', 'Mentor Tim', 'Anggota Tim'], $recap->json('data.participants.*.name'));
        }
        $this->actingAs($owner)->getJson(route('api.lks.role-trends'))->assertOk()
            ->assertJsonPath('data.0.participant_count', 3)->assertJsonPath('data.1.participant_count', 3);
        $this->actingAs($owner)->getJson(route('api.lks.periods.history'))->assertOk()
            ->assertJsonPath('data.0.statement.participant_count', 3);
        $this->actingAs($owner)->getJson(route('api.lks.dashboard'))->assertOk()
            ->assertJsonPath('data.viewer.identity.oversees_department', true);

        $names = $this->actingAs($owner)->getJson(route('api.lks.recap', ['period_id' => $period->id, 'scope' => 'personal']))
            ->assertOk()->json('data.participants.*.name');
        $this->assertSame(['Owner'], $names);

        $participant = fn (string $name) => PeriodParticipantSnapshot::query()->where('participant_name_snapshot', $name)->firstOrFail();
        $this->assertTrue($owner->can('view', $participant('Anggota Tim')));
        $this->assertFalse($owner->can('record', $participant('Anggota Tim')));
        $this->assertFalse($owner->can('view', $participant('Orang Luar')));
        $this->actingAs($owner)->getJson(route('api.lks.admin.organization.index'))->assertForbidden();
    }

    public function test_mentor_without_oversight_still_sees_only_their_own_team(): void
    {
        [$owner, $period] = $this->brandWithTwoTeams(oversees: false);

        $names = $this->actingAs($owner)->getJson(route('api.lks.recap', ['period_id' => $period->id]))->assertOk()->json('data.participants.*.name');
        $this->assertSame(['Anggota Owner'], $names);

        $teamMentor = User::query()->where('name', 'Mentor Tim')->firstOrFail();
        $names = $this->actingAs($teamMentor)->getJson(route('api.lks.recap', ['period_id' => $period->id]))->assertOk()->json('data.participants.*.name');
        $this->assertSame(['Anggota Tim'], $names);
    }

    public function test_admin_grants_oversight_to_mentors_only_and_it_ends_with_the_role(): void
    {
        $admin = $this->userWithRole('admin');
        $brand = $this->brand('Brand A');
        $team = $this->team($brand, 'Owner');
        $user = $this->member($brand, $team, 'Owner');
        $update = fn (array $data) => $this->actingAs($admin)->patchJson(route('api.lks.admin.santri.update', $user->id), [
            'name' => 'Owner', 'email' => $user->email, 'gender' => 'ikhwan', 'team_id' => $team->id, 'status' => 'active', ...$data,
        ])->assertOk();

        $update(['level' => 'staff', 'oversees_department' => true])->assertJsonPath('data.oversees_department', false);
        $update(['level' => 'leader', 'oversees_department' => true])->assertJsonPath('data.oversees_department', true);
        $this->assertDatabaseHas('audit_logs', ['event' => 'santri.department_oversight_changed', 'auditable_id' => $user->id, 'actor_user_id' => $admin->id]);
        $update(['level' => 'leader'])->assertJsonPath('data.oversees_department', true);
        $update(['level' => 'staff'])->assertJsonPath('data.oversees_department', false);
        $this->assertNull($user->fresh()->overseenDepartmentId());
    }

    /** @return array{User, LksPeriod} */
    private function brandWithTwoTeams(bool $oversees): array
    {
        $brand = $this->brand('Brand A');
        $ownerTeam = $this->team($brand, 'Owner');
        $team = $this->team($brand, 'Tim');
        $owner = $this->member($brand, $ownerTeam, 'Owner', 'leader', $oversees);
        $teamMentor = $this->member($brand, $team, 'Mentor Tim', 'leader');
        $ownerTeam->update(['leader_user_id' => $owner->id]);
        $team->update(['leader_user_id' => $teamMentor->id]);
        $this->member($brand, $ownerTeam, 'Anggota Owner');
        $this->member($brand, $team, 'Anggota Tim');
        $otherBrand = $this->brand('Brand B');
        $otherTeam = $this->team($otherBrand, 'Tim B');
        $this->member($otherBrand, $otherTeam, 'Orang Luar');

        $period = $this->period('active');
        $this->enrollEveryone($period);

        return [$owner, $period];
    }

    private function brandHistory(User $owner): LksPeriod
    {
        $closed = $this->period('closed');
        $this->enrollEveryone($closed);

        return $closed;
    }

    private function enrollEveryone(LksPeriod $period): void
    {
        $this->activity($period);
        foreach (SantriProfile::query()->with(['user', 'team'])->get() as $profile) {
            $this->participant($period, $profile->user, $profile->team, ['level_snapshot' => $profile->level]);
        }
    }

    private function brand(string $name): Department
    {
        return Department::query()->create(['code' => strtoupper(str_replace(' ', '_', $name)), 'name' => $name, 'is_active' => true]);
    }

    private function team(Department $brand, string $name): Team
    {
        return Team::query()->create(['department_id' => $brand->id, 'code' => strtoupper(substr($brand->name, -1).'_'.str_replace(' ', '_', $name)), 'name' => $name, 'is_active' => true]);
    }

    private function member(Department $brand, Team $team, string $name, string $level = 'staff', bool $oversees = false): User
    {
        $user = $this->userWithRole('santri', $name);
        if ($level === 'leader') {
            $user->roles()->attach($this->role('leader'));
        }
        SantriProfile::query()->create([
            'user_id' => $user->id, 'gender' => 'ikhwan', 'department_id' => $brand->id, 'team_id' => $team->id,
            'category' => 'regular', 'level' => $level, 'status' => 'active', 'oversees_department' => $oversees,
        ]);

        return $user;
    }

    /** @param array<string, mixed> $attributes */
    private function participant(LksPeriod $period, User $user, Team $team, array $attributes = []): PeriodParticipantSnapshot
    {
        $team->loadMissing(['department', 'leader']);

        return PeriodParticipantSnapshot::query()->create([
            'period_id' => $period->id, 'user_id' => $user->id, 'participant_name_snapshot' => $user->name, 'gender_snapshot' => 'ikhwan',
            'department_id_snapshot' => $team->department_id, 'department_name_snapshot' => $team->department->name,
            'team_id_snapshot' => $team->id, 'team_name_snapshot' => $team->name,
            'leader_user_id_snapshot' => $team->leader?->id, 'leader_name_snapshot' => $team->leader?->name,
            'category_snapshot' => 'regular', 'level_snapshot' => $user->santriProfile->level,
            'participation_start_date' => $period->start_date->toDateString(), ...$attributes,
        ]);
    }

    private function period(string $status): LksPeriod
    {
        $month = $status === 'closed' ? today()->subMonthNoOverflow() : today();

        return LksPeriod::query()->create([
            'name' => "Periode {$status}", 'start_date' => $month->copy()->startOfMonth()->toDateString(), 'end_date' => $month->copy()->endOfMonth()->toDateString(),
            'status' => $status, 'final_passing_threshold' => 90, 'staff_passing_threshold' => 85, 'magang_passing_threshold' => 75,
            'created_by' => $this->userWithRole('admin')->id,
        ]);
    }

    private function activity(LksPeriod $period): void
    {
        PeriodActivity::query()->create([
            'period_id' => $period->id, 'activity_code_snapshot' => 'TILAWAH', 'activity_name_snapshot' => 'Tilawah',
            'target_count' => 4, 'minimum_target_count' => 3, 'magang_target_count' => 2, 'magang_minimum_target_count' => 1,
            'weight' => 1, 'is_active' => true, 'magang_is_active' => true, 'magang_applicable_levels' => '{staff}', 'sort_order' => 1,
        ]);
    }

    private function userWithRole(string $role, string $name = 'Admin'): User
    {
        $user = User::factory()->create(['name' => $name]);
        $user->roles()->attach($this->role($role));

        return $user;
    }

    private function role(string $code): Role
    {
        return Role::query()->firstOrCreate(['code' => $code], ['name' => ucfirst($code)]);
    }
}
