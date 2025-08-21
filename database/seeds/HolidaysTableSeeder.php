<?php

use Illuminate\Database\Seeder;

class HolidaysTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        DB::table('holidays')->insert([
            'name' 		          => '15 septiembre',
            'description'   	=> 'Dia de la patria',
            'fecha' 		    => '2021-09-15',
        ]);

        DB::table('holidays')->insert([
            'name' 		          => '02 Noviembre',
            'description'   	=> 'Dia de los santos difuntos',
            'fecha' 		    => '2021-10-02',
        ]);
    }
}
