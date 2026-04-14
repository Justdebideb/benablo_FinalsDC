<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'General',
                'description' => 'General questions about the system and basic functionality',
            ],
            [
                'name' => 'Account Management',
                'description' => 'Questions about user accounts, registration, and profile management',
            ],
            [
                'name' => 'Technical Support',
                'description' => 'Technical issues, troubleshooting, and system requirements',
            ],
            [
                'name' => 'Billing & Payments',
                'description' => 'Questions about pricing, payments, and subscription management',
            ],
            [
                'name' => 'Security',
                'description' => 'Security features, privacy, and data protection',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
