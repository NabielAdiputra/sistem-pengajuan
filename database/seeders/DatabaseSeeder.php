<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Budget;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        
        $accounts = [
            ['name' => 'Staff Sukses', 'email' => 'staff@test.com', 'role' => 'staff'],
            ['name' => 'Supervisor Sukses', 'email' => 'spv@test.com', 'role' => 'spv'],
            ['name' => 'Manager Hebat', 'email' => 'manager@test.com', 'role' => 'manager'],
            ['name' => 'Direktur Utama', 'email' => 'direktur@test.com', 'role' => 'direktur'],
            ['name' => 'Finance Keuangan', 'email' => 'finance@test.com', 'role' => 'finance'],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']], 
                [
                    'name' => $account['name'],
                    'role' => $account['role'], 
                    'password' => Hash::make('password'),
                ]
            );
        }

       
        $categories = ['Non-PO', 'PO Produk'];
        $categoryModels = [];

        foreach ($categories as $catName) {
            $categoryModels[$catName] = Category::updateOrCreate(
                ['name' => $catName],
                ['name' => $catName]
            );
        }

        
        Budget::updateOrCreate(
            ['category_id' => $categoryModels['Non-PO']->id],
            [
                'amount' => 50000000.00,
                'used' => 0.00
            ]
        );

       
        Budget::updateOrCreate(
            ['category_id' => $categoryModels['PO Produk']->id],
            [
                'amount' => 100000000.00,
                'used' => 0.00
            ]
        );
    }
}