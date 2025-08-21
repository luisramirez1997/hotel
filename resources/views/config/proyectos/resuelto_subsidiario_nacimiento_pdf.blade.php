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

                <br><br>
           
                Que se me ha conferido audiencia en las Diligencias de Jurisdicción Voluntaria, 
                <b><u> sobre subsidiario de partida de {{ $mi_tramite->tramite->name  }}</u></b>
                 del señor <b> {{ $partida ? $partida->nombre_segun_partida : 'SIN PARTIDA' }}</b>, en la cual comparece en carácter personal,
                 para que se ordene en resolución final el establecimiento subsidiario el nacimiento del señor (nombre de la persona a inscribir).
                            
                                    <br><br>
                Haciendo constar que el señor: (nombre y datos acreditados en la diligencia de la persona a inscribir),
                  sexo, nació a las ------horas con -------- minutos del día ----- de ------ del año mil 
                  novecientos noventa y ------, en Hospital -----------,  jurisdicción de San Salvador,
                   departamento de San Salvador, hijo de la señora -----------, de ------------ años de edad en la 
                   fecha del nacimiento del solicitante, profesión u oficio, originaria de ----------, 
                   Departamento de ---------- y del domicilio de ---------, Departamento de ------------- y de 
                   nacionalidad Salvadoreña, en aquella época con Cédula de Identidad Personal Número ---------------, 
                   actualmente portadora de su Documento Único de Identidad número ------------.


                                    <br><br>
                En consecuencia, de conformidad a lo establecido en el artículo doce de la Ley del Ejercicio Notarial
                 de la Jurisdicción Voluntaria y Otras Diligencias, contesto la referida audiencia en el sentido que
                 <b> NO ME OPONGO, </b>a sus pretensiones, ya que fueron probados los extremos de su petición, por lo
                  que a usted, <b> PIDO: </b>  a) me tenga por parte en el carácter que comparezco; 
                  b) que renuncio al resto del término que me corresponde c) se tenga evacuada la audiencia conferida 
                  en los términos antes relacionados; y d) se continúe con el trámite de ley.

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
        {!!   espacios($espacios1) !!}

                             
                    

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
                  <p class="text" style="text-align: justify; line-height:30px ;">En  la  Alcaldía  Municipal de San Salvador,
                                         a las diez horas con cuarenta minutos del día  <b>{{dia()}} dias </b> del mes de <b>{{mes()}}</b> del año <b>{{anio()}}</b>.
                                         
                                           Notifiqué a la Licenciada <b> BEATRIZ LEONOR FLAMENCO DE CAÑAS, </b> las presentes diligencias subsidiarias de partida de {{ $mi_tramite->tramite->name }},
                                          a nombre de (nombre de la persona inscrita y si se presenta como interesada otra persona) diligencia con el número de referencia asignado
                                           (N° de referencia Asignado al inicio del trámite). La Licenciada <b> BEATRIZ LEONOR FLAMENCO DE CAÑAS </b> en su carácter de Síndica Municipal de esta ciudad,
                                            se da por enterada y para constancia firma conmigo. 
                                       
                                         <b>DOY FE</b>.  </p><br><br><br><br>  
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