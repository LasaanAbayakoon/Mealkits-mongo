<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Meal;

class MealSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing meals
        Meal::truncate();
        
        // Create sample meals
        $meals = [
            [
                'name' => 'Chicken Teriyaki Bowl',
                'description' => 'Grilled chicken breast with teriyaki glaze, served with steamed rice and fresh vegetables',
                'price' => 15.99,
                'quantity' => 20,
                'image' => 'https://images.unsplash.com/photo-1563379091339-03246963d955?w=400'
            ],
            [
                'name' => 'Beef Stir Fry',
                'description' => 'Tender beef strips with mixed vegetables in a savory sauce, served with jasmine rice',
                'price' => 18.50,
                'quantity' => 15,
                'image' => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400'
            ],
            [
                'name' => 'Vegetarian Pasta Primavera',
                'description' => 'Fresh pasta with seasonal vegetables in a light cream sauce, topped with parmesan',
                'price' => 12.99,
                'quantity' => 25,
                'image' => 'https://images.unsplash.com/photo-1621996346565-e3dbc353d2e5?w=400'
            ],
            [
                'name' => 'Salmon with Quinoa',
                'description' => 'Pan-seared Atlantic salmon with quinoa pilaf and roasted asparagus',
                'price' => 22.00,
                'quantity' => 12,
                'image' => 'https://images.unsplash.com/photo-1467003909585-2f8a72700288?w=400'
            ],
            [
                'name' => 'Mediterranean Wrap',
                'description' => 'Grilled chicken, feta cheese, olives, and fresh vegetables in a whole wheat wrap',
                'price' => 10.99,
                'quantity' => 30,
                'image' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ca4b?w=400'
            ],
            [
                'name' => 'Thai Curry Bowl',
                'description' => 'Coconut curry with your choice of protein, Thai basil, and jasmine rice',
                'price' => 16.75,
                'quantity' => 18,
                'image' => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=400'
            ],
            [
                'name' => 'Caesar Salad Supreme',
                'description' => 'Crisp romaine lettuce with grilled chicken, parmesan, croutons, and classic caesar dressing',
                'price' => 11.50,
                'quantity' => 22,
                'image' => 'https://images.unsplash.com/photo-1546793665-c74683f339c1?w=400'
            ],
            [
                'name' => 'BBQ Pulled Pork Sandwich',
                'description' => 'Slow-cooked pulled pork with BBQ sauce on a brioche bun, served with coleslaw',
                'price' => 13.25,
                'quantity' => 16,
                'image' => 'https://images.unsplash.com/photo-1553979459-d2229ba7433a?w=400'
            ]
        ];

        foreach ($meals as $meal) {
            Meal::create($meal);
        }
        
        echo "Created " . count($meals) . " sample meals!\n";
    }
}
