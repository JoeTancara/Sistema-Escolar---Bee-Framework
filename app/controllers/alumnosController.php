<?php

/**
 * Plantilla general de controladores
 * Versión 1.0.2
 *
 * Controlador de alumnos
 */
class alumnosController extends Controller
{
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
    if (!is_admin(get_user_role())) {
      Flasher::new(get_notificationes(), 'danger');
      Redirect::back();
    }

    $data =
      [
        'title'         => 'Todos los alumnos',
        'slug'          => 'alumnos',
        'button'        => ['url' => buildURL('alumnos/agregar'), 'text' => '<i class="fas fa-plus"></i> Agregar Alumnos'],
        'alumnos'       => alumnoModel::all_paginated()
      ];

    // Descomentar vista si requerida
    View::render('index', $data);
  }

  function ver($id)
  {
    if(!is_admin(get_user_role())){
      Flasher::new(get_notificationes(), 'danger');
      Redirect::back();
    }
    if (!$alumno = alumnoModel::by_id($id)) {
      Flasher::new('No existe el alumno en la base de datos. ', 'danger');
      Redirect::back();
    }

    //debug(materiaModel::disponibles_profesor($profesor['id']));
    //die;

    $data =
      [
        'title' => sprintf('Alumno #%s', $alumno['numero']),
        'slug' => 'alumnos',
        'button' => ['url' => 'alumnos', 'text' => '<i class="fas fa-table"></i> Alumnos'],
        'cursos' => cursoModel::all(),
        'a'   => $alumno
      ];

    View::render('ver', $data);
  }

  function agregar()
  {
    if (!is_admin(get_user_role())) {
      Flasher::new(get_notificationes(), 'danger');
      Redirect::back();
    }
    $data =
      [
        'title'         => 'Agregar alumno',
        'slug'          => 'alumnos',
        'button'        => ['url' => 'alumnos', 'text' => '<i class="fas fa-table"></i> Alumnos'],
        'cursos'       => cursoModel::all()
      ];
    view::render('agregar', $data);
  }

  function post_agregar()
  {
    try {
      if (!check_posted_data(['csrf', 'nombres', 'apellidos', 'email', 'telefono', 'ci', 'password', 'conf_password', 'id_curso'], $_POST) || !Csrf::validate($_POST['csrf'])) {
        throw new Exception(get_notificationes());
      }
      //VALIDAR ROL "  solo administradores pueden hacerlo"
      if (!is_admin(get_user_role())) {
        throw new Exception(get_notificationes(1));
      }

      $nombres           = clean($_POST["nombres"]);
      $apellidos         = clean($_POST["apellidos"]);
      $email             = clean($_POST["email"]);
      $telefono          = clean($_POST["telefono"]);
      $ci                = clean($_POST["ci"]);
      $password          = clean($_POST["password"]);
      $conf_password     = clean($_POST["conf_password"]);
      $id_curso          = clean($_POST["id_curso"]);

      //VALIDAR QUE EL CORRERO SEA VALIDO
      if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Ingresa un correo electronico valido.");
      }
      //VALIDAR NOIMBRE DE USUARIO
      if (strlen($nombres) < 4) {
        throw new Exception("Ingresa un nombre valido.");
      }
      //VALIDAR APELLIDO DE USUARIO
      if (strlen($apellidos) < 5) {
        throw new Exception("Ingresa un apellido valido.");
      }
      //VALIDAR TELEFONO
      if (strlen($telefono) < 8) {
        throw new Exception("Ingresa un telefono valido.");
      }
      //VALIDAR CI
      if (strlen($ci) < 8 ) {
        throw new Exception("Ingresa un ci valido.");
      }
      //VALIDAR CONTRA
      if (strlen($password) < 5) {
        throw new Exception("Ingresa una contraseña mayor a 5 caracteres.");
      }
      //VALIDAR AMBAS CONTRAS 
      if ($password !== $conf_password) {
        throw new Exception("Las contraseñas no son iguales.");
      }
      //VALIDAR ID DEL CURSO O LA EXISTENCIA DEL CURSO
      if ($id_curso === '' || !cursoModel::by_id($id_curso)) {
        throw new Exception("Ingresa un curso valido.");
      }

      $data =
        [
          'numero'          => rand(111111, 999999),
          'nombres'         => $nombres,
          'apellidos'       => $apellidos,
          'nombre_completo' => sprintf('%s %s', $nombres, $apellidos),
          'email'           => $email,
          'telefono'        => $telefono,
          'ci'              => $ci,
          'password'        => password_hash($password.AUTH_SALT, PASSWORD_BCRYPT),
          'hash'            => generate_token(),//GENERA ENCRIPTACION DE
          'rol'             => 'alumno',
          'status'          => 'activo',
          'creado'          => now()
        ];
      $data2 =
        [
          'id_alumno' => null,
          'id_curso'  => $id_curso
        ];
      //INSERTAR A LA BASE DE DATOS
      if (!$id = alumnoModel::add(alumnoModel::$t1, $data)) {
        throw new Exception(get_notificationes(2));
      }
      $data2['id_alumno'] = $id;
      //ASIGNAR ALUMNO
      if(!$id_ca = cursoModel::add(cursoModel::$t3,$data2)){
        throw new Exception(get_notificationes(2));        
      }

      //ENVIANDO EMAIL DE CONFIRMACION AL USUAIRO
      mail_confirmar_cuenta($id);
      $alumno = alumnoModel::by_id($id);
      $curso  = cursoModel::by_id($id_curso);

      Flasher::new(sprintf('Alumno <b>%s</b> agregado con exito e inscrito al curso <b>%s</b>.', $alumno['nombre_completo'], $curso['nombre']), 'success');
      Redirect::back();
    } catch (PDOException $e) {
      Flasher::new($e->getMessage(), 'danger');
      Redirect::back();
    } catch (Exception $e) {
      Flasher::new($e->getMessage(), 'danger');
      Redirect::back();
    }
  }
 
  function post_editar()
  {
    try {
      if (!check_posted_data(['csrf', 'id', 'nombres', 'apellidos', 'email', 'telefono','ci', 'password', 'conf_password', 'id_curso'], $_POST) || !Csrf::validate($_POST['csrf'])) {
        throw new Exception(get_notificationes());
      }
      //VALIDAR ROL
      if (!is_admin(get_user_role())) {
        throw new Exception(get_notificationes(1));
      }
      //VALIDAR EXISTENCIA DE ALUMNO
      $id = clean($_POST["id"]);
      if (!$alumno = alumnoModel::by_id($id)) {
        throw new Exception("No existe el alumno en la base de datos.");
      }

      $db_email         = $alumno['email'];
      $db_pw            = $alumno['password'];
      $db_status         = $alumno['status'];
      $db_id_c            = $alumno['id_curso'];

      $nombres           = clean($_POST["nombres"]);
      $apellidos         = clean($_POST["apellidos"]);
      $email             = clean($_POST["email"]);
      $telefono          = clean($_POST["telefono"]);
      $ci                = clean($_POST["ci"]);
      $password          = clean($_POST["password"]);
      $conf_password     = clean($_POST["conf_password"]);
      $id_curso          = clean($_POST["id_curso"]);
      $changed_email    = $db_email === $email ? false : true;
      $changed_pw       = false;
      $changed_c        = $db_id_c === $id_curso ? false : true;


      //VALIDAR EXISTENCIA DEL CORREO
      $sql = 'SELECT * FROM usuarios WHERE email = :email AND id != :id LIMIT 1';
      if (usuarioModel::query($sql, ['email' => $email, 'id' => $id])) {
        throw new Exception("El correo electronico ya existe en la base de datos.");
      }
      //VALIDAR CORREO VALIDO
      if ($changed_email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Ingresa un correo electronico valido.");
      }

      //VALIDAR NOMBRE DE USUARIO
      if (strlen($nombres) < 3) {
        throw new Exception("Ingresa un nombre valido.");
      }
      //VALIDAR APELLIDO DE USUARIO == 4 ya que hay estudiantes que solo tienen un apellido corto
      if (strlen($apellidos) < 4) {
        throw new Exception("Ingresa un apellido valido.");
      }
      //VALIDAR CONTRA
      $pw_ok = password_verify($db_pw, $password . AUTH_SALT);
      if (!empty($password) && $pw_ok === false && strlen($password) < 5) {
        throw new Exception("Ingresa una contraseña mayor a 8 caracteres.");
      }
      //VALIDAR AMBAS CONTRAS 
      if (!empty($password) && $pw_ok === false && $password !== $conf_password) {
        throw new Exception("Las contraseñas no son iguales.");
      }
      //VALIDAR ID DEL CURSO
      if ($id_curso === '' || !cursoModel::by_id($id_curso)) {
        throw new Exception("Ingresa un curso valido.");
      }

      $data =
        [
          'nombres'         => $nombres,
          'apellidos'       => $apellidos,
          'nombre_completo' => sprintf('%s %s', $nombres, $apellidos),
          'email'           => $email,
          'telefono'        => $telefono,
          'ci'        => $ci,
          'status'          => $changed_email ? 'pendiente' : $db_status
        ];

      //ACTUALIZACION DE CONTRASEÑAS
      if (!empty($password) && $pw_ok === false) {
        $data['password'] = password_hash($password . AUTH_SALT, PASSWORD_BCRYPT);
        $changed_pw       = true;
      }
      //ACTUALIZAR BASE DE DATOS
      if (!alumnoModel::update(alumnoModel::$t1, ['id' => $id], $data)) {
        throw new Exception(get_notificationes(2));
      }
      //ACTUALIZAR BASE DE DATOS  DE LA UNIION DE CURSOS ASIGNADOS
      if ($changed_c) {
        if(!cursoModel::update(cursoModel::$t3, ['id_alumno'=>$id],['id_curso'=>$id_curso])){
        throw new Exception(get_notificationes(2));
        }
      }
      $alumno =alumnoModel::by_id($id);
      $curso = cursoModel::by_id($id_curso);
      
      Flasher::new(sprintf('Alumno <b>%s</b> actualizado con exito.', $alumno['nombre_completo'], 'success'));
      
      if ($changed_email) {
        mail_confirmar_cuenta($id);
        Flasher::new('El correo electronico del alumno a sido actualizado con exito.');  
      }
      if ($changed_pw) {
        Flasher::new('La contraseña del alumno a sido actualizado con exito.');  
      }
      if ($changed_c) {
        Flasher::new(sprintf('El curso del alumno a sido actualizado a <b>%s</b> con exito.', $curso['nombre']));  
      }
       
     Redirect::back();
    } catch (PDOException $e) {
      Flasher::new($e->getMessage(), 'danger');
      Redirect::back();
    } catch (Exception $e) {
      Flasher::new($e->getMessage(), 'danger');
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

      //VALIDAR AL ALUMNO
      if(!$alumno = alumnoModel::by_id($id)){
        throw new Exception('No existe alumno en la base de datos.');
      }
      //BORRAR EL REGISTRO  Y SUS CONXIONES
      if(!alumnoModel::eliminar($alumno['id']) === false){
        //throw new Exception('');
      }

      Flasher::new(sprintf('Alumno <b>%s</b> borrado con exito. ', $alumno['nombre_completo']), 'success');
      Redirect::to('alumnos');

    } catch (PDOException $e) {
      Flasher::new($e->getMessage(),'danger');
      Redirect::back();
    }catch (Exception $e) {
      Flasher::new($e->getMessage(),'danger');
      Redirect::back();
    }
  }
}
