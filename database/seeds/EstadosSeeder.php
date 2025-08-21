<?php

use Illuminate\Database\Seeder;

class EstadosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        DB::table('estados')->insert([
            'name' 		    => 'Solicitada',
            'tipo' 		    => 1,
            'description' 	=> 'Solicitud recien ingresada como solicitada por parte de usuario',
        ]);

        
        DB::table('estados')->insert([
            'name' 		    => 'Agendada',
            'tipo' 		    => 1,
            'description' 	=> 'Proceso agendado',
        ]);

                
        DB::table('estados')->insert([
            'name' 		    => 'Finalizada',
            'tipo' 		    => 1,
            'description' 	=> 'Ya se termino la cita',
        ]);

//////////////////////////////////////////////////////////////////////////
////////////////////////////ESTAODS PARA PROYECTOS//////////////////////////////////////////////
        DB::table('estados')->insert([
            'name' 		    => 'Asignado',
            'tipo' 		    => 0,
            'description' 	=> 'Solicitud asignada a resolutor',
        ]);

        DB::table('estados')->insert([
            'name' 		    => 'Re-Asignado',
            'tipo' 		    => 0,
            'description' 	=> 'Solicitud re asignada a otro resolutor',
        ]);



        DB::table('estados')->insert([
            'name' 		    => 'Recibido',
            'tipo' 		    => 0,
            'description' 	=> 'Diligencia/Documentacion recibida',
        ]);

        DB::table('estados')->insert([
            'name' 		    => 'Entregado',
            'tipo' 		    => 0,
            'description' 	=> 'Diligencia entregada para revisión y o entrega.',
        ]);

                
        DB::table('estados')->insert([
            'name' 		    => 'Validado',
            'description' 	=> 'Diligencia Validada por Calidad',
            'tipo' 		    => 0,
        ]);

        DB::table('estados')->insert([
            'name' 		    => 'Finalizado',
            'description' 	=> 'El proyecto a sido cerrado',
            'tipo' 		    => 0,
        ]);

        DB::table('estados')->insert([
            'name' 		    => 'Observado',
            'description' 	=> 'El proyecto a sido observado para corregirse',
            'tipo' 		    => 0,
        ]);
        DB::table('estados')->insert([
            'name' 		    => 'SubSanado',
            'description' 	=> 'El proyecto a sido corregido posterior a una observacion',
            'tipo' 		    => 0,
        ]);

        DB::table('estados')->insert([
            'name' 		    => 'Urgencia Actualizada',
            'description' 	=> 'El tipo de tramite segun urgencia fue actualizado',
            'tipo' 		    => 0,
        ]);

        DB::table('estados')->insert([
            'name' 		    => 'Oposición',
            'description' 	=> 'El proyecto resulta en oposicion',
            'tipo' 		    => 0,
        ]);


        DB::table('estados')->insert([
            'name' 		    => 'Anulado',
            'description' 	=> 'El proyecto fue anulado',
            'tipo' 		    => 0,
        ]);

        DB::table('estados')->insert([
            'name' 		    => 'Reanudar',
            'description' 	=> 'El proyecto fue reanudado',
            'tipo' 		    => 0,
        ]);

        DB::table('estados')->insert([
            'name' 		    => 'Resuelto por Resolutor',
            'description' 	=> 'El resolutor juridico termina de trabajar su diligencia',
            'tipo' 		    => 0,
        ]);


        DB::table('estados')->insert([
            'name' 		    => 'Firmado por Sra Sindica',
            'description' 	=> 'La diligencia ha sido firmada y validada por sra sindica',
            'tipo' 		    => 0,
        ]);


        DB::table('estados')->insert([
            'name' 		    => 'Actualización del tipo Modelo',
            'description' 	=> 'Actualización del tipo Modelo en la diligencia',
            'tipo' 		    => 0,
        ]);


        DB::table('estados')->insert([
            'name' 		    => 'Notificada a usuario',
            'description' 	=> 'Diligencia Notificada al usuario',
            'tipo' 		    => 0,
        ]);




    }
}



