@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
        <li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
		<li class="breadcrumb-item active"><a href="/citas"> Citas </a></li>
		<li class="breadcrumb-item active" aria-current="page">Detalle {{ $cita->numero_referencia}}</li>

    </ol>
</nav>
@endsection

@section('content')

<section class="page-user-profile">
    <div class="row">
        <div class="col-12">
            <!-- user profile heading section start -->
            <div class="card">
                <div class="card-content">
                    <!-- user profile nav tabs start -->
                    <div class="card-body">
                        <ul class="nav nav-tabs border-bottom-0 mb-0" role="tablist">
                            <li class="nav-item pb-0">
                                <a class=" nav-link d-flex px-1 active" id="feed-tab" data-toggle="tab" href="#feed" aria-controls="feed" role="tab" aria-selected="true">
                                    <i class="bx bxs-coupon"></i>
                                    <span class="d-none d-md-block">Cita #{{ $cita->numero_referencia }} - 
                                        ingresada por {{$cita->created_by->name }}
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <!-- user profile nav tabs ends -->
                </div>
            </div>
            <!-- user profile heading section ends -->
                <!-- user profile content section start -->
                <div class="row">
                    <!-- user profile nav tabs content start -->
                    <div class="col-lg-9">
                        <div class="tab-content">
                            <div class="tab-pane active" id="feed" aria-labelledby="feed-tab" role="tabpanel">
                                <!-- user profile nav tabs feed start -->
                                <div class="row">
                                    <!-- user profile nav tabs feed left section start -->
                                    <div class="col-lg-4">
                                        <!-- user profile nav tabs feed left section info card start -->
                                        <div class="card">
                                            <div class="card-content">
                                                <div class="card-body">
                                                    <h5 class="card-title mb-1">Información</h5>
                                                    <ul class="list-unstyled mb-0">
                                                        <li class="d-flex align-items-center mb-25">
                                                            <span>{{ $cita->nombre_interesado }}</span>
                                                        </li>
                                                        <li class="d-flex align-items-center mb-25">
                                                            <span>{{ $cita->correo_user }}</span>
                                                        </li>
                                                        <li class="d-flex align-items-center mb-25">
                                                            <span>{{ $cita->telefono }}</span>
                                                        </li>
                                                    </ul>

                                                        <hr> 
                                                <h5 class="card-title mb-1">Notario </h5>
                                                    <ul class="list-unstyled mb-0">
                                                        <li class="d-flex align-items-center mb-25">
                                                            <span>{{ $cita->nombre_notario }}</span>
                                                        </li>
                                                        </ul>

                                                </div>
                                            </div>
                                        </div>
                                        <!-- user profile nav tabs feed left section info card ends -->
                                        <!-- user profile nav tabs feed left section trending card start -->
                                        

                                 @if(agendada($cita->id) )                         

                                        <div class="card">
                                            <div class="card-content">
                                                <div class="card-body">
                                                    <h5 class="card-title mb-1">Opciones</h5>
                                                   

                                                                     <!-- opciones disponbiles para super admin, admin , y notificador solo puede añadir partida -->
                                                         @if(in_array(auth()->user()->id_rol,[1,2]))

                                                                         {!! Form::select('id_resolutor',$resolutores,null,['class'=>'form-control','id'=>'id_resolutor']) !!}

                                                                         <div class="invoice-action-btn mb-2">                                                          
                                                                         </div>
                                                                         <div class="invoice-action-btn">                                                                 
                                                                         <a href="#" type="submit" onclick="asignar({{ $cita->id }})" class="btn btn-block btn-success mt-2" >Asignar</a>

                                                                         <a class="btn btn-block btn-secondary mt-2" href="#"  data-toggle="modal" data-target="#partida" type="submit">Añadir Partida</a>

                                                                         <div class="invoice-action-btn">                                                                 
                                                                        <a class="btn btn-block btn-secondary mt-2" href="#"  data-toggle="modal" data-target="#adjunto" type="submit">Añadir Adjunto</a>
                                                                        </div>   


                                                                         </div>   
                                                                         <!-- solo notificadores pueden añadir partida/ adjuntos -->
                                                         @elseif(in_array(auth()->user()->id_rol,[3]))
                                                              

                                                                         <div class="invoice-action-btn mb-2">                                                          
                                                                         </div>
                                                                         <div class="invoice-action-btn">                                                                 
                                                                         <a class="btn btn-block btn-secondary mt-2" href="#"  data-toggle="modal" data-target="#partida" type="submit">Añadir Partida</a>
                                                                         </div>   

                                                                         <div class="invoice-action-btn">                                                                 
                                                                        <a class="btn btn-block btn-secondary mt-2" href="#"  data-toggle="modal" data-target="#adjunto" type="submit">Añadir Adjunto</a>
                                                                        </div>   

                                                         @endif



                                                </div>
                                            </div>
                                        </div>
                                 @endif
                                    


                                        <div class="card">
                                            <div class="card-content">
                                                <div class="card-body">



                                                    <h5 class="card-title mb-1">Tramites</h5>

                                                    @forelse($mis_tramites as $value)                                                    
                                                    <ul class="list-unstyled mb-0">
                                                        <li class="d-flex align-items-center mb-25">
                                                            <span><strong>{{ $value->referencia }}:  </strong> {{ $value->tramite->name }}</span>
                                                        </li>
                                                    </ul>
                                                    @empty

                                                    <ul class="list-unstyled mb-0">
                                                        <li class="d-flex align-items-center mb-25">
                                                            <span style="text-align: center;" >Sin Tramites</span>
                                                        </li>
                                                    </ul>

                                                    @endforelse

                                                    <hr>

                                                    <div class="card" style="padding: 0; margin: 0;">
                                                        <div class="card-header" style="padding: 0;">
                                                            <h5 class="card-title my-1">Partidas</h5>
                                                            <a class="heading-elements-toggle">
                                                                <i class="bx bx-dots-vertical font-medium-3"></i>
                                                            </a>
                                                            <div class="heading-elements">
                                                                <ul class="list-inline mb-0">
                                                                    <li>
                                                                        <a data-action="collapse">
                                                                            <i class="bx bx-chevron-down"></i>
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <div class="card-content collapse">
                                                            <div class="card-body" style="padding: 0;">
                                                            @forelse($partidas as $value)  
                                                            <a href="/partidas/edit/{{$value->id }}">Editar referencia {{ $value->tramite_referencia }}</a>

                                                            <table>
                                                                <tbody>
                                                                  
                                                                      
                                                                        <td> <span style="text-align: left;" >
                                                                        <b style="font-size:small;font-style:italic">
                                                                        {{ $value->principal ? 'Principal' : 'Secundaria' }}
                                                                     </b></span></td>

                                                                    </tr>

                                                                    <tr>
                                                                        <td> <span style="text-align: left;" ><b>Tramite:</b></span></td>
                                                                        <td><span style="font-size:small;text-align: center;" >{{ $value->tramite->name }}</span></td>
                                                                    </tr>
                                                                    
                                                                    <tr>
                                                                        <td> <span style="text-align: left;" ><b>Nombre:</b></span></td>
                                                                        <td><span style="font-size:small;text-align: center;" >{{ $value->nombre_segun_partida }}</span></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td> <span style="text-align: left;" ><b>Libro:</b></span></td>
                                                                        <td><span style="font-size:small;text-align: center;" > {{ $value->libro }}</span></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td> <span style="text-align: left;" ><b>Folio:</b></span></td>
                                                                        <td><span style="font-size:small;text-align: center;" > {{ $value->folio }}</span></td>
           
                                                                    </tr>
                                                                    <tr>
                                                                        <td> <span style="text-align: left;" ><b>Año:</b></span></td>
                                                                        <td><span style="font-size:small;text-align: center;" > {{ $value->anio }}</span></td>
                                                                    </tr>
                                                                </tbody>

                                                            </table>    
                                                            <p style="font-size:small;font-style:italic"> {{ $value->description }}</p>
                                                            @empty

                                                            <ul class="list-unstyled mb-0">
                                                                <li class="d-flex align-items-center mb-25">
                                                                    <span style="text-align: center;" >Sin Partidas</span>
                                                                </li>
                                                            </ul>

                                                            @endforelse
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <hr>


                                                    <div class="card" style="padding: 0; margin: 0;">
                                                        <div class="card-header" style="padding: 0;">
                                                            <h5 class="card-title my-1">Adjuntos</h5>
                                                            <a class="heading-elements-toggle">
                                                                <i class="bx bx-dots-vertical font-medium-3"></i>
                                                            </a>
                                                            <div class="heading-elements">
                                                                <ul class="list-inline mb-0">
                                                                    <li>
                                                                        <a data-action="collapse">
                                                                            <i class="bx bx-chevron-down"></i>
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <div class="card-content collapse">
                                                            <div class="card-body" style="padding: 0;">
                                                            @forelse($documentos as $documento)  
                                                            <a target="_blank" data-toggle="tooltip" title="DESCARGAR" href="/archivos/{{ $documento->archivo }}">{{ $documento->archivo }}</a>
                                                                  <p> Nota: {{ $documento->description }}</p>

                                                                <p style="font-size:small;font-style:italic">
                                                                       Diligencia: {{ $documento->tramite_referencia }}
                                                                    </p>
                                                       <!-- verifico que solo los admins y notificador puedan eliminar los adjuntos -->
                                                        @if ( auth()->user()->id_rol == 1 || auth()->user()->id_rol == 2  || auth()->user()->id_rol == 3 )
                                                       <a href="/documentos/delete_archivo/{{$documento->id}}"  data-toggle="tooltip" title="BORRAR" class="btn btn-icon rounded-circle btn-danger mr-1 mb-1">
                                                           <i class="bx bx-x"></i>
                                                       </a>
                                                       @endif

                                                       <hr>


                    
                                                            @empty

                                                            <ul class="list-unstyled mb-0">
                                                                <li class="d-flex align-items-center mb-25">
                                                                    <span style="text-align: center;" >Sin Adjuntos</span>
                                                                </li>
                                                            </ul>

                                                            @endforelse
                                                            </div>
                                                        </div>
                                                    </div>
                                                    

                                                    <hr>

       


                                                 
                              
                                                </div>
                                                
                                            </div>
                                        </div>

										
                                        <!-- user profile nav tabs feed left section trending card ends -->
                                    </div>
                                    <!-- user profile nav tabs feed left section ends -->
                                    <!-- user profile nav tabs feed middle section start -->
                                    <div class="col-lg-8">
                                        <!-- user profile nav tabs feed middle section post card start -->
                                        <div class="card">
                                            <div class="card-content">
                                                <div class="card-body">
                                                    
                                                    <div class="tab-content pl-0">
                                                        <div class="tab-pane active" id="user-status" aria-labelledby="user-status-tab" role="tabpanel">
                                                            <div class="row">
                                                                <div class="col-12">

                                                                 
                                                                <br><br>                                         

                                                                    {!! Form::textarea('comentario',null,['class'=>'form-control border-0 shadow-none','id'=>'comentario', 'cols'=>'3','rows'=>'3','placeholder'=>'Agregar Comentario']) !!}

                                                                        <hr>
                                                                                <div class="col-12 d-flex justify-content-end ">
                                                                                    <a href="#" type="submit" class="btn btn-outline-primary" onclick="comentario({{ $cita->id }})">Registrar Comentario</a>
                                                                                </div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- user profile middle section blogpost nav tabs card ends -->
                                                </div>
                                                
                                            </div>
                                        </div>
                                        
                                        <!-- user profile nav tabs feed middle section post card ends -->
                                        <!-- user profile nav tabs feed middle section user-4 card starts -->
                                        <div class="card">
                                                <div class="card-content">
                                                <div class="card-body" style="padding-bottom: 0;padding-left: 0; padding-right: 0; padding-top: 0;">                                                    
                                                    <div class="tab-content pl-0">
                                                        <div class="tab-pane active" id="user-status" aria-labelledby="user-status-tab" role="tabpanel">
                                                            <div class="row">
                                                                <div class="col-12">
                                                @if(count($comentarios) > 0)

                                                                    <div id="comments">
                                                                <section class="chat-window-wrapper">

                                                                <div class="card chat-wrapper shadow-none">
                                                                    <div class="card-content">
                                                                        <div class="card-body chat-container" style="background-color:#f1f1f1;background-image: none;">
                                                                            <div class="chat-content">
                                                    
                                                                                <!-- chat card start -->
                                                                                    @foreach($comentarios as $comentario)
                                                                                        
                                                                                            @if($comentario->user->id == auth()->user()->id)
        
        
                                                                                                <div class="chat-avatar">                                                                                         
                                                                                                
                                                                                                    <h6 class="mb-0 text-bold-500">Tú</h6> 
                                                                                                
                                                                                                </div>   
                                                                                                <br>     
                                                                            
                                                                                                <div class="chat">                                                                
                                                                                                    <div class="chat-body">
                                                                                                        <div class="chat-message">
                                                                                                            <p>{{ $comentario->description }}</p>
                                                                                                            <span class="chat-time">{{ $comentario->created_at}}</span>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>                                                                             
            
                                                                                            @else                                                                      
                                                                                            
                                                                                                <div class="chat chat-left">
                            
                                                                                                    <div class="chat-avatar">
                                                                                                    
                                                                                                        <div class="d-inline-block mt-25">
                                                                                                            <h6 class="mb-0 text-bold-500">{{ $comentario->user->name}}</h6>                                                                        
                                                                                                        </div>
                                                                                                    
                                                                                                    </div>
                                                                                                    <br>                                                                        
                                                                                        
                                                                                                    <div class="chat-body">
                                                                                                        <div class="chat-message">
                                                                                                            <p>{{ $comentario->description}}</p>                                                                                    
                                                                                                            <span class="chat-time">{{ $comentario->created_at}}</span>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>                 
                        
                                                                                            @endif
                                                                                        
                                                                                    @endforeach
                                                                                </div>
                                                
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                
                                                        
                                                        
                                                        <!-- chat card ends -->                                            
                                                    </section>
                                                                </div>
                                                    @endif
                                            
                                            
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <!-- user profile nav tabs feed middle section user-4 card ends -->
                                    </div>
                                    <!-- user profile nav tabs feed middle section ends -->
                                </div>
                                <!-- user profile nav tabs feed ends -->
                            </div>
                        </div>
                    </div>
                    <!-- user profile nav tabs content ends -->
                    <!-- user profile right side content start -->
                    <div class="col-lg-3">
                        <!-- user profile right side content birthday card start -->
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    <div class="d-inline-flex">
                                        <h6 class="mb-1 d-flex align-items-center">Fecha y Hora de la Cita</h6>
                                    </div>
                                    <div class="user-profile-birthday-footer text-center text-lg-left">
                                        <p class="mb-0"> 
										{!! fecha_agendada($cita->id) !!}
										</p>

                                        <p class="mb-0"> 
                                        <strong>{{ $cita->description }}</strong>	
                                        </p>

                                        <br>
                                        <!-- pueden agendar cita admin/notificador/recepcionistas -->
                                        @if(in_array(auth()->user()->id_rol,[1,2,3,4])) 
                                        <a class="btn btn-block btn-secondary" href="#"  data-toggle="modal" data-target="#agendar" type="submit">
                                            {!! $cita->ver()  !!}
                                        </a>
                                        
                                        <a class="btn btn-block btn-secondary" href="#"  data-toggle="modal" data-target="#add-tramite" type="submit">
                                            Añadir Tramite
                                        </a>
                                        

                                        @if(agendada($cita->id) && $cita->id_tipocita == 4 )                         

                                        <a  target="_blank" href="/citatorios/iniciar/{{ $cita->id}}" target="blank" class="btn btn-block btn btn-outline-primary">
                                            Citatorio Inicial
                                        </a>
                                        
                                        
                                        @endif
                                        @endif

									<!-- modal -->
									<!-- MODAL PARTE -->
									@include('config.citas.modal')
									<!--  -->
                                                                   
                            </div>
                        </div>
                        <!-- user profile right side content birthday card ends -->
                        
                        <!-- user profile nav tabs feed left section today's events card start -->
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    <h5 class="card-title mb-1">Estado:</h5>
                                    <div class="user-profile-event">
                                        <div class="d-flex align-items-center">
                                            <i class="cursor-pointer bx bx-radio-circle-marked text-red mr-25"></i>
                                            <small>{{ $cita->estados->name}}</small>
                                        </div>
                                        <!-- user profile likes avatar ends -->
                                    </div>
                                    <hr>
                                    @if(auth()->user()->id_rol != 4)

				                    	{!! Form::open(['url'=>['citas/estado','id'=>$cita->id], 'method'=>'put']) !!}

                                            @if(in_array(auth()->user()->id_rol,[1,2,3]))

                                                        <!-- <label for="sucursal">Estado</label> -->


                                                        <!-- {!! Form::select('id_estado',$estados,$cita->estados->id,['class'=>'form-control','id'=>'id_estado']) !!} -->
                                                    
                                                        <!-- <a href="#" type="submit" onclick="procesar({{ $cita->id }})" class="btn btn-block btn-secondary mt-2">Procesar</a> -->
                                            @endif

           
                                               <h5 style="text-align: center;" class="card-title mb-1"> {!! $cita->pagada() !!}</h5>

                                                 <hr>
                                               <!-- verifico que cita este agendada y  no pagada para mostrar boton de validar -->

                                             @if(agendada($cita->id) && $cita->pagada == 0 )                         

                                        
                                                <a href="#" type="submit" onclick="validar({{ $cita->id }})" class="btn btn-block btn-secondary mt-2" >Cita Finalizada</a>
                                                
                                                @elseif(agendada($cita->id) || $cita->pagada <> 0 ||  $partidas->count() == 0) 
                                                <a href="#" type="submit" onclick="no_validar({{ $cita->id }})" class="btn btn-block btn-danger mt-2" >Cita No Finalizada</a> 
                                                


                                             @endif


                                             <a href="#" type="submit" onclick="eliminar({{ $cita->id }})" class="btn btn-block btn-danger mt-2" >Eliminar</a>
                                      
                                        
                                        {!! Form::close() !!}	
                                        

                                                    <!-- valido que cita este agendada,pagada,no sea resolutor,no sea finalizada y que sea para subsanar -->
                                                    @if(agendada($cita->id) && $cita->pagada == 1  && auth()->user()->id_rol != 4 && $cita->id_estado <> 3 && $cita->id_tipocita <> 4  )   
                                                    
                                                        <a href="#"  onclick="finsubsanacion({{ $cita->id }})" class="btn btn-block btn-secondary mt-2" >Finalizar Subsanacion</a>

                                                    @endif

                                                    <!-- vemos que la cita sea de tipo finalizar -->
                                                    <!-- @if($cita->id_tipocita == 4  ) a revisar luego lh

                                                        <a href="#"  onclick="finretiro({{ $cita->id }})" class="btn btn-block btn-secondary mt-2" >Finalizar Cita</a>
                                                
                                                    @endif -->
                                        <!-- verifcamos que la cita este agendada, pagada , y sea diferente de solicitada la cita -->
                                        @if(agendada($cita->id) && $cita->pagada == 1 && $cita->id_estado == 3 )   

                                            <hr>
                                            <h5 class="card-title mb-1">DILIGENCIAS:</h5>
                                            <div class="row">

                                            
                                                @forelse($mis_tramites as $tramite)
                                                   
                                                
                                                    <!-- validamos que no haya algun proyecto ya creado -->
                                                    @if(verproyecto($tramite->referencia))
                                                    <a href="#"  onclick="validar_diligencia({{ $tramite->id }})" class="btn btn-block btn-outline-primary mt-2" data-toggle="tooltip" title="¡Validar!">
                                                    Validación:  {{ $tramite->referencia }}</a>
                                                    </h5>
                                                
                                                    @else
                                                            <a href="/proyectos/verindividual/{{ $tramite->referencia }}" class="btn btn-block btn btn-secondary mt-2" data-toggle="tooltip" title="Ver Diligencia">
                                                            Diligencia: {{ $tramite->referencia }}</a>

                                                    @endif
                                            

                                                @empty
                                                 <h5 class="card-body">Sin Proyectos/Tramites</h5>
                                               
                                                @endforelse
                                            


                                        @endif

                                    @else
                                        <!-- validamos que si es la recepcionista tambien muestre los tramites pero ya con proyecto creado -->

                                            <h5 class="card-title mb-1">DILIGENCIAS:</h5>

                                                          @forelse($mis_tramites as $tramite)
                                                               
                                                            
                                                                <!-- validamos que no haya algun proyecto ya creado -->
                                                                @if(!verproyecto($tramite->referencia))
                                                                    <a href="/proyectos/verindividual/{{ $tramite->referencia }}" class="btn btn-block btn btn-secondary mt-2">
                                                                    Diligencia: {{ $tramite->referencia }}</a>
                                                                @endif
                                                        

                                                            @empty
                                                            <h5 class="card-body">Sin Proyectos/Tramites</h5>
                                                            @endforelse

                                    @endif
                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- user profile right side content ends -->
                </div>
                <!-- user profile content section start -->
            </div>
        </div>
    </section>

@endsection
@section('css_vendor')
<link rel="stylesheet" type="text/css" href="{{ mix('/css/vendor/swiper.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ mix('/css/vendor/pickadate.css') }}">
@endsection

@section('css_page')
<link rel="stylesheet" type="text/css" href="{{ mix('/css/page/search.css') }}">
<link rel="stylesheet" type="text/css" href="{{ mix('/css/page/swiper.css') }}">
<link id="css" rel="stylesheet" type="text/css" href="{{ mix('/css/page/app-chat.css') }}">
@endsection
@section('css_custom')
<link rel="stylesheet" type="text/css" href="{{ mix('/css/custom/daterangepicker.css') }}">
@endsection

@section('js_page')
<script src="{{ mix('/js/page/swiper.min.js') }}"></script>
<script id="js" src="{{ mix('/js/page/app-chat.js') }}"></script>
<script src="{{ mix('/js/vendor/js/forms/repeater/jquery.repeater.min.js') }}"></script>
<script src="{{ mix('/js/scripts/forms/form-repeater.js') }}"></script>
@endsection

@section('js_custom')



<script src="{{ mix('/js/custom/moment.min.js') }}"></script>
<script src="{{ mix('/js/custom/daterangepicker.js') }}"></script>
<script src="{{ mix('/js/vendor/picker.js') }}"></script>
<script src="{{ mix('/js/vendor/picker.date.js') }}"></script>
<script src="{{ mix('/js/vendor/picker.time.js') }}"></script>
<script src="{{ mix('/js/vendor/legacy.js') }}"></script>
<script>
(function(window, document, $) {
    
        $('input[name="fecha_agendada"]').daterangepicker({        
		singleDatePicker: true,
		opens: 'center',
		minDate: moment(),
		applyButtonClasses: "applyBtn btn btn-success",
    	cancelClass: "cancelBtn btn btn-danger",
		locale: {
			format: ('YYYY-MM-DD'),
            separator: " - ",
                    applyLabel: "Aplicar",
                    cancelLabel: "Cancelar",
                    fromLabel: "Desde",
                    toLabel: "Hasta",
                    customRangeLabel: "Custom",
                    daysOfWeek: [
                        "Do",
                        "Lu",
                        "Ma",
                        "Mi",
                        "Ju",
                        "Vi",
                        "Sa"
                    ],
                    monthNames: [
                        "Enero",
                        "Febrero",
                        "Marzo",
                        "Abril",
                        "Mayo",
                        "Junio",
                        "Julio",
                        "Agosto",
                        "Septiembre",
                        "Octubre",
                        "Noviembre",
                        "Diciembre"
                    ]
    }
  });


  var JsonHoras = {!! json_encode($horas) !!};

  let horas2 = [
            [12,0],
            [12,30],
        ];


  $( '.pickatime-min-max').pickatime({
    clear: "Limpiar",
    format: 'H:i',
        min: [8,0],
        max: [15,30],
        disable: horas2,
});
})(window, document, jQuery);

</script>


<script>
    var token = '{{csrf_token()}}';
    var id_cita = '{{$cita->id}}';

   
</script>
<script src="{{ mix('/js/custom/page-search.js') }}"></script>
<script src="/acciones/citas.js"></script>
<script src="/acciones/citaunica.js"></script>





@endsection