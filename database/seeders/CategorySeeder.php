<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Trabajo',
                'color' => '#3B82F6',
                'icon' => 'briefcase',
                'is_predefined' => true,
            ],
            [
                'name' => 'Familia',
                'color' => '#EC4899',
                'icon' => 'heart',
                'is_predefined' => true,
            ],
            [
                'name' => 'Amigos',
                'color' => '#8B5CF6',
                'icon' => 'users',
                'is_predefined' => true,
            ],
            [
                'name' => 'Educación',
                'color' => '#14B8A6',
                'icon' => 'book',
                'is_predefined' => true,
            ],
            [
                'name' => 'Salud',
                'color' => '#EF4444',
                'icon' => 'activity',
                'is_predefined' => true,
            ],
            [
                'name' => 'Otros',
                'color' => '#6B7280',
                'icon' => 'tag',
                'is_predefined' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
