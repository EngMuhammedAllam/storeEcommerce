<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

         $var = DB::table('products');
         $var->insert([
            'name' => 'Men shirt', 
            'description' => 'Men shirt with good quality',
            'image' => '1693135626.jpg', 
            'price' => '500',
            'quantity' => '10', 
            'discount_price' => '15',
            'category_id' => '1',
            'colors' => 'red , black',
            'sizes' => 'X , 2X , 3X',
            'images' => NULL,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $var->insert([
            'name' => "Men's T-shirt", 
            'description' => 'Men T-shirt with good quality',
            'image' => '1693132825.jpg', 
            'price' => '1000',
            'quantity' => '10', 
            'discount_price' => '10',
            'category_id' => '1',
            'colors' => 'red , black', 
            'sizes' => 'X , 2X , 3X',
            'images' => NULL,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $var->insert([
            'name' => "Children's squirming", 
            'description' => "Children's squirming with good quality",
            'image' => '1692536839.jpg', 
            'price' => '500',
            'quantity' => '10', 
            'discount_price' => '10',
            'category_id' => '3',
            'colors' => "red , black , white", 
            'sizes' => 'X , 2X , 3X',
            'images' => NULL,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $var->insert([
            'name' => "Children's classic set", 
            'description' => 'Children\'s classic set with good quality',
            'image' => '1693133802.jpg', 
            'price' => '700',
            'quantity' => '8', 
            'discount_price' => '10',
            'category_id' => '3',
            'colors' => 'burgundy, brown', 
            'sizes' => 'X , 2X , 3X',
            'images' => NULL,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $var->insert([
            'name' => 'Salopette', 
            'description' => 'Imported jumpsuit of excellent quality.',
            'image' => 'Salopette.webp', 
            'price' => '700',
            'quantity' => '20', 
            'discount_price' => '15',
            'category_id' => '3',
            'colors' => 'burgundy, black, brown', 
            'sizes' => '18 , 20',
            'images' => NULL,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $var->insert([
            'name' => 'Sweatshirt', 
            'description' => 'Imported sweatshirt of excellent quality',
            'image' => 'Sweatshirt.webp', 
            'price' => '300',
            'quantity' => '20', 
            'discount_price' => '15',
            'category_id' => '3',
            'colors' => 'burgundy, black, brown',
            'sizes' => '18 , 20 , 22 , 24',
            'images' => NULL,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $var->insert([
            'name' => 'suit',
            'description' => "Imported men's suit of excellent quality.",
            'image' => '1692270982.jpg',
            'price' => '5000',
            'quantity' => '10', 
            'discount_price' => '10',
            'category_id' => '6',
            'colors' => 'بيج , بني , اسود', 
            'sizes' => '48 , 50 , 52 , 54',
            'images' => NULL,
            'created_at' => now(),
            'updated_at' => now(),
        ]); 

        $var->insert([
            'name' => 'suit 2',
            'description' => "Imported men's suit of excellent quality.",
            'image' => 'suit.jpg',
            'price' => '4000',
            'quantity' => '5', 
            'discount_price' => '20',
            'category_id' => '6',
            'colors' => 'brown , black',
            'sizes' => '46 , 48 , 50 , 52',
            'images' => NULL,
            'created_at' => now(),
            'updated_at' => now(),
        ]); 

        $var->insert([
            'name' => 'Turkish blazer',
            'description' => 'Imported Turkish blazer of excellent quality.',
            'image' => 'Turkishblazer.jpg',
            'price' => '1500',
            'quantity' => '15', 
            'discount_price' => '25',
            'category_id' => '6',
            'colors' => 'burgundy , black',
            'sizes' => '46 , 48 , 50 , 52',
            'images' => NULL,
            'created_at' => now(),
            'updated_at' => now(),
        ]); 
        $var->insert([
            'name' => 'Lessons',
            'description' => 'Imported lessons of excellent quality.',
            'image' => '1693132920.jpg',
            'price' => '1000',
            'quantity' => '10', 
            'discount_price' => '10',
            'category_id' => '2',
            'colors' => 'red , black',
            'sizes' => 'X , 2X , 3X',
            'images' => NULL,
            'created_at' => now(),
            'updated_at' => now(),
        ]); 
        
        $var->insert([
            'name' => 'A pocket',
            'description' => 'Imported pocket of excellent quality.',
            'image' => '1692542352.jpg',
            'price' => '500',
            'quantity' => '10', 
            'discount_price' => '10',
            'category_id' => '2',
            'colors' => 'red , black , brown', 
            'sizes' => 'X , 2X , 3X',
            'images' => NULL,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $var->insert([
            'name' => 'blouse',
            'description' => 'Imported blouse of excellent quality.',
            'image' => '1692536475.jpg',
            'price' => '1000',
            'quantity' => '10', 
            'discount_price' => '10',
            'category_id' => '2',
            'colors' => 'red , black , brown',
            'sizes' => 'X , 2X , 3X',
            'images' => NULL,
            'created_at' => now(),
            'updated_at' => now(),
        ]); 

        $var->insert([
            'name' => "Men's swing",
            'description' => "Imported men's swing of excellent quality.",
            'image' => 'Men_swing.jpg',
            'price' => '1000',
            'quantity' => '10', 
            'discount_price' => '10',
            'category_id' => '1',
            'colors' => 'red , black , brown , white', 
            'sizes' => 'X , 2X , 3X',
            'images' => NULL,
            'created_at' => now(),
            'updated_at' => now(),
        ]); 

        $var->insert([
            'name' => 'Rob',
            'description' => "Imported men's Rob of excellent quality.",
            'image' => 'Rob.webp',
            'price' => '1500',
            'quantity' => '10', 
            'discount_price' => '5',
            'category_id' => '1',
            'colors' => 'red , black , brown , white', 
            'sizes' => 'X , 2X , 3X',
            'images' => NULL,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $var->insert([
            'name' => "Men's cat",
            'description' => 'Imported men\'s cat of excellent quality.',
            'image' => 'Men_cat.jpg',
            'price' => '1500',
            'quantity' => '10', 
            'discount_price' => '5',
            'category_id' => '1',
            'colors' => 'red , black , brown , white',
            'sizes' => 'X , 2X , 3X',
            'images' => NULL,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $var->insert([
            'name' => 'winter jacket',
            'description' => 'Imported winter jacket of excellent quality.',
            'image' => 'winter_jacket.jpg',
            'price' => '2000',
            'quantity' => '20', 
            'discount_price' => '15',
            'category_id' => '1',
            'colors' => 'red , black , brown , white',
            'sizes' => 'X , 2X , 3X',
            'images' => NULL,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $var->insert([
            'name' => 'Coach Nike',
            'description' => 'Imported Coach Nike of excellent quality.',
            'image' => 'Coach_Nike.jpg',
            'price' => '1500',
            'quantity' => '20', 
            'discount_price' => '15',
            'category_id' => '4',
            'colors' => 'red , black , brown , white', 
            'sizes' => '40 , 41 , 42 , 43',
            'images' => NULL,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $var->insert([
            'name' => 'Coach outdoor',
            'description' => 'Imported Coach outdoor of excellent quality.',
            'image' => 'Coach_outdoor.jpg',
            'price' => '1500',
            'quantity' => '20', 
            'discount_price' => '15',
            'category_id' => '4',
            'colors' => 'red , black , brown , white',
            'sizes' => '40 , 41 , 42 , 43 , 44',
            'images' => NULL,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $var->insert([
            'name' => 'Classic boots',
            'description' => 'Imported Classic boots of excellent quality.',
            'image' => 'Classic_boots.jpg',
            'price' => '500',
            'quantity' => '10', 
            'discount_price' => '5',
            'category_id' => '4',
            'colors' => 'red , black , brown , white',
            'sizes' => '40 , 41 , 42 , 43 , 44, 45',
            'images' => NULL,
            'created_at' => now(),
            'updated_at' => now(),
        ]);


    }
}
