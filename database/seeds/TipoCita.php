<?php

use Illuminate\Database\Seeder;

class TipoCita extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
                
        DB::table('tipo_citas')->insert([

            'id' 		    => 1,
            'name' 		    => 'Subsanar',
            'description' 	=> 'Subsanar diligencia',
        ]);

                
        DB::table('tipo_citas')->insert([
            'id' 		    => 2,

            'name' 		    => 'Retiro',
            'description' 	=> 'Retiro de diligencias',
        ]);


        DB::table('tipo_citas')->insert([
            'id' 		    => 3,

            'name' 		    => 'Asesoria',
            'description' 	=> 'asesoria',
        ]);

        
        DB::table('tipo_citas')->insert([
            'id' 		    => 4,
            'name' 		    => 'Iniciar',
            'description' 	=> 'Presentacion para iniciar tramite',
        ]);



    }
}
