<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Meal;
use App\Models\User;
use Illuminate\Database\Seeder;

class MealSeeder extends Seeder
{
    /**
     * Seed meals for an existing chef.
     * Note: MealSeeder does NOT create user accounts; user creation belongs strictly to DemoSeeder.
     */
    public function run(): void
    {
        $chef = User::where('role', 'chef')->first();

        if (! $chef) {
            return;
        }

        $category = Category::first();
        if (! $category) {
            return;
        }

        Meal::firstOrCreate(
            ['name' => 'पारंपरिक मकलूबा', 'chef_id' => $chef->id],
            [
                'category_id' => $category->id,
                'description' => 'चावल, मुर्ग़े और सब्ज़ियों के साथ बना एक प्रसिद्ध फ़िलिस्तीनी व्यंजन।',
                'price' => 15.50,
                'number_persons' => 4,
                'is_available' => true,
                'prep_time_minutes' => 45,
            ]
        );

        Meal::firstOrCreate(
            ['name' => 'मांस के साथ हम्मस', 'chef_id' => $chef->id],
            [
                'category_id' => $category->id,
                'description' => 'भुने हुए मसालेदार मांस के साथ परोसा गया मखनी हम्मस।',
                'price' => 8.00,
                'number_persons' => 2,
                'is_available' => true,
                'prep_time_minutes' => 20,
            ]
        );
    }
}
