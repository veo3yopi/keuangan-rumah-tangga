<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class MasterCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Gaji', 'type' => 'income', 'icon' => 'heroicon-o-banknotes', 'color' => '#10B981'],
            ['name' => 'Bonus', 'type' => 'income', 'icon' => 'heroicon-o-gift', 'color' => '#22C55E'],
            ['name' => 'Bisnis', 'type' => 'income', 'icon' => 'heroicon-o-briefcase', 'color' => '#16A34A'],
            ['name' => 'Makan & Minum', 'type' => 'expense', 'icon' => 'heroicon-o-cake', 'color' => '#F97316'],
            ['name' => 'Transportasi', 'type' => 'expense', 'icon' => 'heroicon-o-truck', 'color' => '#0EA5E9'],
            ['name' => 'Belanja', 'type' => 'expense', 'icon' => 'heroicon-o-shopping-bag', 'color' => '#F43F5E'],
            ['name' => 'Tagihan', 'type' => 'expense', 'icon' => 'heroicon-o-receipt-refund', 'color' => '#EF4444'],
            ['name' => 'Kesehatan', 'type' => 'expense', 'icon' => 'heroicon-o-heart', 'color' => '#DC2626'],
            ['name' => 'Pendidikan', 'type' => 'expense', 'icon' => 'heroicon-o-academic-cap', 'color' => '#3B82F6'],
            ['name' => 'Hiburan', 'type' => 'expense', 'icon' => 'heroicon-o-film', 'color' => '#8B5CF6'],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['household_id' => null, 'name' => $category['name'], 'type' => $category['type']],
                $category
            );
        }
    }
}
