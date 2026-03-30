<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Finance\Category;

class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        $user = User::where('email', 'test@example.com')->first();
        $categorie1 = Category::create([
            'user_id' => $user->id,
            'name' => 'Groceries',
            'type' => 'expense',
        ]); 
        $categorie2 = Category::create([
            'user_id' => $user->id,
            'name' => 'Groceries',
            'type' => 'expense',    
        ]); 
        $categorie3 = Category::create([
            'user_id' => $user->id,
            'name' => 'Energie',
            'type' => 'expense',
        ]); 

        $income1 = Category::create([
            'user_id' => $user->id,
            'name' => 'Salary',
            'type' => 'income',
        ]);

        $income2 = Category::create([
            'user_id' => null,
            'name' => 'Freelance',
            'type' => 'income',
        ]);


        $categorie1->save();
        $categorie2->save();
        $categorie3->save();

    }
}
