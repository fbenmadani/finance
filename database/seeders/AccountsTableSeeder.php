<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Finance\Account;

class AccountsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        $user= User::where('email', 'test@example.com')->first();
        
        
   
        if($user){
            
            $account1 = Account::create([
                'user_id' => $user->id,
                'name' => 'CCP',
                'type' => 'checking',
                'balance' => 1000,
            ]);

            $account2 = Account::create([
                'user_id' => $user->id,
                'name' => 'Cash',
                'type' => 'cash',
                'balance' => 500,
            ]);

            
        }
    }
}
