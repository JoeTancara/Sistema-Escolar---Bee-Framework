<?php

class loginController extends Controller
{
  function __construct()
  {
    if (Auth::validate()) {
      Flasher::new('Ya hay una sesión abierta.');
      Redirect::to('home/flash');
    }
  }

  function index()
  {

    $data =
      [
        'title'   => 'Ingresar a tu cuenta',
        'padding' => '0px'
      ];

    View::render('index', $data);
  }
  function recuperacion()
  {

    $data =
      [
        'title'   => 'Recuperacion de contraseña',
      ];

    View::render('recuperacion', $data);
  }

  function post_recuperacion(){
    try {
      if(!check_posted_data(['email', 'csrf'], $_POST) || !Csrf::validate($_POST['csrf']))
      {
      throw new Exception(get_notificationes()); 
      }
      //DATA PASADO EL FORMULARIO
      $email =clean($_POST['email']);

      //VERIFICAR SI EXISTE EL USUARIO
      if(!$user=usuarioModel::by_email($email)){
        throw new Exception('El correo electronico no es valido.');
      }
      //SE ENVIA EL EMAIL  DE CAMBIO DE CONTRASEÑA
      mail_recuperacion_contrasena($user['id']);
      Flasher::new(sprintf('Hemos enviado un correo electronico a <b>%s</b> para actualizar tu contraseña. ', $email), 'success');
      Redirect::back();
    } catch (Exception $e) {
      Flasher::new($e->getMessage(), 'danger');
      Redirect::back();
    }catch(PDOException $e)
    {
      Flasher::new($e->getMessage(),'danger');
      Redirect::back();
    }catch(PDOException $e){
      Flasher::new($e->getMessage(), 'danger');
      Redirect::back();
    }
  }


  function post_login()
  {
    try {

      if (!Csrf::validate($_POST['csrf']) || !check_posted_data(['email', 'csrf', 'password'], $_POST)) {
        Flasher::new('Acceso no autorizado.', 'danger');
        Redirect::back();
      }

      // Data pasada del formulario
      $email  = clean($_POST['email']);
      $password = clean($_POST['password']);

      //Verificar si el email es valido
      if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('El correo electronico no es valido.');
      }

      //Verificar el usuario que exista con ese email
      if (!$user = usuarioModel::by_email($email)) {
        throw new Exception('las credenciales no son correctas.');
      }

      // Información del usuario loggeado, simplemente se puede reemplazar aquí con un query a la base de datos
      // para cargar la información del usuario si es existente

      if (!password_verify($password. AUTH_SALT, $user['password'])) {
        throw new Exception('las credenciales no son correctas.');
      }

      //VALIDAR STATUS DEL UISUARIO
      if (!$user['status'] === 'pendiente') {
        mail_confirmar_cuenta($user['id']);
        throw new Exception('Confirma tu dirección de correo electronico por favor. ');
      }

      // Loggear al email
      Auth::login($user['id'], $user);
      Redirect::to('dashboard');
    } catch (Exception $e) {
      Flasher::new($e->getMessage(), 'danger');
      Redirect::back();
    } catch (PDOException $e) {
      Flasher::new($e->getMessage(), 'danger');
      Redirect::back();
    }
  }

  function activate()
  {
    try {
      if (!check_get_data(['email', 'hash'], $_GET)) {
        throw new Exception('El enlace de activacion  no es valido. ');
      }
      //DATA PASADO EL URL
      $email  = clean($_GET["email"]);
      $hash   = clean($_GET["hash"]);

      //VERIFICAR QUE EXISTA EL USUARIO CON ESE EMAIL
      if (!$user = usuarioModel::by_email($email)) {
        throw new Exception('El enlace  de activacion  no es valido. ');
      }

      $id      = $user['id'];
      $nombre  = $user['nombres'];
      $status  = $user['status'];
      $db_hash = $user['hash'];

      //VERIFICAR EL HASH DEL USUARIO Y EL STATUS
      if ($hash !== $db_hash) {
        throw new Exception('El enlace de activacion no es valido. ');
      }

      //VALIDAR EL STATUS DEL USUARIO
      if ($status !== 'pendiente') {
        throw new Exception('El enlace de activacion no es valido. ');
      }

      //ACTIVAR CUENTA
      if (usuarioModel::update(usuarioModel::$t1, ['id' => $id], ['status' => 'activo']) === false) {
        throw new Exception(get_notificationes(3));
      }
      Flasher::new(sprintf('Tu correo electronico ha sido activado con exito <b>%s</b>, ya puedes iniciar sesión. ', $nombre), 'success');
      Redirect::to('login');
    } catch (Exception $e) {
      Flasher::new($e->getMessage(), 'danger');
      Redirect::to('login');
    } catch (PDOException $e) {
      Flasher::new($e->getMessage(), 'danger');
      Redirect::to('login');
    }
  }
  function password()
  {
    if(!check_get_data(['token','id'], $_GET)){
      Flasher::new(get_notificationes(), 'danger');
      Redirect::to('login');
    }
    //ALMACENAR LA INFORMACION
    $id     = clean($_GET["id"]);
    $token  =clean($_GET["token"]);

    //VALIDAR LA EXISTENCIA DEL TOKEN EN LA BASE DE DATOS
    $sql ='SELECT u. *
    FROM usuarios u
    JOIN post p ON p.id_usuario = u.id AND p.tipo = "token_recuperacion"
    WHERE u.id = :id AND p.contenido = :token';

    if(!usuarioModel::query($sql, ['id' => $id, 'token' =>$token]))
    {
      Flasher::new(get_notificationes(), 'danger');
      Redirect::to('login');
    }

    $data =
      [
        'title'   => 'Actualiza tu contraseña',
        'token' =>$token,
        'id'    =>$id
      ];

    View::render('password', $data);
  }
  function post_password(){
    try{
      if(!check_posted_data(['csrf','password', 'conf_password', 'id', 'token'], $_POST) || !Csrf::validate($_POST['csrf'])){
        throw new Exception(get_notificationes());
      }
      //DATA PASADO EL FORMULARIO
      $id         = clean($_POST["id"]);
      $token      = clean($_POST["token"]);
      $password   = clean($_POST["password"]);
      $conf_password = clean($_POST["conf_password"]);
    
    //VALIDAR QUE EXISTA EL TOKEN EN  LA BASE DE DATOS
    $sql = 'SELECT u. *.
    p.id AS id_post
    FROM usuarios u
    JOIN post p ON p.id_usuario = u.id AND p.tipo ="token_recuperacion"
    WHERE u.id = :id AND p.contenido = :token';
    if(!$posts =usuarioModel::query($sql,['id'=>$id, 'token' => $token])){
      throw new Exception(get_notificationes());
    }
    $post = $posts[0];
    //VERIFICAR LA CONTRASEÑA
    if(strlen($password)< 5){
      throw new Exception('La contraseña es demasiado corta.');
    }
    //VERIFCAR IGUALDAD
    if($password !== $conf_password){
      throw new Exception('Las contraseñas no coinsiden.');  
    }
    $data =
    [
      'password' => password_hash($password.AUTH_SALT,PASSWORD_BCRYPT)
    ];
    //SE ACTUALIZA EL REGISTRO 
    if(!usuarioModel::update(usuarioModel::$t1, ['id' => $id],$data)){
      throw new Exception(get_notificationes(3));
    }
    //SE ENVIO EL EMAIL DE CAMBIO DE CONTRASEÑA
    $usuario =usuarioModel::by_id($id);
    $body    =sprintf('Tu contraseña ha sido actualizada con exito, si tu no realizaste esta accion, comunicate con la administracion de %s', get_sitename());
    send_email(get_siteemail(), $usuario['email'],'Tu contraseña ha sido actualizada', $body, 'Se han realizado cambios en tu contraseña.');
  
    //BORRAMOS EL REGISTRO DEL TOKEN
    postModel::remove(postModel::$t1,['id' => $post['id_post']]);

    Flasher::new('Tu contraseña ha sido actualizada con exito. ', 'success');
    Redirect::to('login');
  }catch(Exception $e){
    Flasher::new($e->getMessage(), 'danger');
    Redirect::back();
  }catch(PDOException $e){
    Flasher::new($e->getMessage(), 'danger');
    Redirect::back();
  }
}
}