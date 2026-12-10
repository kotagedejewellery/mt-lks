<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $roles = [
            'admin' => 'Admin',
            'leader' => 'Leader',
            'santri' => 'Santri Karya',
        ];

        foreach ($roles as $code => $name) {
            $role = DB::table('roles')->where('code', $code);

            if ($role->exists()) {
                $role->update(['name' => $name]);

                continue;
            }

            DB::table('roles')->insert([
                'id' => (string) Str::uuid(),
                'code' => $code,
                'name' => $name,
            ]);
        }

        // Master aktivitas LKS dibuat oleh migration dan dikelola Admin; seeder tidak boleh menambah atau mengaktifkan ulang aktivitas.
    }
}
