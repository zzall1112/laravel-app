<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::transaction(function () {
            User::query()->delete();

            User::query()->create([
                'name' => 'Administrator',
                'email' => 'admin@smkinformatikasumedang.sch.id',
                'username' => 'admin',
                'role' => 'admin',
                'password' => 'admin123',
            ]);
        });
    }
}
