<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\Category;
use Illuminate\Support\Str;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure users exist
        $users = User::all();
        if ($users->isEmpty()) {
            $users = User::factory()->count(5)->create();
        }

        // Create categories (each assigned to a random user)
        $categories = ['Prospect', 'Lead', 'Customer', 'Partner'];
        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['name' => $cat],
                ['user_id' => $users->random()->id] // associate category with a user
            );
        }

        $categoryIds = Category::pluck('id')->toArray();
        $userIds = $users->pluck('id')->toArray();

        // Create clients linked to random categories and users
        Client::factory()->count(30)->create([
            'category_id' => fn() => fake()->randomElement($categoryIds),
            'user_id' => fn() => fake()->randomElement($userIds),
        ]);
    }
}
