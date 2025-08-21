<!DOCTYPE html>
<html>

<head>
    <title>Diligencia Observada</title>

    <head>
        <style>
            /** 
                Set the margins of the page to 0, so the footer and the header
                can be of the full height and width !
             **/
            @page {
                margin: 0cm 0cm;
            }

            /* Define now the real margins of every page in the PDF */
            body {
                margin-top: 3.1cm;
                margin-left: 2cm;
                margin-right: 2cm;
                margin-bottom: 2cm;
            }

            /* Define the header rules */
            header {
                position: fixed;
                top: 0cm;
                left: 0cm;
                right: 0cm;
                height: 3cm;
            }

            /* Define the footer rules */
            footer {
                position: fixed;
                bottom: 2cm;
                left: 2cm;
                right: 2cm;
                height: 5cm;
            }

        </style>
    </head>
</head>

<body>
    <!-- Define header and footer blocks before your content -->
    <header>
        <div class="row">
            <div class="col" style="text-align:center;">
                <img src="{{ public_path('/img/logo/sindi.png') }}" style="width: 300; height: 100px;">
            </div>
        </div>
    </header>

    <main>

        <div class="col-12 font-weight-bold">
          <p style="text-align:left;">{{ $numero_referencia }} </p>
            <p style="text-align:right;">San Salvador, {{ $fecha_resolucion }} </p>
        
             <p
                style=" font-size:15px; margin-bottom: -1rem;  font-weight: 400; color: #000000;">
                NOTARIO:  {{ $proyecto->cita->nombre_notario }} .</p>
             
              <p
                style=" font-size:15px; margin-bottom: -1rem;  font-weight: 400; color: #000000;">
                INTERESADO:{{ $proyecto->cita->nombre_interesado }}</p>

          
                <p
                style=" font-size:15px; margin-bottom: -1rem;  font-weight: 400; color: #000000;">
                APODERADO:  {{ $apoderado }}</p>

           
                <p
                style=" font-size:15px; margin-bottom: -1rem;  font-weight: 400; color: #000000;">
                ASUNTO: {{ strtoupper($asunto) }}  {{ strtoupper($mi_tramite->tramite->name) }}  </p>

                <p
                style=" font-size:15px; margin-bottom: -1rem;  font-weight: 400; color: #000000;">
                REFERENCIA: REF. {{ $proyecto->referencia }}.</p>

            <br>
                <p
                style="text-align:justify; font-size:15px; margin-bottom: -1rem;  font-weight: 400; color: #000000;">

                Verificados los documentos que presenta la (el) licenciada (o) {{ $proyecto->cita->nombre_notario }} 
                <u>previo a emitir la resolución que a derecho corresponda en el presente trámite,</u>
                  todo de conformidad a lo dispuesto en el artículo <b> {{ $articulos_superior }} </b>  de la Ley del Ejercicio Notarial de la Jurisdicción Voluntaria
                   y de Otras Diligencias, se le solicita subsane las siguientes observaciones:
            </p> 
        </div>
        <!-- invoice view page -->
        <div class="col-xl-9 col-md-8 col-12">
            <div class="card">
                <div class="card">
                    <!-- datatable start -->
                    <div style="margin-left:5%; margin-top:30px;margin-botton:0px; text-align:justify ">
                      
                                                 @foreach($mis_observaciones as $value)

                                                 <p
                                                            style="text-align:justify; font-size:15px; margin-bottom: -1rem;  font-weight: 400; color: #000000;">
                                                 {{$loop->iteration}}.   {{ array_values($value)[0] }}</p>

                                                <br>
                                               @endforeach


                                        

                    </div>
                </div>
            </div>
        </div>

                                                  {!!   espacios($espacios) !!}
                             
        <p
                style="text-align:justify; font-size:15px; margin-bottom: -1rem;  font-weight: 400; color: #000000;">

                                            Las diligencias deberán presentarse en original y fotocopia (legible) la cual debe ser fiel y conforme con su
                                                original, con las hojas debidamente foliadas, selladas y firmadas, incorporando todas las actas en orden y
                                                 con su fecha correlativa cumpliendo con las formalidades de ley. Artículos 51 de la Ley de Notariado y{{ $articulos_inferior }}
                                                  de la Ley del Ejercicio Notarial de la Jurisdicción Voluntaria y de Otras Diligencias. Además, deberá 
                                                  presentar este legajo de observaciones.

                                                  <br>
                                                  {!!   espacios($espacios2) !!}

                                                El plazo para subsanar prevenciones es de <b>DIEZ DÍAS HÁBILES</b> de conformidad al artículo 72 de la Ley 
                                                de Procedimientos Administrativos, contados a partir del día siguiente a la notificación por medio
                                                 electrónico de conformidad al artículo 178 del Código Procesal Civil y Mercantil, en caso de requerir
                                                  prórroga, deberá solicitarse por escrito debidamente justificado antes del vencimiento de dicho término.
                                                  Deberá solicitar cita al correo electrónico {{ $email_sindica }} para presentar sus
                                                   correcciones y dar continuidad al presente trámite. Transcurrido el plazo sin subsanar o solicitar 
                                                   prórroga, se procederá conforme a  lo regulado en los Artículos 3 numerales 5 y 6; 72, 80, 88 y 117 
                                                   Ley de Procedimientos Administrativos.



            </p> 
 

                                              
        <div style="text-align:center;">
            
            <p
                style="text-align:center; font-size: 10; font-family: 'Rubik', Helvetica, Arial, serif;margin-bottom: -1rem;  margin-top: 7rem; font-weight: 400; color: #000000;">
                LICDA. BEATRIZ LEONOR FLAMENCO DE CAÑAS</p>
        

            <p
                style="text-align:center; font-size:10; font-family: 'Rubik', Helvetica, Arial, serif;margin-bottom: -1rem; color: #000000;">
                Síndica Municipal</p> <br>

      


            <p
                style="text-align:justify; font-size:12px; font-family: 'Rubik', Helvetica, Arial, serif;margin-bottom: -1rem;  font-weight: 400; color: #000000;">
                       <b>ADVERTENCIA:</b> el presente documento (hoja de observaciones a diligencias notariales), <b>NO ES NI SUPONE O IMPLICA</b> una
                        resolución de procedencia u oposición a las diligencias incorporadas, y se emite en virtud del procedimiento de revisión en 
                        trámites jurídicos brindados por Sindicatura Municipal, conforme la Ordenanza Reguladora de las Tasas por Servicios
                        Municipales de San Salvador vigente.  </p> <br>

                <p
                style="text-align:justify; font-size:12px; font-family: 'Rubik', Helvetica, Arial, serif;margin-bottom: -1rem;  font-weight: 400; color: #000000;">
               
                {!!  iniciales_asignados($proyecto->id) !!}</p> <br>
                  
            
        </div>
    </main>
</body>

</html> 