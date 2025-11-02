<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Categoryseeder extends Seeder
{
    
    public function run(): void
    {
        $categories = [

            'work',
            'personal',
            'projects',
            'Educaton',
            'Finance',
            'Health',
            'Fitness',
        ];
        foreach($categories as $category)
        Category::create(['name'=>$category]);
    }
}
