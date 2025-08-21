[1mdiff --git a/app/Http/Controllers/CitasController.php b/app/Http/Controllers/CitasController.php[m
[1mindex f14d1ae..49c3053 100644[m
[1m--- a/app/Http/Controllers/CitasController.php[m
[1m+++ b/app/Http/Controllers/CitasController.php[m
[36m@@ -28,7 +28,9 @@[m [mclass CitasController extends Controller[m
     {   [m
         switch(auth()->user()->id_rol){[m
             case 1:  [m
[31m-                $data['citas']        = Cita::orderby('id_tipourgencia','desc')->orderBy('created_at','DESC')->get();[m
[32m+[m[32m                $data['citas']        = Cita::whereIn('id_estado',[1,2]) // solo jalamamos citas que tengan estado de solicitada y agendada[m
[32m+[m[32m                ->orderby('id_tipourgencia','desc')->orderBy('created_at','DESC')->get();[m
[32m+[m
                 $data['tipocitas']    = TipoCita::orderBy('created_at','DESC')->paginate(10);[m
                 $data['otros']        = Cita::where('id_tipocita',2)->count();[m
                 $data['estados']    = Estado::where('tipo',1)->where('status',1)->pluck('name','id');[m
[36m@@ -44,7 +46,7 @@[m [mclass CitasController extends Controller[m
             break;[m
 [m
             case 2:   // rol de administrador[m
[31m-                $data['citas']        = Cita::orderby('id_tipourgencia','desc')->orderBy('created_at','DESC')->get();[m
[32m+[m[32m                $data['citas']        = Cita::whereIn('id_estado',[1,2])->orderby('id_tipourgencia','desc')->orderBy('created_at','DESC')->get();[m
                 $data['tipocitas']    = TipoCita::orderBy('created_at','DESC')->paginate(10);[m
                 $data['otros']        = Cita::where('id_tipocita',2)->count();[m
                 $data['estados']    = Estado::where('tipo',1)->where('status',1)->pluck('name','id');[m
[36m@@ -59,7 +61,7 @@[m [mclass CitasController extends Controller[m
 [m
                         [m
             case 3: // ROL NOTIFICADOR[m
[31m-                $data['citas']        = Cita::orderby('id_tipourgencia','desc')->orderBy('created_at','DESC')->get();[m
[32m+[m[32m                $data['citas']        = Cita::whereIn('id_estado',[1,2])->orderby('id_tipourgencia','desc')->orderBy('created_at','DESC')->get();[m
                 $data['tipocitas']    = TipoCita::orderBy('created_at','DESC')->paginate(10);[m
                 $data['otros']        = Cita::where('id_tipocita',2)->count();[m
                 $data['estados']    = Estado::where('tipo',1)->where('status',1)->pluck('name','id');[m
[36m@@ -72,7 +74,7 @@[m [mclass CitasController extends Controller[m
             break;[m
 [m
             case 4: // ROL RECEPCIONISTA[m
[31m-                $data['citas']        = Cita::orderby('id_tipourgencia','desc')->orderBy('created_at','DESC')->get();[m
[32m+[m[32m                $data['citas']        = Cita::whereIn('id_estado',[1,2])->orderby('id_tipourgencia','desc')->orderBy('created_at','DESC')->get();[m
                 $data['tipocitas']    = TipoCita::orderBy('created_at','DESC')->paginate(10);[m
                 $data['otros']        = Cita::where('id_tipocita',2)->count();[m
                 $data['estados']    = Estado::where('tipo',1)->where('status',1)->pluck('name','id');[m
[36m@@ -82,7 +84,7 @@[m [mclass CitasController extends Controller[m
 [m
             [m
             case 5: // ROL RESOLUTOR JURIDICO[m
[31m-                $data['citas']        = Cita::orderby('id_tipourgencia','desc')->orderBy('created_at','DESC')->get();[m
[32m+[m[32m                $data['citas']        = Cita::whereIn('id_estado',[1,2])->orderby('id_tipourgencia','desc')->orderBy('created_at','DESC')->get();[m
                 $data['tipocitas']    = TipoCita::orderBy('created_at','DESC')->paginate(10);[m
                 $data['otros']        = Cita::where('id_tipocita',2)->count();[m
                 $data['estados']    = Estado::where('tipo',1)->where('status',1)->pluck('name','id');[m
