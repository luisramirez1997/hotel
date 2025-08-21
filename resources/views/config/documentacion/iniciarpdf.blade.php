<html>
<head>
    <title>{{ $nombre }}</title>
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
                                        <p>SEÑOR(A) : {{ $cita->nombre_interesado}}</p>
                                         <p>Buen día,</p>

                                        <p class="text" style="text-align: justify;">
                                                                              
                                            Por este medio se le notifica <strong>CITATORIO</strong> en el medio electrónico señalado, a partir de lo dispuesto en el 
                                            artículo 18 de la Ley de Procedimientos Administrativos, para presentarse a la Oficina de Sindicatura, segundo
                                             nivel, contiguo a Secretaría Municipal, a <strong> INICIAR TRAMITE </strong>correspondiente a Diligencias de {{ $servicio->description }} . 
                                             <br>Numero de Cita {{ $cita->numero_referencia }}. <br><br>

                                            El costo de dicho trámite es de ${{ $servicio->costo }} y $3.50 PGR según lo regulado en la Ordenanza Reguladora
                                            de las Tasas por Servicios Municipales, de la ciudad de San Salvador, y se le entregará mandamiento de pago al momento de presentarse, 
                                            <strong> por indicaciones del PAE deberá traer copia del NIT del interesado para que sea generado el cobro</strong>
                                        </p>



                                        <div style="text-align: left; margin-top:30px; margin-bottom:30px;">
                                            <p>{{'Fecha: '.fecha_dia($horas ? $horas->fecha_agendada : 1) }}</p>
                                            </br>

                                            <p>{{  'Hora: '.hora($horas ? $horas->fecha_agendada : 1)  }}</p>
                                        
                                        </div>

                                        Deberá presentar la diligencia completa en original, fotocopia y escaneado (llevarla en USB) o enviarla previamente 
                                        al correo djv.sindicatura.amss2020@gmail.com e indispensable proporcionar correo electrónico para recibir notificaciones.
                                        

<br>
                                        <p style="text-align: justify;">
                                        <strong>
                                               INDISPENSABLE: </strong> Se agradece su puntualidad y colaboración con las medidas indicadas de conformidad al Art. 17 
                                               numerales 4 y 5 de la Ley de Procedimientos Administrativos <strong>presentándose a la hora indicada. </strong> Deberá 
                                               mostrar esta cita al agente del CAM al momento de ingresar al portón de acceso a usuarios, para evitar realizar la fila y
                                                generar atrasos en las citas generadas.
										<p>Favor acusar de recibido el presente correo.</p>
                                        </div>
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