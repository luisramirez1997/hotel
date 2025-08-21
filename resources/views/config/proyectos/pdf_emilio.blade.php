<!DOCTYPE html>
<html>

<head>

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
                margin-top: 2cm;
                margin-left: 2cm;
                margin-right: 2cm;
                margin-bottom: 3cm;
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
                bottom: 0cm;
                left: 0cm;
                right: 0cm;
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
                <img src="{{ public_path('/img/backgrounds/header_acta.png') }}" style="width: 250; height:auto">
            </div>
        </div>
    </header>
    <footer>
        <div style="text-align:center;">
            <p
                style="text-align:center; font-size:medium; font-family: 'Rubik', Helvetica, Arial, serif;margin-bottom: -1rem;  margin-top: 5rem; font-weight: 400; color: #000000;">
                Licda. Yesika Carolina Pérez López</p>
            <p
                style="text-align:center; font-size:medium; font-family: 'Rubik', Helvetica, Arial, serif;margin-bottom: -1rem;  font-weight: 400; color: #000000;">
                Encargada del Punto de Atención Ciudadana</p> </br>
        </div>
    </footer>

    <main>

        <div class="col-12 font-weight-bold">
            <p
                style="text-align:justify; font-size:12px; font-family: 'Rubik', Helvetica, Arial, serif;margin-bottom: -0.5rem;  margin-top: 3rem;font-weight: 600; color: #000000;">
                Sr. Javier Enrique Sánchez Martínez.</p>
            <p
                style="text-align:justify; font-size:12px; font-family: 'Rubik', Helvetica, Arial, serif;margin-bottom:  -0.5rem;  font-weight: 600; color: #000000;">
                Departamento de Tesorería.</p>
            <p
                style="text-align:justify; font-size:12px; font-family: 'Rubik', Helvetica, Arial, serif;margin-bottom:  -0.5rem;  font-weight: 600; color: #000000;">
                Especies Municipales.</p>
            <p
                style="text-align:justify; font-size:12px; font-family: 'Rubik', Helvetica, Arial, serif;margin-bottom: 3rem;  font-weight: 600; color: #000000;">
                Presente.</p>

            <p
                style="text-align:justify; font-size:12px; font-family: 'Rubik', Helvetica, Arial, serif;margin-bottom: 1rem;  font-weight: 400; color: #000000;">
                Saludos cordiales :</p>

            <p
                style="text-align:justify; font-size:12px; font-family: 'Rubik', Helvetica, Arial, serif;margin-bottom: -1rem;  font-weight: 400; color: #000000;">
                Remito copia de los recibos ISDEM para la respectiva liquidación de las tarjetas PVC (especies
                municipales), las cuales son utilizadas para la elaboración de los Carné de Identificación Personal que
                se extienden en esta Unidad, así como también los PV anulados.</p> </br>
        </div>
        <!-- invoice view page -->
        <div class="col-xl-9 col-md-8 col-12">
            <div class="card">
                <div class="card">
                    <!-- datatable start -->
                    <div style="margin-left:20%; margin-top:70px;">
                        <table id="table-extended-success" class="table mb-0">
                            <thead>
                                <tr style="width:100px; color: #000000;border: 1px solid black;">
                                    <th style="width:100px;border: 1px solid black;">Fecha</th>
                                    <th style="width:100px;border: 1px solid black;">No. CIP</th>
                                    <th style="width:100px;border: 1px solid black;">No. ISDEM</th>
                                    <th style="width:100px;border: 1px solid black;">No. Recibo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($datos as $dato)
                                    <tr style="height: 0px; text-align:center; color: #000000;border: 1px solid black;">
                                        <td style="border: 1px solid black;">{{ $dato->Fecha }}</td>
                                        <td style="border: 1px solid black;">{{ $dato->carne }}</td>
                                        <td style="border: 1px solid black;">{{ $dato->isdem }}</td>
                                        <td style="border: 1px solid black;">{{ $dato->recibo }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>

</html>