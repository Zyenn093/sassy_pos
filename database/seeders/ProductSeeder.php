<?php

namespace Database\Seeders;
use DB;
use Str;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tbl_product')->insert([
            'name'=>Str::random(10),
            'price'=> rand(1,100),
            'qty'=> rand(1,10),
            'description'=> Str::random(50),
            'img'=>Str::random(20 .'.jpg'),
            'cat_id' => rand(1,3),
            'created_at'=>now(),
            'updated_at	'=>now()

        ]);
    }
}
