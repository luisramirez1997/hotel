<?php

use Illuminate\Database\Seeder;

class ServiciosTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('servicios')->insert([
            'name' 		    => 'Rectificacion',
            'description' 	=> 'Rectificacion',
            'costo' 	=> 25.00,
        ]);

        DB::table('servicios')->insert([
            'name' 		    => 'Subsidiario',
            'description' 	=> 'Subsidiario',
            'costo' 	=> 35.00,

        ]);
    }
}
