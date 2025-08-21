<?php

use Illuminate\Database\Seeder;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        DB::table('users')->insert([
            'name'              => 'super admin',
            'apellido'          => 'aa',
            'email'             => 'superadmin@gmail.com',
            'password'          => bcrypt('admin'),
            'email_verified_at' => '2021-05-07 10:49:21',
            'id_rol'            => 1,
            'remember_token'    => Str::random(10),
        ]);        
        setRoles([1],1);

        DB::table('users')->insert([
            'name'              => 'admin',
            'apellido'          => 'bb',

            'email'             => 'admin@gmail.com',
            'password'          => bcrypt('admin'),
            'email_verified_at' => '2021-05-07 10:49:21',
            'id_rol'            => 2,
            'remember_token'    => Str::random(10),
        ]);
        setRoles([2],2);
        
        DB::table('users')->insert([
            'name'              => 'Recepcionista',
            'apellido'          => 'cc',

            'email'             => 'recepcionista@gmail.com',
            'password'          => bcrypt('admin'),
            'email_verified_at' => '2021-05-07 10:49:21',
            'id_rol'            => 4,
            'remember_token'    => Str::random(10),
        ]);
        setRoles([4],3);


                
        DB::table('users')->insert([
            'name'              => 'Resolutor1',
            'apellido'          => 'dd',

            'email'             => 'resolutor@gmail.com',
            'password'          => bcrypt('admin'),
            'email_verified_at' => '2021-05-07 10:49:21',
            'id_rol'            => 5,
            'solicitudes'            => 1,
            'remember_token'    => Str::random(10),
        ]);

        DB::table('users')->insert([
            'name'              => 'Resolutor2',
            'apellido'          => 'ee',

            'email'             => 'resolutor2@gmail.com',
            'password'          => bcrypt('admin'),
            'email_verified_at' => '2021-05-07 10:49:21',
            'id_rol'            => 5,
            'remember_token'    => Str::random(10),
        ]);


        setRoles([5],4);
        setRoles([5],5);

                        
        DB::table('users')->insert([
            'name'              => 'Notificador',
            'apellido'          => 'ff',

            'email'             => 'notificador@gmail.com',
            'password'          => bcrypt('admin'),
            'email_verified_at' => '2021-05-07 10:49:21',
            'id_rol'            => 3,
            'remember_token'    => Str::random(10),
        ]);
        setRoles([3],6);

        

        
        DB::table('users')->insert([
            'name'              => 'admin2',
            'apellido'          => 'gg',
            'email'             => 'admin2@gmail.com',
            'password'          => bcrypt('admin'),
            'email_verified_at' => '2021-05-07 10:49:21',
            'id_rol'            => 2,
            'remember_token'    => Str::random(10),
        ]);
        setRoles([2],7);



    }
}
