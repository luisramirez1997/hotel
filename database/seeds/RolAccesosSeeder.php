<?php

use Illuminate\Database\Seeder;

class RolAccesosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Accesos para super administrador
        DB::table('rol_accesos')->insert(['id_rol' => 1, 'id_submenu' => 1]); // menu
        DB::table('rol_accesos')->insert(['id_rol' => 1, 'id_submenu' => 2]); //roles
        DB::table('rol_accesos')->insert(['id_rol' => 1, 'id_submenu' => 3]); //usuarios
        DB::table('rol_accesos')->insert(['id_rol' => 1, 'id_submenu' => 4]); //tipo de cita 
        DB::table('rol_accesos')->insert(['id_rol' => 1, 'id_submenu' => 5]); //tipo urgencia de proyectos
        DB::table('rol_accesos')->insert(['id_rol' => 1, 'id_submenu' => 6]); //servicios que solo son 2
        DB::table('rol_accesos')->insert(['id_rol' => 1, 'id_submenu' => 7]); //estados que tendran las citas y proyectos
        DB::table('rol_accesos')->insert(['id_rol' => 1, 'id_submenu' => 8]); // documentos
        DB::table('rol_accesos')->insert(['id_rol' => 1, 'id_submenu' => 9]); // tramites 
        DB::table('rol_accesos')->insert(['id_rol' => 1, 'id_submenu' => 10]); // citas 
        DB::table('rol_accesos')->insert(['id_rol' => 1, 'id_submenu' => 11]); // partidas 
        DB::table('rol_accesos')->insert(['id_rol' => 1, 'id_submenu' => 12]); // proyectos 
        DB::table('rol_accesos')->insert(['id_rol' => 1, 'id_submenu' => 13]); // citatorios 
        DB::table('rol_accesos')->insert(['id_rol' => 1, 'id_submenu' => 14]); // holidays 
        DB::table('rol_accesos')->insert(['id_rol' => 1, 'id_submenu' => 15]); // solicitudes 


        // Accesos para ADMINISTRADOR
        DB::table('rol_accesos')->insert(['id_rol' => 2, 'id_submenu' => 2]); //roles
        DB::table('rol_accesos')->insert(['id_rol' => 2, 'id_submenu' => 3]); //usuarios
        DB::table('rol_accesos')->insert(['id_rol' => 2, 'id_submenu' => 4]); //tipo de cita 
        DB::table('rol_accesos')->insert(['id_rol' => 2, 'id_submenu' => 5]); //tipo urgencia de proyectos
        DB::table('rol_accesos')->insert(['id_rol' => 2, 'id_submenu' => 6]); //servicios que solo son 2
        DB::table('rol_accesos')->insert(['id_rol' => 2, 'id_submenu' => 7]); //estados que tendran las citas y proyectos
        DB::table('rol_accesos')->insert(['id_rol' => 2, 'id_submenu' => 8]); // documentos
        DB::table('rol_accesos')->insert(['id_rol' => 2, 'id_submenu' => 9]); // tramites 
        DB::table('rol_accesos')->insert(['id_rol' => 2, 'id_submenu' => 10]); // citas 
        DB::table('rol_accesos')->insert(['id_rol' => 2, 'id_submenu' => 11]); // partidas 
        DB::table('rol_accesos')->insert(['id_rol' => 2, 'id_submenu' => 12]); // proyectos 
        DB::table('rol_accesos')->insert(['id_rol' => 2, 'id_submenu' => 13]); // citatorios 
        DB::table('rol_accesos')->insert(['id_rol' => 2, 'id_submenu' => 14]); // holidays 
        DB::table('rol_accesos')->insert(['id_rol' => 2, 'id_submenu' => 15]); // solicitudes 




        
        // Accesos para RECEPCIONISTA
        DB::table('rol_accesos')->insert(['id_rol' => 4, 'id_submenu' => 10]); // citas 
        DB::table('rol_accesos')->insert(['id_rol' => 4, 'id_submenu' => 13]); // citatorios 
        DB::table('rol_accesos')->insert(['id_rol' => 4, 'id_submenu' => 12]); // proyectos 
        DB::table('rol_accesos')->insert(['id_rol' => 4, 'id_submenu' => 15]); // solicitudes 



        // Accesos para NOTIFICADOR
        DB::table('rol_accesos')->insert(['id_rol' => 3, 'id_submenu' => 12]); // proyectos 
        DB::table('rol_accesos')->insert(['id_rol' => 3, 'id_submenu' => 10]); // citas 
        DB::table('rol_accesos')->insert(['id_rol' => 3, 'id_submenu' => 11]); // partidas 
        DB::table('rol_accesos')->insert(['id_rol' => 3, 'id_submenu' => 13]); // citatorios 
        DB::table('rol_accesos')->insert(['id_rol' => 3, 'id_submenu' => 8]); // documentos 
        DB::table('rol_accesos')->insert(['id_rol' => 3, 'id_submenu' => 15]); // solicitudes 




        
        // Accesos para RESOLUTOR
        DB::table('rol_accesos')->insert(['id_rol' => 5, 'id_submenu' => 12]); // proyectos 
        DB::table('rol_accesos')->insert(['id_rol' => 5, 'id_submenu' => 15]); // solicitudes 


       
    }
}
