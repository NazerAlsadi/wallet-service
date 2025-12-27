<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Transaction::truncate();

        $walletA = Wallet::where('owner_name', 'Ahmad Ali')->first();
        $walletB = Wallet::where('owner_name', 'Sara Khaled')->first();

        DB::transaction(function () use ($walletA, $walletB) {

            // Deposit 10000 (100.00 USD) to Wallet A
            $walletA->increment('balance', 10000);
            $walletA->transactions()->create([
                'type' => 'deposit',
                'amount' => 10000,
            ]);

            // Withdraw 3000 (30.00 USD) from Wallet A
            $walletA->decrement('balance', 3000);
            $walletA->transactions()->create([
                'type' => 'withdraw',
                'amount' => 3000,
            ]);

            // Transfer 5000 (50.00 USD) from Wallet A to Wallet B
            $walletA->decrement('balance', 5000);
            $walletB->increment('balance', 5000);

            $walletA->transactions()->create([
                'type' => 'transfer_out',
                'amount' => 5000,
                'related_wallet_id' => $walletB->id,
            ]);

            $walletB->transactions()->create([
                'type' => 'transfer_in',
                'amount' => 5000,
                'related_wallet_id' => $walletA->id,
            ]);
        });
    }
}
