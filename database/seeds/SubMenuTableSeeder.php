<?php

use Illuminate\Database\Seeder;

class SubMenuTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // menu para menu
        DB::table('sub_menu')->insert([
            'id'            => 1,
            'title' 	 	=> 'Menu',
            'description' 	=> 'listado de menu',
            'url' 			=> "menu",
            'icon' 		    =>  "bx bx-list-ul",
            'id_menu'		=> 1,
            'order'         => 2
        ]);
      
        // menu de roles
        DB::table('sub_menu')->insert([
            'id'            => 2,
            'title'         => 'Roles',
            'description'   => 'Lista de roles',
            'url'           => "rol",
            'icon'          => "bx bx-id-card",
            'id_menu'       => 1,
            'order'         => 3
        ]);       

        // menu de usuarios
        DB::table('sub_menu')->insert([
            'id'            => 3,
            'title'         => 'Usuario',
            'description'   => 'Lista de usuarios',
            'url'           => "usuario",
            'icon'          => "bx bx-user-circle",
            'id_menu'       => 1,
            'order'         => 4
        ]);


              
        DB::table('sub_menu')->insert([
            'id'            => 4,
            'title'         => 'TipoCita',
            'description'   => 'Lista de tipos de citas que hay',
            'url'           => "tipocita",
            'icon'          => "bx bx-file",
            'id_menu'       => 2,
            'order'         => 4
        ]);
        DB::table('sub_menu')->insert([
            'id'            => 5,
            'title'         => 'TipoUrgencia',
            'description'   => 'Lista de tipos de urgencia para proyectos',
            'url'           => "tipourgencia",
            'icon'          => "bx bx-file",
            'id_menu'       => 2,
            'order'         => 4
        ]);

        DB::table('sub_menu')->insert([
            'id'            => 6,
            'title'         => 'Servicios',
            'description'   => 'Lista de servicios',
            'url'           => "servicios",
            'icon'          => "bx bx-file",
            'id_menu'       => 2,
            'order'         => 4
        ]);


                
        DB::table('sub_menu')->insert([
            'id'            => 7,
            'title'         => 'Estados',
            'description'   => 'Lista de estados',
            'url'           => "estados",
            'icon'          => "bx bx-file",
            'id_menu'       => 2,
            'order'         => 4
        ]);


        DB::table('sub_menu')->insert([
            'id'            => 8,
            'title'         => 'Adjuntos',
            'description'   => 'Lista de adjuntos',
            'url'           => "documentos",
            'icon'          => "bx bx-file",
            'id_menu'       => 2,
            'order'         => 4
        ]);

        
        DB::table('sub_menu')->insert([
            'id'            => 9,
            'title'         => 'Tramites',
            'description'   => 'Lista de tramites',
            'url'           => "tramites",
            'icon'          => "bx bxs-school",
            'id_menu'       => 2,
            'order'         => 4
        ]);


        DB::table('sub_menu')->insert([
            'id'            => 10,
            'title'         => 'Creacion de Citas',
            'description'   => 'Lista de citas',
            'url'           => "citas",
            'icon'          => "bx bx-calendar",
            'id_menu'       => 3,
            'order'         => 4
        ]);


        DB::table('sub_menu')->insert([
            'id'            => 11,
            'title'         => 'Partidas',
            'description'   => 'Lista de partidas',
            'url'           => "partidas",
            'icon'          => "bx bxs-coupon",
            'id_menu'       => 2,
            'order'         => 4
        ]);


        DB::table('sub_menu')->insert([
            'id'            => 12,
            'title'         => 'Proyectos',
            'description'   => 'Lista de proyectos',
            'url'           => "proyectos",
            'icon'          => "bx bxs-coupon",
            'id_menu'       => 3,
            'order'         => 4
        ]);


        DB::table('sub_menu')->insert([
            'id'            => 13,
            'title'         => 'Citatorios',
            'description'   => 'Generar citatorio',
            'url'           => "citatorios",
            'icon'          => "bx bxs-coupon",
            'id_menu'       => 3,
            'order'         => 4
        ]);

        
        DB::table('sub_menu')->insert([
            'id'            => 14,
            'title'         => 'Asuetos',
            'description'   => 'Dias libres, vacaciones, asuetos',
            'url'           => "holidays",
            'icon'          => "bx bx-calendar",
            'id_menu'       => 2,
            'order'         => 4
        ]);

                
        DB::table('sub_menu')->insert([
            'id'            => 15,
            'title'         => 'Solicitudes',
            'description'   => 'Excepciones, Requerimientos, Dudas',
            'url'           => "solicitudes",
            'icon'          => "bx bxs-coupon",
            'id_menu'       => 3,
            'order'         => 4
        ]);


    }
}
