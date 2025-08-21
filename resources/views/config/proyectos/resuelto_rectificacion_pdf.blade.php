<!DOCTYPE html>
<html>

<head>
    <title>Diligencia Resuelta</title>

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
                de esta ciudad según lo compruebo con la fotocopia de credencial de mi personería, la cual agrego debidamente certificada por notario, 
                a usted MANIFIESTO:

                <br><br>
           
                Que se me ha conferido audiencia en las Diligencias de Jurisdicción Voluntaria, <b><u> sobre rectificación de partida de {{ $mi_tramite->tramite->name  }}</u></b> del señor <b> {{ $partida ? $partida->nombre_segun_partida : 'SIN PARTIDA' }}</b>, en la cual comparece en carácter personal, para que se ordene en resolución final la rectificación de la
                                    
                                    <b> partida de {{ $mi_tramite->tramite->name }}  número <b> {{ $partida ? $partida->npartida : 'SIN PARTIDA' }}</b> , libro 
                                    <b>{{$partida ? $partida->libro : 'SIN PARTIDA'}}</b>, folio<b> {{ $partida ? $partida->folio : 'SIN PARTIDA' }}</b> que esta municipalidad 
                                    llevó en el año <b> {{ $partida ? $partida->anio : 'SIN PARTIDA' }}</b>.</b>  En el sentido que se establezca:
                                    <br>
                                   

                                    <br><br>

                                    En el sentido que se consignó erróneamente el (hacer referencia general sobre el error) del inscrito, pidiendo que se establezca:
                          
            </p>
            
            
        </div>
        <!-- invoice view page -->
        <div class="col-xl-9 col-md-8 col-12">
            <div class="card">
                <div class="card">
                    <!-- datatable start -->
                    <div style="margin-left:5%; margin-top:30px;margin-botton:0px; text-align:justify ">

                                                    <P>
                                                       Que el nombre correcto del padre del interesado es <b>{{$correcto}}</b> 
                                                       y no <b>{{$incorrecto}}</b>, como erróneamente se consignó. 
                                                     </P>
                                                
                                                @foreach($mis_observaciones as $value)
                                              
                                                <p>{!!   array_values($value)[0] !!}</p>
                                               @endforeach


                                        

                    </div>
                </div>
            </div>
        </div>
        {!!   espacios($espacios) !!}

                             
                    <p
                            style="text-align:justify; font-size:17px; margin-bottom: -1rem;  font-weight: 400; color: #000000;">

                                                 En consecuencia, de conformidad a lo establecido en el artículo once de la Ley del Ejercicio Notarial de la Jurisdicción Voluntaria y Otras Diligencias, 
                                                 contesto la referida audiencia en el sentido que <b>NO ME OPONGO</b>, a sus pretensiones, ya que fueron probados los extremos de su petición, por lo que a usted,
                                                 <b>  PIDO:</b> : a) me tenga por parte en el carácter que comparezco; b) que renuncio al resto del término que me corresponde c) se tenga evacuada la audiencia conferida en los
                                                 términos antes relacionados; y d) se continúe con el trámite de ley.
                                           
                                                  <br><br>
                                                    Señalo para que se me notifique en las oficinas de Sindicatura de la Alcaldía Municipal de San Salvador, ubicada entre la Avenida Cuscatancingo y la novena calle oriente, número trescientos veinte.  
                                                        <br><br>
                                                    San Salvador, a los <b>{{dia()}} dias </b> del mes de <b>{{mes()}}</b> del año <b>{{anio()}}</b>.<br><br><br><br>                

                   </p> 
 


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
                                         
                                         Notifiqué a la Licenciada BEATRIZ LEONOR FLAMENCO DE CAÑAS, las presentes diligencias de rectificación de la partida de {{ $mi_tramite->tramite->name }} número
                                         <b> {{$partida ? $partida->npartida : 'SIN PARTIDA'}}</b> , libro <b> {{$partida ? $partida->libro : 'SIN PARTIDA'}}</b> , folio 
                                         <b> {{$partida ? $partida->folio : 'SIN PARTIDA'}}</b>  que esta municipalidad llevó en el año <b> {{ $partida ? $partida->anio : 'SIN PARTIDA' }}</b> a nombre del señor  
                                         <b> {{$partida ? $partida->nombre_segun_partida : 'SIN PARTIDA' }}</b> diligencia con el número de referencia asignado 
                                         <b>{{ $proyecto ? $proyecto->referencia : 'SIN PARTIDA'}}</b>. La Licenciada <b>BEATRIZ LEONOR FLAMENCO DE CAÑAS</b> en su carácter de Síndica Municipal de esta ciudad, se da por enterada y para constancia firma conmigo. <b>DOY FE</b>.  </p><br><br><br><br>  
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