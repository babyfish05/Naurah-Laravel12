<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID'); //ini untuk bahasa indonesia

        //ini data falsu
        $data = [];
        for($i = 0; $i<5; $i++) //ini menggunakan looping 
        {
            $data[] = [
            'judul' => $faker->sentence(4),
            'penulis'=> $faker->name(),	
            // 'harga' => $faker->numberBetween(50000, 200000), ini untuk angka / harga
            'tahun_terbit' => $faker->year,	
            'kategori_id' => DB::table('kategori')->inOrderRandom()->value('id'),
            'created_at'=> now(),	
            'updated_at' => now()
            ];
        }
        // $data = [ ini tidak mengunakan looping 
        //     'judul' => $faker->sentence(4),
        //     'penulis'=> $faker->name(),	
        //     // 'harga' => $faker->numberBetween(50000, 200000), ini untuk angka / harga
        //     'tahun_terbit' => $faker->year,	
        //     'kategori_id' => 1,	
        //     'created_at'=> now(),	
        //     'updated_at' => now()
        // ];
        // DB::table('buku')->insert($data);

        // DB::table('buku')->delete();  // ini code untuk delete
    }
}
