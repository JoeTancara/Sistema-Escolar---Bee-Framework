<?php

    require_once('app/libreria/dompdf/autoload.inc.php');

    use Dompdf\Dompdf;
    use Dompdf\Options;

    $conect = new Db();
    $query= $conect->connect()->query('SELECT rol, nombres, ci, email, telefono FROM usuarios Where rol="profesor"');
    $query->execute();
    $datos=$query->fetchAll(PDO::FETCH_ASSOC);

    $img=get_image('logo_150.png');
$html='<style>
        body{
        font-family:"Times New Roman", serif;
        }
        table {
          font-family:"Times New Roman", serif;
          border-collapse: collapse;
          width: 100%;
          }

          td{
          border: 1px solid #dddddd;
          text-align: left;
          font-size: 11px;
          padding: 8px;
          } 

          th {
          border: 1px solid #dddddd;
          text-align: left;
          font-size: 11px;
          padding: 8px;
          }

          tr {
           
          }
          
          thead{
             border: 2px solid #dddddd;
            background:#33A2FF;
          }
        h1{
         color:black;
         text-align: center;
        }
        h2{
          color:black;
          text-align: center;
         }
        </style>
<body>
<table class="table table-bordered">
  <tr border="0px">
    <td class="">  <img src="'.$img.'" width="100px"/></td>
    <td class="">    <h1>U.E. TECNICO HUMANISTICO</h1><h1>DR. ANICETO ARCE "B"</h1></td>
  </tr>
</table> 
    <h2>LISTA DE TODOS LOS PROFESORES</h2>   

    <hr> 
    <table class="table table-bordered" border="1px">
        <thead>
          <tr>
          <td class="">CARGO</td>
          <td class="">NOMBRE COMPLETO</td>
          <td class="">CI</td>
          <td class="">CORRO ELECTRONICO</td>
          <td class="">TELEFONO</td>
          </tr>
        </thead>';
        foreach ($datos as $item) {
      $html .='<tbody>
                <tr>
                <td class="">'.$item['rol'].'</td>
                <td class="">'.$item['nombres'].'</td>
                <td class="">'.$item['ci'].'</td>
                <td class="">'.$item['email'].'</td>
                <td class="">'.$item['telefono'].'</td>
                </tr>
               </tbody>';
        }

        
  $html .=  '</table>

</body>';



$options = new Options();
$options-> set('isRemoteEnabled', TRUE);
$options-> set('defaultFont', 'Times New Roman');

$dompdf = new Dompdf($options);

utf8_decode($html);
$dompdf->loadHtml($html);
//(h-> landscape ) y (v->portrait)
$dompdf->setPaper('A4', 'portrait');

ini_set('memory_limit', '128M');

$dompdf->render();

$dompdf->stream('listado_de_docentes.pdf');

header('Content-type: application/pdf');

echo $dompdf->output();

