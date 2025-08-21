<!DOCTYPE html>
<html>

<head>
    <title>Resuelto Subsidiario {{ $mi_tramite->tramite->name }} </title>

    <head>
        <style>

            .page-break {
                page-break-after: always;
            }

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

        <div class="col-12 font-weight-bold"  style="font-size:17px">
          <p style="text-align:left;">{{ $proyecto->cita->numero_referencia }} </p>
            <!-- <p style="text-align:right;">San Salvador, {{ fecha_dia(date('d-m-Y')) }}  </p> -->
        
            <p
                style="text-align:justify; font-size:17px; font-family: 'Rubik', Helvetica, Arial, serif;margin-bottom: 1.5rem;  font-weight: 600; color: #000000;">
                REFERENCIA: {{ $proyecto->referencia }}.
                <br><br>
                NOTARIO:  {{ $proyecto->cita->nombre_notario }}.</p>
            

            <p
                style="text-align:justify; font-size:17px; margin-bottom: -1rem;  font-weight: 400; color: #000000;">

                <b>BEATRIZ LEONOR FLAMENCO DE CAÑAS</b>, mayor de edad, Abogada y notario, de este domicilio,  actuando en mi calidad de SÍNDICA MUNICIPAL, 
                de esta ciudad según lo compruebo con la fotocopia de credencial de mi personería, 
                la cual agrego debidamente certificada por notario, 
                a usted MANIFIESTO:

                <br>
           
               
                Que se me ha conferido audiencia en las Diligencias de Jurisdicción Voluntaria, sobre subsidiario de 
                partida de defunción del señor (nombre de la persona fallecida) comparece la señora
                 (nombre de la persona que comparece) en carácter de (hermana, padre, hijo, cónyuge, etc.)
                  sobreviviente del causante, para que se ordene en resolución final el establecimiento 
                  subsidiario de muerte del señor (nombre de la persona a inscribir).
               
                <br><br>
           
                Haciendo constar que el señor: (nombre del causante), de ------ años de edad al momento de su 
                defunción, sexo -------, Salvadoreño, (Estado familiar), (profesión u oficio), originario de la ciudad 
                y departamento de -----, y del domicilio de -----, departamento de San Salvador, con Documento
                 Único de Identidad Número ---------------; expedido el --- de ---- del año -----y con fecha 
                 de expedición el día ----- de ---- del año dos mil -----; hijo de la señora---------, vendedor,
                  originario de San Miguel y de --------------,  (profesión u oficio de la madre), originaria 
                  de -------, --------, ambos del domicilio de --------, Salvadoreños; y falleció a 
                  casusa de -----------, -------, en el Hospital ------------, Municipio de -----------,
                   Departamento de ----------, a las ---------- horas con ---------minutos el día ---------------
                    de octubre del año dos ---------; tal como consta en el Registro de 
                    Defunción otorgado por la Doctora -------------, con Junta de Vigilancia de la 
                    Profesión Medico ----------------.
                           
                    {!!   espacios($espacios1) !!}


                  <br><br>

                  Señalo para que se me <b> notifique </b> en las oficinas de Sindicatura de la Alcaldía Municipal de San
                   Salvador, ubicada entre la Avenida Cuscatancingo y la novena calle oriente, número trescientos veinte.  
                        
                   
                   San Salvador, a los diecinueve días del mes de noviembre del año dos mil veintiuno.  (Fecha de resolución)
            </p>
            
            
        </div>
        <!-- invoice view page -->
        <!-- <div class="col-xl-9 col-md-8 col-12">
            <div class="card">
                <div class="card">
                 
                <div style="margin-left:5%; margin-top:30px;margin-botton:0px; text-align:justify ">

                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Tenetur deserunt ipsum voluptate suscipit adipisci corrupti, at molestias, possimus doloremque voluptatibus consequatur quia repellendus perferendis? Repudiandae quod deserunt minus mollitia eius?</p>

                                        

                    </div>
                </div>
            </div> -->
        <!-- </div> -->

                             
                    

        <div style="text-align:center;">
            
            <p
                style="text-align:center; font-size:medium; font-family: 'Rubik', Helvetica, Arial, serif;margin-bottom: -1rem;  margin-top: 7rem; font-weight: 400; color: #000000;">
                LICDA. BEATRIZ LEONOR FLAMENCO DE CAÑAS</p>

                
            <p
                style="text-align:center; font-size:medium; font-family: 'Rubik', Helvetica, Arial, serif;margin-bottom: -1rem;  font-weight: 400; color: #000000;">
                Síndica Municipal</p> <br>

                <p
                style="text-align:justify; font-size:12px; font-family: 'Rubik', Helvetica, Arial, serif;margin-bottom: -1rem;  font-weight: 400; color: #000000;">
               
                {!!  iniciales_asignados($proyecto->id) !!}</p> <br>
         
                  <!-- este es la segunda pagina  -->

                  {!!   espacios($espacios2) !!}

                  <div style="margin-top: 60px;">

                  <p class="text" style="text-align: justify; line-height:30px ;">
                  
                  En  la  Alcaldía  Municipal de San Salvador, a las catorce horas con veinticuatro minutos
                   (hora de entrega del documento para su revisión. Si han subsanado posteriormente al inicio de las diligencias se tomara ese día y hora)  
                   del día veintiséis de octubre de dos mil veintiuno (Día en el que se reciben los documentos y si han subsanado se tomara ese día y hora).
                    Notifiqué a la Licenciada <b> BEATRIZ LEONOR FLAMENCO DE CAÑAS, </b> las presentes diligencias subsidiarias de partida de defunción,  a nombre de (nombre de la persona inscrita y la persona interesada) 
                    diligencia con el número de referencia asignado (N° de referencia Asignado al inicio del trámite). La Licenciada <b> BEATRIZ LEONOR FLAMENCO DE CAÑAS </b> en su carácter de Síndica Municipal de esta ciudad,
                     se da por enterada y para constancia firma conmigo. DOY FE.  

                                       </p><br><br><br><br>  
                                         <p
                                        style="text-align:center; font-size:medium; font-family: 'Rubik', Helvetica, Arial, serif;margin-bottom: -1rem;  margin-top: 7rem; font-weight: 400; color: #000000;">
                                        LICDA. BEATRIZ LEONOR FLAMENCO DE CAÑAS</p><br>
                                    </div>
                <p
                style="text-align:justify; font-size:12px; font-family: 'Rubik', Helvetica, Arial, serif;margin-bottom: -1rem;  font-weight: 400; color: #000000;">
               
                {!!  iniciales_asignados($proyecto->id) !!}</p> <br>
                  
                


        </div>
    </main>
</body>

</html> 