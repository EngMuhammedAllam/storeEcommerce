<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        //  \App\Models\User::factory(20)->create();
        $var = DB::table('users');
        $var->insert([
           'name' => 'Eng-Mustafa',
           'email' => 'engmustafa@gmail.com',
           'password' => bcrypt('123456'),
           'type' => 'admin',
           'created_at' => now(),
           'updated_at' => now(),
       ]);

       $var->insert([
            'name' => 'Eng-Muhammed',
            'email' => 'onlyoneallam@gmail.com',
            'image' => '1692284825.jpg',
            'password' => bcrypt('123456'),
            'type' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
       ]);

        $var->insert([
            'name' => 'Dr-Ali',
            'email' => 'alihamdi2093@gmail.com',
            'password' => bcrypt('123456'),
            'type' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
         ]);

         $var->insert([
            'name' => 'Ahmmed Allam',
            'email' => 'ahmmedallam@gmail.com',
            'password' => bcrypt('123456'),
            'type' => 'user',
            'created_at' => now(),
            'updated_at' => now(),
         ]);


    }
}
