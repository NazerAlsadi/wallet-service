<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;

class WalletSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Wallet::truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        Wallet::create([
            'owner_name' => 'Ahmad Ali',
            'currency'   => 'USD',
            'balance'    => 0,
        ]);

        Wallet::create([
            'owner_name' => 'Sara Khaled',
            'currency'   => 'USD',
            'balance'    => 0,
        ]);

        Wallet::create([
            'owner_name' => 'Mohammad Omar',
            'currency'   => 'EUR',
            'balance'    => 0,
        ]);

        Wallet::create([
            'owner_name' => 'Lina Hassan',
            'currency'   => 'EUR',
            'balance'   => 0,
        ]);
    }
}
