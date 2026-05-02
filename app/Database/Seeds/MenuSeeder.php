<?php namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run()
    {
        // Clear existing data
        $this->db->table('menu_items')->emptyTable();
        $this->db->table('categories')->emptyTable();

        // Insert Categories
        $categories = [
            ['name' => 'Burgers'],
            ['name' => 'Pizza'],
            ['name' => 'Sides'],
            ['name' => 'Drinks'],
        ];

        foreach ($categories as $cat) {
            $this->db->table('categories')->insert($cat);
        }

        // Get Category IDs
        $db = \Config\Database::connect();
        $burgerId = $db->table('categories')->where('name', 'Burgers')->get()->getRow()->id;
        $pizzaId  = $db->table('categories')->where('name', 'Pizza')->get()->getRow()->id;
        $sideId   = $db->table('categories')->where('name', 'Sides')->get()->getRow()->id;
        $drinkId  = $db->table('categories')->where('name', 'Drinks')->get()->getRow()->id;

        // Insert Menu Items
        $items = [
            // Burgers
            [
                'category_id' => $burgerId,
                'name'        => 'Aloha Burger',
                'description' => 'Tropical delight with pineapple and honey mustard.',
                'price'       => 195.00,
                'image'       => 'AlohaBurger.png',
                'is_available'=> 1
            ],
            [
                'category_id' => $burgerId,
                'name'        => 'Baconator',
                'description' => 'Loaded with crispy bacon and double beef patties.',
                'price'       => 220.00,
                'image'       => 'Baconator.png',
                'is_available'=> 1
            ],
            [
                'category_id' => $burgerId,
                'name'        => 'Heart Attack',
                'description' => 'The ultimate indulgence for the brave.',
                'price'       => 250.00,
                'image'       => 'HeartAttack.png',
                'is_available'=> 1
            ],
            [
                'category_id' => $burgerId,
                'name'        => 'Jersey Burger',
                'description' => 'Our signature house burger with secret sauce.',
                'price'       => 180.00,
                'image'       => 'JerserBurger.png',
                'is_available'=> 1
            ],
            // Pizza
            [
                'category_id' => $pizzaId,
                'name'        => 'Cheese Overload',
                'description' => 'Five kinds of premium cheese on a thin crust.',
                'price'       => 350.00,
                'image'       => 'CheeseOverload.png',
                'is_available'=> 1
            ],
            [
                'category_id' => $pizzaId,
                'name'        => 'Hawaiian Pizza',
                'description' => 'Classic combination of ham and pineapple.',
                'price'       => 320.00,
                'image'       => 'Hawaian.png',
                'is_available'=> 1
            ],
            [
                'category_id' => $pizzaId,
                'name'        => 'Pepperoni Pizza',
                'description' => 'Spiced pepperoni slices with mozzarella.',
                'price'       => 330.00,
                'image'       => 'Pepperoni.png',
                'is_available'=> 1
            ],
            [
                'category_id' => $pizzaId,
                'name'        => 'Pizza Burger',
                'description' => 'The best of both worlds in one bite.',
                'price'       => 380.00,
                'image'       => 'PizBur.png',
                'is_available'=> 1
            ],
            // Sides
            [
                'category_id' => $sideId,
                'name'        => 'Cheesy Fries',
                'description' => 'Golden fries drizzled with warm cheese sauce.',
                'price'       => 95.00,
                'image'       => 'CheesyFries.png',
                'is_available'=> 1
            ],
            [
                'category_id' => $sideId,
                'name'        => 'Classic Fries',
                'description' => 'Deep fried potato strips salted to perfection.',
                'price'       => 75.00,
                'image'       => 'Fries.png',
                'is_available'=> 1
            ],
            [
                'category_id' => $sideId,
                'name'        => 'Beef Nachos',
                'description' => 'Corn chips topped with ground beef and salsa.',
                'price'       => 120.00,
                'image'       => 'Nachos.png',
                'is_available'=> 1
            ],
            [
                'category_id' => $sideId,
                'name'        => 'Mexican Tacos',
                'description' => 'Soft shell tacos with fresh fillings.',
                'price'       => 110.00,
                'image'       => 'Tacos.png',
                'is_available'=> 1
            ],
            // Drinks
            [
                'category_id' => $drinkId,
                'name'        => 'Coffee Frappe',
                'description' => 'Rich coffee blended with ice and cream.',
                'price'       => 120.00,
                'image'       => 'CoffeeFrappe.png',
                'is_available'=> 1
            ],
            [
                'category_id' => $drinkId,
                'name'        => 'Oreo Frappe',
                'description' => 'Classic Oreo cookies blended into a creamy frappe.',
                'price'       => 130.00,
                'image'       => 'OreoFrappe.png',
                'is_available'=> 1
            ],
            [
                'category_id' => $drinkId,
                'name'        => 'Oreo Special Frappe',
                'description' => 'Our premium Oreo frappe with extra toppings.',
                'price'       => 150.00,
                'image'       => 'OreoSpecial.png',
                'is_available'=> 1
            ],
        ];

        foreach ($items as $item) {
            $this->db->table('menu_items')->insert($item);
        }
    }
}