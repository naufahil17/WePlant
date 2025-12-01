<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BankAccount;

class BankAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bankAccounts = [
            // Bank Transfer Accounts
            [
                'name' => 'Bank Central Asia',
                'code' => 'BCA',
                'account_number' => '1234567890',
                'account_name' => 'PT WePlant Indonesia',
                'type' => 'bank_transfer',
                'color' => '#0066CC',
                'is_active' => true,
            ],
            [
                'name' => 'Bank Mandiri',
                'code' => 'Mandiri',
                'account_number' => '0987654321',
                'account_name' => 'PT WePlant Indonesia',
                'type' => 'bank_transfer',
                'color' => '#00A651',
                'is_active' => true,
            ],
            [
                'name' => 'Bank Rakyat Indonesia',
                'code' => 'BRI',
                'account_number' => '1122334455',
                'account_name' => 'PT WePlant Indonesia',
                'type' => 'bank_transfer',
                'color' => '#0055A4',
                'is_active' => true,
            ],
            [
                'name' => 'Bank Negara Indonesia',
                'code' => 'BNI',
                'account_number' => '5566778899',
                'account_name' => 'PT WePlant Indonesia',
                'type' => 'bank_transfer',
                'color' => '#FFB600',
                'is_active' => true,
            ],
            [
                'name' => 'Bank CIMB Niaga',
                'code' => 'CIMB',
                'account_number' => '6677889900',
                'account_name' => 'PT WePlant Indonesia',
                'type' => 'bank_transfer',
                'color' => '#E60012',
                'is_active' => true,
            ],
            
            // Virtual Account Accounts
            [
                'name' => 'BCA Virtual Account',
                'code' => 'BCA',
                'account_number' => '7001234567890',
                'account_name' => 'PT WePlant Indonesia',
                'type' => 'virtual_account',
                'color' => '#0066CC',
                'is_active' => true,
            ],
            [
                'name' => 'Mandiri Virtual Account',
                'code' => 'Mandiri',
                'account_number' => '7000987654321',
                'account_name' => 'PT WePlant Indonesia',
                'type' => 'virtual_account',
                'color' => '#00A651',
                'is_active' => true,
            ],
            [
                'name' => 'BRI Virtual Account',
                'code' => 'BRI',
                'account_number' => '7001122334455',
                'account_name' => 'PT WePlant Indonesia',
                'type' => 'virtual_account',
                'color' => '#0055A4',
                'is_active' => true,
            ],
            [
                'name' => 'BNI Virtual Account',
                'code' => 'BNI',
                'account_number' => '7005566778899',
                'account_name' => 'PT WePlant Indonesia',
                'type' => 'virtual_account',
                'color' => '#FFB600',
                'is_active' => true,
            ],
        ];

        foreach ($bankAccounts as $account) {
            BankAccount::create($account);
        }
    }
}
