<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['पूर्वी', 'पश्चिमी', 'मिठाई', 'फास्ट फूड', 'पारंपरिक'];
        foreach ($categories as $category) {
            Category::updateOrCreate(['name' => $category]);
        }
    }
}
