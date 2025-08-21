<?php

use Illuminate\Database\Seeder;

class TramiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('tramites')->insert([
            'name' 		    => 'Nacimiento Rectificacion',
            'description' 	=> 'Nacimiento',
            'id_servicio' 	=> 1,
        ]);

        
        DB::table('tramites')->insert([
            'name' 		    => 'Matrimonio Rectificacion',
            'description' 	=> 'Matrimonio',
            'id_servicio' 	=> 1,
        ]);

        DB::table('tramites')->insert([
            'name' 		    => 'Divorcio Rectificacion',
            'description' 	=> 'Divorcio',
            'id_servicio' 	=> 1,
        ]);

        
        DB::table('tramites')->insert([
            'name' 		    => 'Defuncion Rectificacion',
            'description' 	=> 'Defuncion',
            'id_servicio' 	=> 1,
        ]);

          
        DB::table('tramites')->insert([
            'name' 		    => 'Nacimiento Subsidiario',
            'description' 	=> 'Nacimiento',
            'id_servicio' 	=> 2,
        ]);

          
        DB::table('tramites')->insert([
            'name' 		    => 'Muerte Subsidiario',
            'description' 	=> 'Muerte',
            'id_servicio' 	=> 2,
        ]);

    }
}
