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
                                        <p><b>REF.:{{ $proyecto->referencia }}</b></p>


                                        <p class="text" style="text-align: justify; line-height:20px ;">Alcaldía Municipal de San Salvador,

                                            {{ $hora_resolucion }}
                                            {{ $fecha_resolucion }}
                                                
                                                <br><br>

                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                                                <b><u>HECHOS Y PRETENSIONES</u></b><br><br>


                                                
                                                    Que se me ha conferido audiencia en las Diligencias de Jurisdicción Voluntaria, sobre
                                                    Rectificación de Partida de {{ $mi_tramite->tramite->name }}  de {{ $interesado}},
                                                    compareciendo por medio {{ $compadecer }}
                                                    en carácter de {{ $tipo_poder }},
                                                    para que en resolución final se ordene la 
                                                    rectificación de la partida de {{ $mi_tramite->tramite->name }}  
                                                    número {{ $partida ? $partida->npartida : 'SIN PARTIDA' }}, 
                                                    libro {{ $partida ? $partida->libro : 'SIN PARTIDA' }}, 
                                                    folio {{ $partida ? $partida->folio : 'SIN PARTIDA' }}
                                                    que esta municipalidad llevo en 
                                                    año {{ $partida ? $partida->anio : 'SIN PARTIDA' }} .
                                                    
                                                    Y que en resolución final se haga constar que el nombre correcto
                                                    {{ $nombre_correcto }}
                                                    de la inscrita es 
                                                    {{ $forma_correcto }}
                                                    y no
                                                    {{ $forma_incorrecto }}
                                                    como erróneamente se consignó.


                                                    {!!   espacios($espacios1) !!}

                                                <br><br>


                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                <b><u>ANÁLISIS DE LOS DOCUMENTOS</u></b> 

                                                <br><br>
                                                
                                                    Folio {{ $partida ? $partida->folio : 'SIN PARTIDA'  }}, certificación de partida de {{ $mi_tramite->tramite->name }}  a 
                                                    nombre de {{ $partida ? $partida->nombre_segun_partida : 'SIN PARTIDA' }}
                                                    número {{ $partida ? $partida->npartida : 'SIN PARTIDA' }}, 
                                                    libro {{ $partida ? $partida->libro : 'SIN PARTIDA' }}, 
                                                    folio {{ $partida ? $partida->folio : 'SIN PARTIDA' }}, 
                                                    que esta municipalidad llevo en año {{ $partida ? $partida->anio : 'SIN PARTIDA' }}.


                                                    {{ $analisis }}
                                        
                                                    @foreach($mis_folios as $value)

                                                    <p
                                                            style="text-align:justify; font-size:15px; margin-bottom: -1rem;  font-weight: 400; color: #000000;">
                                                    {{ array_values($value)[0] }}</p>

                                                    <br>
                                                    @endforeach
                                                    
                                                    {!!   espacios($espacios2) !!}
                                                
                                                    <br><br>
                                                <div style="white-space:pre">{{ $proyecto->pruebas }}</div>
                                               
                                     
                                                
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                <b><u>ACTOS DE DECISIÓN</u></b> 
                                                
                                                <br><br>

                                                     Verificadas las mismas se tiene que la solicitante, viene a rectificar la partida de nacimiento,
                                                     defunción o matrimonio de la adolecente  {{ $fundamento }}
                                                 
                                                     
                                                     <br> <br>

                                                    Consecuentemente no es procedente acceder a dicha petición por la vía notarial. Y a tenor de lo 
                                                    preceptuado en los Artículos 36 inc. 3 Constitución de la República, 1, 3 y 23 Ley del Nombre de la
                                                    Persona Natural, 27 de la Ley Transitoria del Registro del Estado Familiar y de los Regímenes
                                                    Patrimoniales del Matrimonio, 11 de la Ley del Ejercicio Notarial de la Jurisdicción Voluntaria y Otras
                                                    Diligencias, y 193 del Código de Familia, la señora Síndica Municipal <b> SE OPONE </b> a las pretensiones del solicitante.

                                                    {!!   espacios($espacios3) !!}

                                                        <br><br>

                                                <div style="white-space:pre">{{ $proyecto->no_procede }}</div>
<!-- 
                                                <div style="page-break-before: always;" > -->
                                                <br><br>


                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                <b><u> DERECHO DE RECURRRIR</u></b>
                                                
                                                <br><br>

                                                     De conformidad a los artículos 16.6, 76, 104, 124 y 132 de la Ley de Procedimientos Administrativos,
                                                    se le informa que cuenta con el plazo de diez días hábiles contados a partir del día siguiente de la
                                                    notificación, para interponer recurso de reconsideración de la presente resolución en la Oficina de
                                                    Recepción de Trámites de Jurisdicción Voluntaria de Sindicatura, recurso que deberá reunir los 
                                                    requisitos del artículo 125 de Ley de Procedimientos Administrativos.
                                                 <br><br><br><br><br>                           

                                               <p style="text-align: center;">
                                                    <b>LICDA. BEATRIZ LEONOR FLAMENCO DE CAÑAS</b>
                                                    <br>
                                                    Sindica Municipal</p>

                                                    
                                                        <p style="text-align:justify; font-size:12px; font-family: 'Rubik', Helvetica, Arial, serif;margin-bottom: -1rem;  font-weight: 400; color: #000000;">
                                                    
                                                        {!!  iniciales_asignados($proyecto->id) !!}</p> <br>

                                                    <div>
                                                       

                                                    {!!   espacios($espacios4) !!}


                                                    <!-- esta parte esta comentada porque se imprime en otra hoja con otro boton por motivos de tamaño -->
                                                    
                                                    <!-- <p class="text"  style="text-align: justify; font-size:20px ;line-height:50px;">
                                                         En la Alcaldía Municipal de San Salvador, {{ $hora_resolucion }} {{ $fecha_resolucion }}
                                                         Notifiqué a la <b>Licenciada BEATRIZ LEONOR FLAMENCO DE CAÑAS</b>,
                                                          las presentes diligencias de rectificación de la, la partida de {{ $mi_tramite->tramite->name }} <b>
                                                          {{ $partida ? $partida->npartida : 'SIN PARTIDA' }},</b> , 
                                                            libro <b> {{ $partida ? $partida->libro : 'SIN PARTIDA' }}</b>,
                                                             folio <b>  {{ $partida ? $partida->folio : 'SIN PARTIDA' }}</b> que esta municipalidad llevó en
                                                            el año <b>  {{ $partida ? $partida->anio : 'SIN PARTIDA' }}</b> 
                                                            a nombre del señor <b> {{ $proyecto->nombre_segun_partida }}</b> 
                                                            diligencia con el número de referencia asignado <b>{{ $proyecto->numero_referencia }}</b>.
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
                                                    
                                                    {!!  iniciales_asignados($proyecto->id) !!}</p> <br> -->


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