<html>
<head>
    <title>Notificación de Subsanación</title>
    <style>
    header {
            position: fixed;
            text-align: center;
            }
    body {
            margin-top: 3cm;
            margin-left: 1cm;
            margin-right: 1cm;
            margin-bottom: 2cm;
        }
        img{
            width: 450px;
        }
    </style>
</head>
<body>
<header>
    <img src="{{ public_path('/img/logo/sindi.png') }} ">
</header>

<main>

<div class="content-body">
    <!-- app invoice View Page -->
    <section class="invoice-view-wrapper">
        <div class="row">
            <!-- invoice view page -->
            <div class="col-xl-9 col-md-8 col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="card-body pb-0 mx-25">
                    
                            <div class="container">
                                <div class="row">
                                    <div class="col">
                                    
                                    </div>
                                </div>

                                <!-- logo and title -->

                                <div style="text-align: justify; class="col-12 font-weight-bold">
                                    </br>
                                    <div>
                                       
                                    <p class="text" style="text-align: justify;">
                                     De conformidad a los artículos 18 y 72 de la Ley de Procedimientos Administrativos, a Licenciado (a)
                                     {{ $proyecto->cita->nombre_notario }} se le <strong> NOTIFICA </strong> resolución con prevención íntegra y expediente
                                      digitalizado que contiene <strong> OBSERVACIONES </strong>, de fecha 	<strong>{!! fecha_firmada_bysindica($proyecto->id) !!} </strong>,  emitidas en expediente
                                       con referencia {{ $proyecto->referencia }}, correspondiente a Diligencias de {{ $proyecto->servicio->name }} según detalle adjunto.

                                      <br><br>

                                        Para continuar con su trámite, deberá solicitar cita al correo electrónico señalado
                                        <strong> djv.sindicatura.amss2020@gmail.com </strong>, par que posteriormente se envié cita con fecha y hora para 
                                         presentarse a entregar la documentación solicitada en las oficinas de atención al usuario de 
                                         Jurisdicción Voluntaria de esta Municipalidad, agradeciendo su puntualidad y colaboración de
                                          cumplir con lo indicado.

                                        <br><br>
                                        Una vez sea subsanado lo solicitado, en un plazo máximo de veinte días hábiles se emitirá la 
                                        resolución correspondiente conforme lo dispuesto en el artículo 89 inciso 3° de la Ley de 
                                        Procedimientos Administrativos,

                                        <br><br>
                                        
                                        En la ciudad de San Salvador, a las {!! numero_letra(date('H')) !!}  horas con {!! numero_letra(date('i')) !!}  minutos del día {{dia()}}  de {{mes()}} del {{ date('Y') }};
                                        notifique la resolución adjunta, que en texto íntegro es conforme con su original con el cual se 
                                        confronto; realizada por medio electrónico designado para ello el día de la presentación.  

                                        <br><br>

                                        Favor confirmar de recibido el presente correo, para efecto de ser incorporado al expediente.
                                    </div>
                                    

        
                                </div>

                            </div>
                        </div>
                    </div>
                </div>



    </section>
</div>
</main>

<footer>
<img style="margin-left:400px;width: 150px!important; height:auto" src={{ public_path('/img/logo/sello_sindicatura_.jpg') }}>
</footer>
</body>
</html>