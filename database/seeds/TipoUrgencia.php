<?php

use Illuminate\Database\Seeder;

class TipoUrgencia extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
                
        DB::table('tipo_urgencias')->insert([
            'name' 		    => 'Regular',
            'description' 	=> 'Todo tramite es igual por defecto',
            'dias1'         => 14,
            'dias2'         => 5,
            'dias3'         => 1,
        ]);

                  
        DB::table('tipo_urgencias')->insert([
            'name' 		    => 'Urgente',
            'description' 	=> 'Urgente y pago extra por ello',
            'dias1'         => 2,
            'dias2'         => 1,
            'dias3'         => 1,
        ]);
    }
}
