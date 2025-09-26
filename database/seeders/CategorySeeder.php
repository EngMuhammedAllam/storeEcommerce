<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        //  \App\Models\Category::factory(0)->create();
         $var = DB::table('categoriess');
         $var->insert([
            'name' => 'Men Clothing',
            'image' => '1693132342.jpg',
            'parent_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $var->insert([
            'name' => 'Women Clothing',
            'image' => '1693132440.jpg',
            'parent_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $var->insert([
            'name' => 'Kids Clothing',
            'image' => '1693132538.jpg',
            'parent_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $var->insert([
            'name' => 'Men Shoes',
            'image' => '1693132572.jpg',
            'parent_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $var->insert([
            'name' => 'Women Shoes',
            'image' => '1692247809.jpg',
            'parent_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]); 
        $var->insert([
            'name' => "Men's blazer",
            'image' => '1692284825.jpg',
            'parent_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

    }
}
