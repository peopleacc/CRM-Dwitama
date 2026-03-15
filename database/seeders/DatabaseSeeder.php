<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Administrator',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'alamat' => 'Jl. Raya Serpong KM.7 No.32, Pakualam, Kec. Serpong Utara, Kota Tangerang Selatan',
            'no_telp' => '(021) 5396-1888',
            'company' => 'PT Dwitama Prasta Sinergi',
            'NPWP' => '01.234.567.8-901.000',
        ]);
    }
}
