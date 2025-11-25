<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class coment extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
                DB::table('coments')->insert(
                    [
                        'post_id'=>1,
                        'comment'=>"hfksdgkdfitguirytgkfdhgkh",
                    
                    ],

                    [
                        'post_id'=>1,
                        'comment'=>"hfksdgkdfitguirytgkfdhgkh",
                    
                    ]
                
            
        );
    }
}
