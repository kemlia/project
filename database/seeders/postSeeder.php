<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class postSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('posts')->insert(
            [
                'title'=>"emyu tertunduk dikandang sendiri",
                'gambar'=>"emyu.jpg",
                'content'=>"lorem ipsum dolor sit",
            ]
        );
    }
}
