<html>
<head>
<title>Oposición Rectificación</title>

    <style>
                  @page {
                margin: 0cm 0cm;
            }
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

        footer {
                position: fixed;
                bottom: 0cm;
                left: 0cm;
                right: 0cm;
                height: 5cm;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="row">
            <div class="col" style="text-align:center;">
                <img src="{{ public_path('/img/logo/sindi.png') }}" style="width: 300; height: 100px;">
            </div>
        </div>
    </header>

    <!-- <footer>
    <img style="margin-left:400px;width: 150px!important; height:auto" src={{ public_path('/img/logo/sello_sindicatura_.jpg') }}>
    </footer> -->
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

                                <div class="col-12 font-weight-bold" style="margin-top: 50px">
                                    <br>
                                    <div>


                                                    <p class="text"  style="text-align: justify; font-size:20px ;line-height:50px;">
                                                         En la Alcaldía Municipal de San Salvador, {{ $hora_resolucion }} {{ $fecha_resolucion }}
                                                         Notifiqué a la <b>Licenciada BEATRIZ LEONOR FLAMENCO DE CAÑAS</b>,
                                                          las presentes diligencias de rectificación de la, la partida de {{ $mi_tramite->tramite->name }} <b>
                                                          {{ $partida ? $partida->npartida : 'SIN PARTIDA' }},</b>  
                                                            libro <b> {{ $partida ? $partida->libro : 'SIN PARTIDA' }}</b>,
                                                             folio <b>  {{ $partida ? $partida->folio : 'SIN PARTIDA' }}</b> que esta municipalidad llevó en
                                                            el año <b>  {{ $partida ? $partida->anio : 'SIN PARTIDA' }}</b> 
                                                            a nombre de <b> {{ $interesado }}</b> 
                                                            diligencia con el número de referencia asignado <b>{{ $proyecto->referencia }}</b>.
                                                             La Licenciada <b>BEATRIZ LEONOR FLAMENCO DE CAÑAS</b> en su carácter de
                                                        Síndica Municipal de esta ciudad, se da por enterada y para
                                                        constancia firma conmigo. <b>DOY FE</b>. </p><br><br><br><br>
                                                    <p style="text-align: center;">
                                                    {!!   espacios(3) !!}
                                                    
                                                    <b>LICDA. BEATRIZ LEONOR FLAMENCO DE CAÑAS </b>
                                                    
                                                    <br>
                                                        Sindica Municipal</p>


                                                </div>

                                                <p style="text-align:justify; font-size:12px; font-family: 'Rubik', Helvetica, Arial, serif;margin-bottom: -1rem;  font-weight: 400; color: #000000;">
                                                    
                                                    {!!  iniciales_asignados($proyecto->id) !!}</p> <br>


                                    </div>
                                </div>
                                <br>



                            </div>
                        </div>
                    </div>
                </div>



    </section>
</div>
</main>


</body>
</html>