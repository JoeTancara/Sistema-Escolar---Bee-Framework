<?php

/**
 * Plantilla general de controladores
 * Versión 1.0.2
 *
 * Controlador de lecciones
 */
class leccionesController extends Controller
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
        'title' => 'Todas las lecciones',
        'slug' => 'lecciones',
        'lecciones' => leccionModel::all_paginated()
      ];

    // Descomentar vista si requerida
    View::render('index', $data);
  }

  function ver($id)
  {
    if (!is_profesor(get_user_role())) {
      Flasher::new(get_notificationes(), 'danger');
      Redirect::back();
    }
    //VALIDAR QUE EXISTA LA LECCION
    if (!$leccion = leccionModel::by_id($id)) {
      Flasher::new('No existe la leccion asignada. ', 'danger');
      Redirect::back();
    }
    $id_profesor = get_user('id');

    //VALIDAR EL ID DEL PROFESOR Y EL REGISTRO
    if ($leccion['id_profesor'] !== $id_profesor && !is_admin(get_user_role())) {
      Flasher::new(get_notificationes(), 'danger');
      Redirect::back();
    }
    $data = [
      'title'         => sprintf('Leccion %s', $leccion['titulo']),
      'hide_title'    => true,
      'slug'          => is_admin($this->rol) ? 'lecciones' : 'cursos',
      'id_profesor'   => $id_profesor,
      'l'           => $leccion
    ];

    View::render('ver', $data);
  }

  function agregar()
  {
    if (!is_profesor(get_user_role())) {
      Flasher::new(get_notificationes(), 'danger');
      Redirect::back();
    }

    $id_profesor = get_user('id');
    $data = [
      'title'         => 'Agregar nueva lección',
      'slug'          => 'cursos',
      'id_profesor'   => $id_profesor,
      'id_materia'    => isset($_GET["id_materia"]) ? $_GET["id_materia"] : null,
      'materias_profesor' => materiaModel::materias_profesor($id_profesor),
      'button'        => ['url'=>'materias/asignadas','text'=>'<i class="fas fa-undo"></i> Mis materias']
    ];
    View::render('agregar', $data);
  }

  function post_agregar()
  {
    try {
      if (!check_posted_data(['csrf', 'titulo', 'video', 'contenido', 'id_materia', 'id_profesor','fecha_inicial', 'fecha_max', 'status'], $_POST) || !Csrf::validate($_POST['csrf'])) {
        throw new Exception(get_notificationes());
      }
      //VALIDAR ROL
      if (!is_profesor(get_user_role())) {
        throw new Exception(get_notificationes(1));
      }
      $titulo     = clean($_POST["titulo"]);
      $video      = clean($_POST["video"]);
      $contenido  = clean($_POST["contenido"], true);
      $this->id = clean($_POST["id_profesor"]);
      $id_materia = clean($_POST["id_materia"]);
      $fecha_ini  = clean($_POST["fecha_inicial"]);
      $fecha_max  = clean($_POST["fecha_max"]);
      $status      = clean($_POST["status"]);
      //VALIDAR QUE EL PROFESOR EXISTA
      $id_profesor = get_user('id');
      if (!$profesor = profesorModel::by_id($id_profesor)) {
        throw new Exception('EL profesor de la leccion no existe en la base de datos.');
      }
      //VALIDAR LA MATERIA
      if (!$materia = materiaModel::by_id($id_materia)) {
        throw new Exception('La materia no existe en la base de datos.');
      }
      $sql = 'SELECT mp.* FROM materias_profesores mp WHERE mp.id_materia = :id_materia AND mp.id_profesor = :id_profesor';
      if (!profesorModel::query($sql, ['id_materia' => $id_materia, 'id_profesor' => $id_profesor])) {
        throw new Exception(sprintf('El profesor no tiene asignada la materia <b>%s</b>', $materia['nombre']));
      }

      //VALIDAR EL TITULO DE LA LECCION
      if (strlen($titulo) < 5) {
        throw new Exception('Ingresa un titulo mayor a 5 caracteres. ');
      }
      //VALIDAR EL URL DEL VIDEO
      if (!filter_var($video, FILTER_VALIDATE_URL) && !empty($video)) {
        throw new Exception('Ingresa una URL de video valida. ');
      }

      //GUARDAR LECCION
      $data =
        [
          'id_materia'           => $id_materia,
          'id_profesor'          => $id_profesor,
          'titulo'               => $titulo,
          'video'                => $video,
          'contenido'            => $contenido,
          'status'               => $status,
          'fecha_inicial'        => $fecha_ini,
          'fecha_disponible'     => $fecha_max,
          'creado'               => now()
        ];
      //INSERTAR A LA BASE DE DATOS
      if (!$id = leccionModel::add(leccionModel::$t1, $data)) {
        throw new Exception(get_notificationes(2));
      }
      Flasher::new(sprintf('Nueva leccion titulada <b>%s</b> agregada con exito para la materia <b>%s</b>.', add_ellipsis($titulo, 50), $materia['nombre']), 'success');
      Redirect::back();
      //Redirect::to(sprintf('cursos/materias/%s', $id_materia));
    } catch (PDOException $e) {
      Flasher::new($e->getMessage(), 'danger');
      Redirect::back();
    } catch (Exception $e) {
      Flasher::new($e->getMessage(), 'danger');
      Redirect::back();
    }
  }

  function editar($id)
  {
    if (!is_profesor(get_user_role())) {
      Flasher::new(get_notificationes(), 'danger');
      Redirect::to('dashboard');
    }
    //VALIDAR QUE EXISTA LA LECCION
    if (!$leccion = leccionModel::by_id($id)) {
      Flasher::new('No existe la leccion asignada. ', 'danger');
      Redirect::back();
    }
    $id_profesor=get_user('id');
    //VALIDAR EL ID DEL PROFESOR Y EL REGISTRO
    if ($leccion['id_profesor'] !== $id_profesor && !is_admin(get_user_role())) {
      Flasher::new(get_notificationes(), 'danger');
      Redirect::back();
    }
    $data = [
      'title'         => sprintf('Leccion %s', $leccion['titulo']),
      'slug'          => 'cursos',
      'id_profesor'   => $id_profesor,
      'l'           => $leccion,
      'button'        => ['url' => sprintf('cursos/materia/%s', $leccion['id_materia']), 'text' => '<i class="fas fa-undo"></i>  Todas las Lecciones']
    ];
    View::render('editar', $data);
  }

  function post_editar()
  {
    try {
      if (!check_posted_data(['csrf', 'id', 'titulo', 'video', 'contenido','fecha_inicial', 'fecha_max', 'status'], $_POST) || !Csrf::validate($_POST['csrf'])) {
        throw new Exception(get_notificationes());
      }
      //VALIDAR ROL
      if (!is_profesor(get_user_role())) {
        throw new Exception(get_notificationes(1));
      }
      //VALIDAR QUE EXISTA LA LECCION
      $id = clean($_POST["id"]);
      if (!$leccion = leccionModel::by_id($id)) {
        throw new Exception('No existe la leccion seleccionada.');
      }
      $id_profesor=get_user('id');

      //VALIDAR EL ID DEL PROFESOR Y DEL REGISTRO
      if ($leccion['id_profesor'] !== $id_profesor && !is_admin(get_user_role())) {
        throw new Exception(get_notificationes());
      }

      $titulo     = clean($_POST["titulo"]);
      $video      = clean($_POST["video"]);
      $contenido  = clean($_POST["contenido"], true);
      $fecha_ini  = clean($_POST["fecha_inicial"]);
      $fecha_max  = clean($_POST["fecha_max"]);
      $status      = clean($_POST["status"]);

      //VALIDAR EL TITULO DE LONGITUD

      if (strlen($titulo) < 6) {
        throw new Exception('Ingrese un titulo mayor a 5 caracteres.');
      }

      //VALIDAR EL URL DEL VIDEO
      if (!filter_var($video, FILTER_VALIDATE_URL) && !empty($video)) {
        throw new Exception('El URL de video  no es valida. ');
      }

      //GUARDAR LECCION
      $data =
        [
          'titulo'               => $titulo,
          'video'                => $video,
          'contenido'            => $contenido,
          'status'               => $status,
          'fecha_inicial'         => $fecha_ini,
          'fecha_disponible'     => $fecha_max
        ];
      //ACTUALIZAR REGISTRO
      if (!leccionModel::update(leccionModel::$t1, ['id' => $id], $data)) {
        throw new Exception(get_notificationes(3));
      }
      Flasher::new(sprintf('leccion actualizada con exito <b>%s</b>.', add_ellipsis($titulo, 50)), 'success');
      Redirect::to(sprintf('cursos/materia/%s', $leccion['id_materia']));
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
      if (!check_get_data(['_t'], $_GET) || !Csrf::validate($_GET['_t'])) {
        throw new Exception(get_notificationes());
      }
      if (!is_profesor(get_user_role())) {
      throw new Exception(get_notificationes());
      }
      //VALIDAR QUE EXISTA LA LECCION
      if (!$leccion = leccionModel::by_id($id)) {
        throw new Exception('No existe la lección seleccionada.');
      }
      $id_profesor = get_user('id');
  
      //VALIDAR EL ID DEL PROFESOR Y EL REGISTRO
      if ($leccion['id_profesor'] !== $id_profesor && !is_admin(get_user_role())) {
      throw new Exception(get_notificationes());
      }

      //eliminar de la base de datos
      if (!leccionModel::remove(leccionModel::$t1, ['id' => $id], 1)) {
        throw new Exception(get_notificationes(4));
      }

      Flasher::new(sprintf('Lección <b>%s</b> borrada con existo. ', add_ellipsis($leccion['titulo'])), 'success');
      Redirect::back();
    } catch (PDOException $e) {
      Flasher::new($e->getMessage(), 'danger');
      Redirect::back();
    } catch (Exception $e) {
      Flasher::new($e->getMessage(), 'danger');
      Redirect::back();
    }
  }
}
