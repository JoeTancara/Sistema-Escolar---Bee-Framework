<?php

use Dompdf\Dompdf;
use Dompdf\Option;
use Dompdf\Exception as DomExeption;
use Dompdf\Options;

/**
 * Plantilla general de controladores
 * Versión 1.0.2
 *
 * Controlador de profesores
 */
class profesoresController extends Controller {
  function __construct()
  {
    // Validación de sesión de usuario, descomentar si requerida
    
    if (!Auth::validate()) {
      Flasher::new('Debes iniciar sesión primero.', 'danger');
      Redirect::to('login');
    }
    
  }
  
  function index()
  {
 
    if(!is_admin(get_user_role())){
      Flasher::new(get_notificationes(),'danger');
      Redirect::back();
    }

    $data = 
      [
          'title'         => 'Todos los profesores',
          'slug'          => 'profesores',
          'button'        => ['url'=> buildURL('profesores/agregar'),'text'=>'<i class="fas fa-plus"></i>Agregar Profesor'],
          'profesores'    => profesorModel::all_paginated()
      ];
    
    // Descomentar vista si requerida
    View::render('index', $data);
  }

  function ver($numero)
  {
    if(!$profesor = profesorModel::by_numero($numero)){
      Flasher::new('No existe el profesor en la base de datos. ', 'danger');
      Redirect::back();
    }

    //debug(materiaModel::disponibles_profesor($profesor['id']));
    //die;

    $data=
    [
      'title'=> 'Datos personales',
      'slug' =>'profesores',
      'button' => ['url'=>'profesores','text'=>'<i class="fas fa-table"></i>Profesores'],
      'p'   =>$profesor
    ];

    View::render('ver', $data);
  }

  function agregar()
  {
    try {
      if(!check_get_data(['_t'], $_GET) || !Csrf::validate($_GET['_t'])){
        throw new Exception(get_notificationes());
      }

      //Validar el rol
      if(!is_admin(get_user_role())){
        throw new Exception(get_notificationes(1));
      }
      $numero= rand(111111, 999999);

      $data =
      [
        'numero' =>$numero,
        'nombres' => '',
        'apellidos'=>'',
        'nombre_completo' =>'',
        'email' =>'',
        'password' =>'',
        'telefono' => '',
        'ci'    =>'',
        'hash' => generate_token(),
        'rol'=>'profesor',
        'status' =>'activo',
        'creado' =>now()
      ];

      //insertar a la base de datos
      if(!$id = profesorModel::add(profesorModel::$t1,$data)){
        throw new Exception(get_notificationes(2));
      }

      Flasher::new(sprintf('Nuevo profesor <b>%s</b> agregado con existo. ', $numero), 'success');
      Redirect::to(sprintf('profesores/ver/%s', $numero));

    } catch (PDOException $e) {
      Flasher::new($e->getMessage(),'danger');
      Redirect::back();
    }catch (Exception $e) {
      Flasher::new($e->getMessage(),'danger');
      Redirect::back();
    }
  }

  function post_editar()
  {
    try {
      if(!check_posted_data(['csrf','id', 'nombres','apellidos','email','telefono','ci', 'password'], $_POST) || !Csrf::validate($_POST['csrf'])){
        throw new Exception(get_notificationes());
      }

      //Validar el rol
      if(!is_admin(get_user_role())){
        throw new Exception(get_notificationes(1));
      }
      $id = clean ($_POST["id"]);
      if(!$profesor = profesorModel::by_id($id)){
        throw new Exception('no existe profesor en la base de datos.');
        
      }

      $nombres = clean($_POST['nombres']);
      $apellidos = clean($_POST['apellidos']);
      $email = clean($_POST['email']);
      $telefono = clean($_POST['telefono']);
      $ci = clean($_POST['ci']);
      $password = clean($_POST['password']);

      //Validar que el correo sea valido
      if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        throw new Exception('Ingresa un correo electronico valido. ');
      }
      $data =
      [
        'nombres' => $nombres,
        'apellidos'=>$apellidos,
        'nombre_completo' =>sprintf('%s %s', $nombres, $apellidos),
        'email' =>$email,
        'telefono' => $telefono,
        'ci' => $ci
      ];
      //En caso de que se cambie el correo electronico
      if($profesor['email'] !== $email && !in_array($profesor['status'],['pendiente','suspendido'])){
        $data['status']='pendiente';
      }
      //En caso de que se cambie la contraseña
      if(!empty($password) && !password_verify($password.AUTH_SALT,$profesor['password']) ){
        $data['password']= password_hash($password.AUTH_SALT, PASSWORD_BCRYPT);
      }
      //insertar a la base de datos
      if(!profesorModel::update(profesorModel::$t1,['id'=> $id],$data)){
        throw new Exception(get_notificationes(3));
      }

      //volver a cargar informacion del profesor
      $profesor=profesorModel::by_id($id);

      Flasher::new(sprintf('Profesor <b>%s</b> actualizado con existo. ', $profesor['nombre_completo']), 'success');
      Redirect::back();

    } catch (PDOException $e) {
      Flasher::new($e->getMessage(),'danger');
      Redirect::back();
    }catch (Exception $e) {
      Flasher::new($e->getMessage(),'danger');
      Redirect::back();
    }
  }
  function borrar($id)
  {
    try {
      if(!check_get_data(['_t'], $_GET) || !Csrf::validate($_GET['_t'])){
        throw new Exception(get_notificationes());
      }
      //Validar el rol
      if(!is_admin(get_user_role())){
        throw new Exception(get_notificationes(1));
      }

      //VALIDAR AL PROFESOR
      if(!$profesor = profesorModel::by_id($id)){
        throw new Exception('No existe profesor en la base de datos.');
      }
      //BORRAR EL REGISTRO  Y SUS CONXIONES
      if(!profesorModel::eliminar($profesor['id']) === false){
        //throw new Exception('');
      }

      Flasher::new(sprintf('Profesor <b>%s</b> borrado con exito. ', $profesor['nombre_completo']), 'success');
      Redirect::to('profesores');

    } catch (PDOException $e) {
      Flasher::new($e->getMessage(),'danger');
      Redirect::back();
    }catch (Exception $e) {
      Flasher::new($e->getMessage(),'danger');
      Redirect::back();
    }
  }
  function crear_pdf()
  {
    $data = 
    [
      'title' => 'Crear reporte'
    ];
    View::render('crear_pdf', $data);
  }
  function post_crear_pdf()
  {
    try {
      $dowload=true;
     

      $contenido =  '<!DOCTYPE html>
      <html>
        <head>
          <style>
            table{
              width: 100%;
              text-align: center;
            }
          </style>
        </head>
      <body>
      <img src="%s" alt="%s" style="width:100px;"><br>
      
      <h1>Listado de Profesores</h1>
      <h2>Datos Personales<h2>
      <table>
        <thead>
          <tr>
            <th>NOMBRES</th>
            <th>APELLIDOS</th>
            <th>EMAIL</th>
            <th>TELEFONO</th>
            <th>CI</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
          </tr>
        </tbody>
      </table>
    </body>
    </html>';

    $contenido =sprintf($contenido, get_image('logo_150.png'));
    //NOMBRE DEL PDF
    $filename = generate_filename().'pdf';
    //OPCIONES PARA PREVENIR ERRORES CON CARGA DE IMAGENES
    $options = new Options();
    $options->set('isRemoteEnabled', true);
    //INSTANCIANDO LA CLASE
    $dompdf = new Dompdf($options);
    //CARGAR COPNTENIDO HTML
    $dompdf->loadHtml($contenido);
    //FORMATO Y TAMÑAO DEL PDF
    $dompdf->setPaper('A4','portrait');
    //RENDERIZAS HTML COMO PDF
    $dompdf->render();
    //SALIDA PARA DESCARGAR
    $dompdf->stream($filename, ['Attachment'=> $dowload]);

    } catch (Exception $e) {
      Flasher::new($e->getMessage(),'danger');
      Redirect::to('home');
    }catch(DomExeption $e){
      Flasher::new($e->getMessage(),'danger');
      Redirect::to('home');
    }
  }

  
}