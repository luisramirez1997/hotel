<?php

use Illuminate\Database\Seeder;

class RolTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    
    {

        // ROL 1111
        DB::table('rol')->insert([
            'title'         => 'super administrador',
            'Description'   => 'Control total del sistema',
            'create'        => 1,
            'show'          => 1,
            'cancel'        => 1,
            'edit'          => 1,
            'delete'        => 1
        ]);

        // ROL 2222
        DB::table('rol')->insert([
            'title'        => 'Administrador/Calidad',
            'Description'   => 'control intermedio del sistema',
            'create'        => 1,
            'show'          => 1,
            'edit'          => 1,
            'delete'        => 1
        ]);

        
        // ROL 3333

        DB::table('rol')->insert([
            'title'        => 'Notificador',
            'Description'   => 'Encargado de agendar y validar citas para nuevos proyectos',
            'create'        => 1,
            'show'          => 1,
            'edit'          => 1,
            'delete'        => 1
        ]);
        
        
        // ROL 4444

        DB::table('rol')->insert([
            'title'        => 'Recepcionista',
            'Description'   => 'En cargado de ingresar las solicitudes de todas las citas',
            'create'        => 1,
            'show'          => 1,
            'edit'          => 1,
            'delete'        => 1
        ]);




        // ROL 5555
        DB::table('rol')->insert([
            'title'        => 'Resolutor',
            'Description'   => 'En cargado de verificar que el proyecto se realice',
            'create'        => 1,
            'show'          => 1,
            'edit'          => 1,
            'delete'        => 1
        ]);


    }
}
