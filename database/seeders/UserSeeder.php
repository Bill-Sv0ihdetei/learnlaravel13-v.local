<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('members')->insert([
            'first_name'   => Str::random(10),
            'second_name'  => Str::random(10),
            'title'        => Str::random(10),
            'sex'          => 'male',
            'birthday'     => '2000-01-01',
            'published_at' => now(),
            'added_on'     => now(),
            'settings'     => '{}',
        ]);
    }
}
