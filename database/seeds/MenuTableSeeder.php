<?php

use Illuminate\Database\Seeder;

class MenuTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('menu')->insert([
            'title' 		=> 'Configuraciones',
            'description' 	=> 'Seccion para configurar el menu y submenu',
            'url' 			=> "---",
            'icon'  		=> "bx bx-cog",
        ]);

        DB::table('menu')->insert([
            'title' 		=> 'Catalogos',
            'description' 	=> 'Seccion para configurar los catalogos',
            'url' 			=> "catalogo",
            'icon'  		=> "bx bx-book",
        ]);


        DB::table('menu')->insert([
            'title' 		=> 'Procesos',
            'description' 	=> 'Seccion de citas y procesos',
            'url' 			=> "proceso",
            'icon'  		=> "bx bx-calendar",
        ]);


    
    }
}
