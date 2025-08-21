<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
	// return view('welcome');
	return redirect('/login');
});

// Auth::routes();


Auth::routes(['verify' => false]);

Route::get('/home', 'HomeController@index')->name('home');

// 
Route::get('/perfil', 'UserController@show')->name('usuario.perfil');
Route::put('/update_pass', 'UserController@update_pass')->name('usuario.update_pass');
Route::put('/update_avatar/{id}', 'UserController@update_avatar')->name('usuario.update_avatar');
Route::put('/update_perfil/{id}', 'UserController@update_perfil')->name('usuario.update_perfil');

Route::group(['middleware' => 'accesos'], function () {

	Route::group(['prefix' => 'menu'], function () {
		Route::get('/', 'MenuController@index')->name('menu');
		Route::get('/find', 'MenuController@find')->name('menu.find');
		Route::post('/create', 'MenuController@store')->name('menu.create');
		Route::get('/edit/{menu}', 'MenuController@edit')->name('menu.edit');
		Route::put('/update/{menu}', 'MenuController@update')->name('menu.update');
		Route::get('/anular/{menu}', 'MenuController@anular')->name('menu.anular');
		Route::get('/activar/{menu}', 'MenuController@activar')->name('menu.activar');
		Route::get('/delete/{menu}', 'MenuController@destroy')->name('menu.delete');

		// rutas para submenu
		Route::get('/add/{menu}', 'SubMenuController@index')->name('menu.add');
		Route::post('/add', 'SubMenuController@store')->name('menu.add');
		Route::get('find_sub', 'SubMenuController@find')->name('menu.find_sub');
		Route::get('/anular_sub/{submenu}', 'SubMenuController@anular')->name('menu.anular_sub');
		Route::get('/activar_sub/{submenu}', 'SubMenuController@activar')->name('menu.activar_sub');
		Route::get('/delete_sub/{submenu}', 'SubMenuController@destroy')->name('menu.delete_sub');
		Route::get('/edit_sub/{submenu}', 'SubMenuController@edit')->name('menu.edit_sub');
		Route::post('/edit_sub/{submenu}', 'SubMenuController@update')->name('menu.edit_sub');
	});	

	// rutas para roles
	Route::group(['prefix' => 'rol'], function () {
		Route::get('/', 'RoleController@index')->name('rol');
		Route::get('/find', 'RoleController@find')->name('rol.find');
		Route::get('/create', 'RoleController@create')->name('rol.create');
		Route::post('/create', 'RoleController@store')->name('rol.create');
		Route::get('/delete/{rol}', 'RoleController@destroy')->name('rol.delete');
		Route::get('/anular/{rol}', 'RoleController@anular')->name('rol.anular');
		Route::get('/activar/{rol}', 'RoleController@activar')->name('rol.activar');
		Route::get('/edit/{rol}', 'RoleController@edit')->name('rol.edit');
		Route::put('/update/{rol}', 'RoleController@update')->name('rol.update');
	});

	// rutas para usuarios
	Route::group(['prefix' => 'usuario'], function () {
		Route::get('/', 'UserController@index')->name('usuario');
		Route::get('/find', 'UserController@find')->name('usuario.find');
		Route::get('/create', 'UserController@create')->name('usuario.create');
		Route::post('/create', 'UserController@store')->name('usuario.create');
		Route::get('/delete/{user}', 'UserController@destroy')->name('usuario.delete');
		Route::get('/anular/{user}', 'UserController@anular')->name('usuario.anular');
		Route::get('/activar/{user}', 'UserController@activar')->name('usuario.activar');
		Route::get('/edit/{user}', 'UserController@edit')->name('usuario.edit');
		Route::put('/update/{user}', 'UserController@update')->name('usuario.update');
	});

	
		// rutas para tipos de cita que tenga
		Route::group(['prefix' => 'tipocita'], function () {
			Route::get('/', 'TipoCitaController@index')->name('tipocita');
			Route::get('/find', 'TipoCitaController@find')->name('tipocita.find');
			Route::get('/create', 'TipoCitaController@create')->name('tipocita.create');
			Route::post('/create', 'TipoCitaController@store')->name('tipocita.create');
			Route::get('/delete/{tipocita}', 'TipoCitaController@destroy')->name('tipocita.delete');
			Route::get('/anular/{tipocita}', 'TipoCitaController@anular')->name('tipocita.anular');
			Route::get('/activar/{tipocita}', 'TipoCitaController@activar')->name('tipocita.activar');
			Route::get('/edit/{tipocita}', 'TipoCitaController@edit')->name('tipocita.edit');
			Route::put('/update/{tipocita}', 'TipoCitaController@update')->name('tipocita.update');
		});

		// rutas para tipos de urgencia
		Route::group(['prefix' => 'tipourgencia'], function () {
			Route::get('/', 'TipoUrgenciaController@index')->name('tipourgencia');
			Route::get('/find', 'TipoUrgenciaController@find')->name('tipourgencia.find');
			Route::get('/create', 'TipoUrgenciaController@create')->name('tipourgencia.create');
			Route::post('/create', 'TipoUrgenciaController@store')->name('tipourgencia.create');
			Route::get('/delete/{tipourgencia}', 'TipoUrgenciaController@destroy')->name('tipourgencia.delete');
			Route::get('/anular/{tipourgencia}', 'TipoUrgenciaController@anular')->name('tipourgencia.anular');
			Route::get('/activar/{tipourgencia}', 'TipoUrgenciaController@activar')->name('tipourgencia.activar');
			Route::get('/edit/{tipourgencia}', 'TipoUrgenciaController@edit')->name('tipourgencia.edit');
			Route::put('/update/{tipourgencia}', 'TipoUrgenciaController@update')->name('tipourgencia.update');
		});

			// rutas para servicios subsanar y rectificacion solo son 2
	Route::group(['prefix' => 'servicios'], function () {
		Route::get('/', 'ServiciosController@index')->name('servicios');
		Route::get('/find', 'ServiciosController@find')->name('servicios.find');
		Route::get('/create', 'ServiciosController@create')->name('servicios.create');
		Route::post('/create', 'ServiciosController@store')->name('servicios.create');
		Route::get('/delete/{servicios}', 'ServiciosController@destroy')->name('servicios.delete');
		Route::get('/anular/{servicios}', 'ServiciosController@anular')->name('servicios.anular');
		Route::get('/activar/{servicios}', 'ServiciosController@activar')->name('servicios.activar');
		Route::get('/edit/{servicio}', 'ServiciosController@edit')->name('servicios.edit');
		Route::put('/update/{servicio}', 'ServiciosController@update')->name('servicios.update');
	});


		// rutas para ESTADOS
		Route::group(['prefix' => 'estados'], function () {
			Route::get('/', 'EstadosController@index')->name('estado');
			Route::get('/find', 'EstadosController@find')->name('estado.find');
			Route::get('/create', 'EstadosController@create')->name('estado.create');
			Route::post('/create', 'EstadosController@store')->name('estado.create');
			Route::get('/delete/{estado}', 'EstadosController@destroy')->name('estado.delete');
			Route::get('/anular/{estado}', 'EstadosController@anular')->name('estado.anular');
			Route::get('/activar/{estado}', 'EstadosController@activar')->name('estado.activar');
			Route::get('/edit/{estado}', 'EstadosController@edit')->name('estado.edit');
			Route::put('/update/{estado}', 'EstadosController@update')->name('estado.update');
		});

	// rutas para tramites
	Route::group(['prefix' => 'tramites'], function () {
		Route::get('/', 'TramiteController@index')->name('tramite');
		Route::get('/find', 'TramiteController@find')->name('tramite.find');
		Route::get('/create', 'TramiteController@create')->name('tramite.create');
		Route::post('/create', 'TramiteController@store')->name('tramite.create');
		Route::get('/delete/{tramite}', 'TramiteController@destroy')->name('tramite.delete');
		Route::get('/anular/{tramite}', 'TramiteController@anular')->name('tramite.anular');
		Route::get('/activar/{tramite}', 'TramiteController@activar')->name('tramite.activar');
		Route::get('/edit/{tramite}', 'TramiteController@edit')->name('tramite.edit');
		Route::put('/update/{tramite}', 'TramiteController@update')->name('tramite.update');
	});


	// rutas para documentos
	Route::group(['prefix' => 'documentos'], function () {
		Route::get('/', 'DocumentosController@index')->name('documento');
		Route::get('/find', 'DocumentosController@find')->name('documento.find');
		Route::get('/create', 'DocumentosController@create')->name('documento.create');
		Route::post('/create', 'DocumentosController@store')->name('documento.create');
		Route::get('/delete/{documento}', 'DocumentosController@destroy')->name('documento.delete');
		Route::get('/anular/{documento}', 'DocumentosController@anular')->name('documento.anular');
		Route::get('/activar/{documento}', 'DocumentosController@activar')->name('documento.activar');
		Route::get('/edit/{documento}', 'DocumentosController@edit')->name('documento.edit');
		Route::get('/delete_archivo/{documento}', 'DocumentosController@delete_archivo')->name('documento.delete_archivo');
		Route::put('/update/{documento}', 'DocumentosController@update')->name('documento.update');
	});

	// rutas para citas
	Route::group(['prefix' => 'citas'], function () {
		Route::get('/', 'CitasController@index')->name('cita');
		Route::get('/find', 'CitasController@find')->name('cita.find');

		Route::get('/filtro', 'CitasController@filtro')->name('proyecto.filtro');

		Route::get('/create', 'CitasController@create')->name('cita.create');
		Route::post('/create', 'CitasController@store')->name('cita.create');	
		
		
		Route::post('/mira', 'CitasController@mira')->name('cita.mira');	
		
		Route::post('/create', 'CitasController@store')->name('cita.create');		
		


		Route::post('/agendar', 'CitasController@agendar')->name('cita.agendar');

		//para admin manual
		Route::post('/comentarios', 'CitasController@comentarios')->name('cita.comentarios'); // ruta para guardar comentarios de un proyecto

		Route::post('/resolutor', 'CitasController@resolutor')->name('cita.resolutor');
		Route::get('/validar/{cita}', 'CitasController@validar')->name('cita.validar');
		Route::get('/no_validar/{cita}', 'CitasController@no_validar')->name('cita.no_validar');

		Route::get('/storeobservacion/{cita}', 'CitasController@storeobservacion')->name('cita.storeobservacion');

		Route::get('/storeretiro/{cita}', 'CitasController@storeretiro')->name('cita.storeretiro');


		Route::get('/finsubsanar/{cita}', 'CitasController@finsubsanar')->name('cita.finsubsanar');

		Route::get('/finretiro/{cita}', 'CitasController@finretiro')->name('cita.finretiro');

		//nuevos para admin
		Route::get('/notificada/{cita}', 'CitasController@notificada')->name('cita.notificada');
		Route::get('/nonotificada/{cita}', 'CitasController@nonotificada')->name('cita.nonotificada');



		
		///
		Route::get('/delete/{cita}', 'CitasController@destroy')->name('cita.delete');
		Route::get('/nopagada/{cita}', 'CitasController@nopagada')->name('cita.nopagada');
		Route::get('/pagar/{cita}', 'CitasController@pagar')->name('cita.pagar');
		Route::get('/edit/{cita}', 'CitasController@edit')->name('cita.edit');


		//me sirve para ver las citas por fecha
		Route::get('/citas_hoy', 'CitasController@citas_hoy')->name('cita.citas_hoy');
		Route::get('/find_citas_hoy', 'CitasController@find_citas_hoy')->name('cita.find_citas_hoy');


		Route::get('/detallecitasver/{tipo}/{id}', 'CitasController@detallecitasver')->name('cita.detallecitasver');



		Route::get('/detalleunico/{cita}', 'CitasController@detalleunico')->name('cita.detalleunico');
		Route::put('/update/{cita}', 'CitasController@update')->name('cita.update');

		//para admin manual
		Route::put('/estado/{cita}', 'CitasController@estado')->name('cita.estado');
		Route::put('/urgencia/{cita}', 'CitasController@urgencia')->name('cita.urgencia');
		//
	});

	
	
	// rutas para partidas 
	Route::group(['prefix' => 'partidas'], function () {
		Route::get('/', 'PartidaController@index')->name('partida');
		Route::get('/find', 'PartidaController@find')->name('partida.find');
		Route::get('/create', 'PartidaController@create')->name('partida.create');
		Route::post('/create', 'PartidaController@store')->name('partida.create');
		Route::get('/delete/{partida}', 'PartidaController@destroy')->name('partida.delete');
		Route::get('/anular/{partida}', 'PartidaController@anular')->name('partida.anular');
		Route::get('/activar/{partida}', 'PartidaController@activar')->name('partida.activar');
		Route::get('/edit/{partida}', 'PartidaController@edit')->name('partida.edit');
		Route::put('/update/{partida}', 'PartidaController@update')->name('partida.update');
	});


		// rutas para SOlicitudes 
		Route::group(['prefix' => 'solicitudes'], function () {
			Route::get('/', 'SolicitudesController@index')->name('solicitud');
			Route::get('/find', 'SolicitudesController@find')->name('solicitud.find');
			Route::get('/create', 'SolicitudesController@create')->name('solicitud.create');
			Route::post('/create', 'SolicitudesController@store')->name('solicitud.create');
			Route::get('/delete/{solicitud}', 'SolicitudesController@destroy')->name('solicitud.delete');
			Route::get('/resuelta/{solicitud}', 'SolicitudesController@resuelta')->name('solicitud.resuelta');
			Route::get('/noresuelta/{solicitud}', 'SolicitudesController@noresuelta')->name('solicitud.noresuelta');
			Route::get('/activar/{solicitud}', 'SolicitudesController@activar')->name('solicitud.activar');
			Route::get('/edit/{solicitud}', 'SolicitudesController@edit')->name('solicitud.edit');
			Route::put('/update/{solicitud}', 'SolicitudesController@update')->name('solicitud.update');
		});


		
	// rutas para proyectos 
	Route::group(['prefix' => 'proyectos'], function () {
		Route::get('/', 'ProyectoController@index')->name('proyecto');
		Route::get('/find', 'ProyectoController@find')->name('proyecto.find');
		
		Route::get('/find2', 'ProyectoController@find2')->name('proyecto.find2');
		Route::get('/create', 'ProyectoController@create')->name('proyecto.create');
		Route::post('/create', 'ProyectoController@store')->name('proyecto.create');

		Route::post('/comentarios', 'ProyectoController@comentarios')->name('proyecto.comentarios'); // ruta para guardar comentarios de un proyecto

		Route::post('/detalle', 'ProyectoController@detalle')->name('proyecto.detalle'); // ruta para ve el listado de los proyectos x resolutor
		Route::post('/estado', 'ProyectoController@estado')->name('proyecto.estado'); // esta la ruta que si funciona

		Route::post('/tipo_modelo', 'ProyectoController@tipo_modelo')->name('proyecto.tipo_modelo'); // esta la ruta que si funciona

		Route::get('/verindividual/{cita}', 'ProyectoController@verindividual')->name('proyecto.verindividual');
		Route::get('/individual/{proyecto}', 'ProyectoController@individual')->name('proyecto.individual');

		Route::get('/recibido/{proyecto}', 'ProyectoController@recibido')->name('proyecto.recibido');
		Route::get('/terminado/{proyecto}', 'ProyectoController@terminado')->name('proyecto.terminado');

		Route::get('/validar/{tramite_cita}', 'ProyectoController@validar')->name('proyecto.validar');
		Route::get('/tramite/eliminar/{tramite_cita}', 'ProyectoController@eliminartramite')->name('proyecto.eliminartramite');


		
		Route::get('/pgr/{proyecto}', 'ProyectoController@pgr');
		Route::get('/no_pgr/{proyecto}', 'ProyectoController@no_pgr');


		// Route::get('/verindividual/{id_cita}', 'ProyectoController@verindividual')->name('proyecto.verindividual');

		//mew after moving proyect of citas to proyect of tramites
		Route::post('/resolutor', 'ProyectoController@resolutor')->name('proyecto.resolutor');

		Route::post('/calidad', 'ProyectoController@calidad')->name('proyecto.calidad');

		Route::post('/solicitud', 'ProyectoController@solicitud')->name('proyecto.solicitud');


		Route::get('/delete/{proyecto}', 'ProyectoController@destroy')->name('proyecto.delete');
		Route::get('/anular/{proyecto}', 'ProyectoController@anular')->name('proyecto.anular');
		Route::get('/activar/{proyecto}', 'ProyectoController@activar')->name('proyecto.activar');
		Route::get('/edit/{proyecto}', 'ProyectoController@edit')->name('proyecto.edit');
		Route::put('/update/{proyecto}', 'ProyectoController@update')->name('proyecto.update');
		Route::put('/urgencia/{proyecto}', 'ProyectoController@urgencia')->name('proyecto.urgencia');
		Route::put('/eliminar_diligencias/{proyecto}', 'ProyectoController@eliminar_diligencias')->name('proyecto.urgencia');

	});

	
	// rutas para documentación citatorios
		Route::group(['prefix' => 'citatorios'], function () {
		Route::get('/', 'DocumentacionController@index');

		// FASE 1 para inicar  una cita y una diligencia
		Route::get('/iniciar/{cita}', 'DocumentacionController@iniciar');
		Route::post('/iniciarpdf', 'DocumentacionController@iniciarpdf');

		//parte de notificar alguna subsanacion
		Route::get('/notificacion_subsanar/{proyecto}', 'DocumentacionController@notificacion_subsanar');
		Route::get('/notificacion_subsanar_pdf/{proyecto}', 'DocumentacionController@notificacion_subsanar_pdf');
		
		Route::get('/observacion_no_notificada/{proyecto}', 'DocumentacionController@observacion_no_notificada');
		Route::get('/observacion_notificada/{proyecto}', 'DocumentacionController@observacion_notificada');
		


		//fase 2 de citas para subsanar  y retirar (osea citas secundarias)
		Route::get('/subsanar/{proyecto}', 'DocumentacionController@subsanar');
		Route::post('/subsanarpdf', 'DocumentacionController@subsanarpdf');

		Route::post('/agendar_citasecundaria', 'DocumentacionController@agendar_citasecundaria');

		Route::get('/cita_enviada/{cita_secundaria}', 'DocumentacionController@cita_enviada');
		Route::get('/cita_noenviada/{cita_secundaria}', 'DocumentacionController@cita_noenviada');

		Route::get('/delete/{cita_secundaria}', 'DocumentacionController@destroy');
		Route::get('/fin_citasecundaria/{cita_secundaria}', 'DocumentacionController@fin_citasecundaria');
		Route::get('/nofin_citasecundaria/{cita_secundaria}', 'DocumentacionController@nofin_citasecundaria');

		//fase 3 pendiente para retiros...

		Route::get('/retirar/{proyecto}', 'DocumentacionController@retirar');
		Route::get('/find', 'DocumentacionController@find');


		Route::get('/creacion/{tipo}', 'DocumentacionController@creacion');



		Route::post('/retirarpdf', 'DocumentacionController@retirarpdf');

		Route::post('/store','DocumentacionController@word')->name('word');;
	});

	
		// rutas para documentación de los modelos
		Route::group(['prefix' => 'proyectos'], function () {

			//rutas para mis modelos segun opcion del resolutor
			Route::get('/observar/{proyecto}', 'ModelosController@observar');

			Route::get('/resuelto/{proyecto}', 'ModelosController@resuelto');
			
			Route::get('/oposicion/{proyecto}', 'ModelosController@oposicion');



			Route::get('/notiobservacion/{cita}', 'ModelosController@notiobservacion');
			Route::post('/resueltopdf', 'ModelosController@resueltopdf');
			Route::post('/oposicionpdf', 'ModelosController@oposicionpdf');
			Route::post('/observacionpdf', 'ModelosController@observacionpdf');
			Route::post('/notiobservacionpdf', 'ModelosController@notiobservacionpdf');

			Route::post('/store_partida', 'ModelosController@store_partida');
			Route::post('/update_partida2', 'ModelosController@update_partida2');
			Route::put('/update_partida/{partida}', 'ModelosController@update_partida');

		});

		// rutas para holidays
		Route::group(['prefix' => 'holidays'], function () {
			Route::get('/', 'HolidaysController@index')->name('holiday');
			Route::get('/find', 'HolidaysController@find')->name('holiday.find');
			Route::get('/create', 'HolidaysController@create')->name('holiday.create');
			Route::post('/create', 'HolidaysController@store')->name('holiday.create');
			Route::get('/delete/{holiday}', 'HolidaysController@destroy')->name('holiday.delete');
			Route::get('/anular/{holiday}', 'HolidaysController@anular')->name('holiday.anular');
			Route::get('/activar/{holiday}', 'HolidaysController@activar')->name('holiday.activar');
			Route::get('/edit/{holiday}', 'HolidaysController@edit')->name('holiday.edit');
			Route::put('/update/{holiday}', 'HolidaysController@update')->name('holiday.update');
		});
});

