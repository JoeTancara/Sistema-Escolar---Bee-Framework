<?php

    require_once ('../libreria/dompdf/autoload.inc.php'); // //lib
    

    use Dompdf\Dompdf;
    use Dompdf\Options;

    $conect = new Db();

    $query= $conect->connect()->query('SELECT numero, nombres, email FROM usuarios');
    $query->execute();

    //$datos=$query->fetchAll(PDO::FETCH_ASSOC);

    if($conect->connect()){
        echo 'si';
    }




$html='<style>
        h1{
         color:red;
        }
        </style>
<body>
    <h1>LISTADO PROFESOR</h1>
    
    <table class="">
        <tr>
        <td class="">Numero</td>
        <td class="">Nombre</td>
        <td class="">Email</td>
        </tr>
    </table>

</body>';



$options = new Options();
$options-> setIsRemoteEnabled(true);
$options-> set('defaultFont', 'Courier');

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

