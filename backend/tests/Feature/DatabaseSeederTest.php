<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeding_ensures_roles_without_duplicating_or_reactivating_activities(): void
    {
        $activityCount = DB::table('lks_activities')->count();
        DB::table('lks_activities')->where('code', 'TAHAJJUD')->update(['is_active' => false, 'name' => 'Tahajjud Mentoring']);

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame($activityCount, DB::table('lks_activities')->count());
        $this->assertFalse(DB::table('lks_activities')->whereRaw('code <> upper(code)')->exists());
        $this->assertDatabaseHas('lks_activities', ['code' => 'TAHAJJUD', 'is_active' => false, 'name' => 'Tahajjud Mentoring']);
        $this->assertSame(['admin', 'leader', 'santri'], DB::table('roles')->orderBy('code')->pluck('code')->all());
    }
}
