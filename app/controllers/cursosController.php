<?php
use \Verot\Upload\Upload;
/**
 * Plantilla general de controladores
 * Versión 1.0.2
 *
 * Controlador de cursos
 */
class cursosController extends Controller {
  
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
      Flasher::new('Debes iniciar sesión primero.', 'danger');
      Redirect::to('login');
    }
    $data = 
    [
      'title' => 'Todos los Cursos',
      'slug' => 'cursos',
      'button' => ['url'=>'cursos/agregar','text'=>'<i class="fas fa-plus"></i>Agregar Curso'],
      'cursos' => cursoModel::all_paginated()    ];
    
    // Descomentar vista si requerida
    View::render('index', $data);
  }

  function ver($id)
  {
    if(!is_admin(get_user_role())){
      Flasher::new(get_notificationes(), 'danger');
      Redirect::back();
    }
    if(!$curso = cursoModel::by_id($id)){
      Flasher::new('No existe el curso en la base de datos. ', 'danger');
      Redirect::back();
    }

    //debug(materiaModel::disponibles_profesor($profesor['id']));
    //die;

    $data=
    [
      'title'=> sprintf('Curso %s', $curso['nombre']),
      'slug' =>'cursos',
      'button' => ['url'=>'cursos','text'=>'<i class="fas fa-table"></i> Todos los cursos'],
      'c'   =>$curso
    ];

    View::render('ver', $data);
  }

  
  function agregar()
  {
    if(!is_admin(get_user_role())){
      Flasher::new(get_notificationes(), 'danger');
      Redirect::back();
    }
    $data =
    [
      'title' => 'Agregar Curso',
      'button' => ['url'=>'cursos','text'=>'<i class="fas fa-table"></i>Todos los Cursos'],
      'slug' => 'cursos'
    ];
    View::render('agregar', $data);
  }

  function post_agregar()
  {
    try {
      if(!check_posted_data(['csrf','nombre', 'descripcion'], $_POST) || !Csrf::validate($_POST['csrf'])){
        throw new Exception(get_notificationes());
      }

      //Validar el rol
      if(!is_admin(get_user_role())){
        throw new Exception(get_notificationes(1));
      }

      $nombre = clean($_POST["nombre"]);
      $descripcion = clean($_POST["descripcion"]);

      //Validar longitud del nombre
      if(strlen($nombre)<5){
        throw new Exception('Nombre del curso es demasiado corto.');
      }
      //VALIDAR  QUE EL NOMBRE DEL CURSO NO EXISTA EN LA BASE DE DATOS
      $sql = 'SELECT * FROM cursos WHERE nombre = :nombre LIMIT 1';
      if(cursoModel::query($sql, ['nombre' => $nombre])){
        throw new Exception(sprintf('Ya existe el curso <b>%s</b> en la base de datos.', $nombre));
        
      }

      $data=
      [
        'numero' => rand(111111, 999999),
        'nombre' => $nombre,
        'descripcion' => $descripcion,
        'horario'  => 'null',
        'creado' =>now()
      ];

      //insertar a la base de datos
      if(!$id =cursoModel::add(cursoModel::$t1,$data)){
        throw new Exception(get_notificationes(2));
      }

      Flasher::new(sprintf('Nuevo Curso <b>%s</b> agregado con existo. ', $nombre), 'success');
      Redirect::back();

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
      if(!check_posted_data(['csrf','id','nombre', 'descripcion'], $_POST) || !Csrf::validate($_POST['csrf'])){
        throw new Exception(get_notificationes());
      }

      if(!is_admin(get_user_role())){
        throw new Exception(get_notificationes(1));
      }

      $id   = clean($_POST["id"]);
      $nombre = clean($_POST["nombre"]);
      $descripcion = clean($_POST["descripcion"]);
      $horario   = $_FILES["horario"];
      $n_horario  =false;

      if(!$curso = cursoModel::by_id($id)){
        throw new Exception('No existe el curso en la base de datos.');
      }

      $db_horario = $curso['horario'];

      //Validar longitud del nombre
      if(strlen($nombre)<5){
        throw new Exception('Nombre del curso es demasiado corto.');
      }
      //Validar que el nombre del curso no se repita en la base de datos
      $sql = 'SELECT * FROM cursos WHERE id != :id AND nombre = :nombre LIMIT 1';
      if(cursoModel::query($sql, ['id' => $id, 'nombre' => $nombre])){
        throw new Exception(sprintf('Ya existe el curso <b>%s</b> en la base de datos.', $nombre));
      }

      $data=
      [
        'nombre' => $nombre,
        'descripcion' => $descripcion,
      ];

      //VALIDAR SI SE ESTA SUBIENDO LA IMAGEN
      if($horario['error'] !== 4){
        $tmp = $horario['tmp_name'];
        $name = $horario['name'];
        $ext  =pathinfo($name, PATHINFO_EXTENSION);

        //VALIDAR EXTENCION DEL ARCHIVO
        if(!in_array($ext,['jpg','png', 'jpeg','bmp'])){
          throw new Exception('Selecciona un formato de imagen valido. ');          
        }

        $foo = new upload($horario);
        if(!$foo->uploaded){
          throw new Exception('Hubo un preoblema al subir el archivo. ');
        }
        //NUEVO NOMBRE Y NUEVAS MEDIDAS DE LA IMAGEN
        $filename         =generate_filename();
        $foo->file_new_name_body = $filename;
        $foo->image_resize       = true;
        $foo->image_x            = 800;
        $foo->image_ratio_y      =true;

        $foo->process(UPLOADS);
        if(!$foo->processed){
          throw new Exception('Hobo un problema al guardar la imagen en el servudor. ');
        }
        $data['horario']=sprintf('%s.%s', $filename, $ext);
        $n_horario =true;
      }


      //insertar a la base de datos
      if(!cursoModel::update(cursoModel::$t1,['id' =>$id],$data)){
        throw new Exception(get_notificationes(3));
      }
      //BORRADO DEL HORARIO ANTERIOR EN CASO DE ACTUALIZACION
      if($db_horario !== null && $n_horario === true && is_file(UPLOADS.$db_horario)){
        unlink(UPLOADS.$horario);
      }

      Flasher::new(sprintf('Curso <b>%s</b> actualizado con existo. ', $nombre), 'success');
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

      //VALIDAR AL CURSO
      if(!$curso = cursoModel::by_id($id)){
        throw new Exception('No existe el curso en la base de datos.');
      }
      //BORRAR EL REGISTRO  Y SUS CONXIONES
      if(cursoModel::eliminar($curso['id']) === false){
        throw new Exception(get_notificationes(4));
      }
      //BORRAR LA IMAGEN DEL HORARIO
      if(is_file(UPLOADS.$curso['horario'])){
        unlink(UPLOADS.$curso['horario']);
      }

      Flasher::new(sprintf('Curso <b>%s</b> borrado con exito. ', $curso['nombre']), 'success');
      Redirect::to('cursos');

    } catch (PDOException $e) {
      Flasher::new($e->getMessage(),'danger');
      Redirect::back();
    }catch (Exception $e) {
      Flasher::new($e->getMessage(),'danger');
      Redirect::back();
    }
  }
//PARA PROFESORES
  function asignados(){
    if(is_admin(get_user_role())){
      Redirect::to('cursos');
    }
    if(!is_profesor(get_user_role())){
      Flasher::deny();
      Redirect::back();
    }
    $data=
    [
      'title'=> 'Cursos Asignados',
      'slug' =>'cursos',
      'cursos' => profesorModel::cursos_asignados(get_user('id'))
    ];

    View::render('asignados', $data);
  }
  function detalles($id)
  {
    if(is_admin(get_user_role())){
      Redirect::to(sprintf('cursos/ver/%s', $id));
    }
    if(!is_profesor (get_user_role())){
      Flasher::new(get_notificationes(), 'danger');
      Redirect::back();
    }
    if(!$curso = cursoModel::by_id($id)){
      Flasher::new('No existe el curso en la base de datos. ', 'danger');
      Redirect::back();
    }
    $curso ['materias']= cursoModel::materias_asignadas($id, get_user('id'));
    $curso ['alumnos']= cursoModel::alumnos_asignados($id);
    //debug(materiaModel::disponibles_profesor($profesor['id']));
    //die;
    if(!profesorModel::asignado_a_curso(get_user('id'),$id)){
      Flasher::new('No eres profesor de este curso.', 'danger');
      Redirect::to('cursos/asignados' );
    }
    $data=
    [
      'title'=> sprintf('Curso %s', $curso['nombre']),
      'slug' =>'cursos',
      'button' => ['url'=>'cursos/asignados','text'=>'<i class="fas fa-table"></i>Todos mis cursos'],
      'c'   =>$curso
    ];

    View::render('detalles', $data);
  }
  function materia($id)
  {
    if(is_admin(get_user_role())){
      Redirect::to(sprintf('materias/ver/%s', $id));
    }
    if(!is_profesor(get_user_role())){
      Flasher::new(get_notificationes(), 'danger');
      Redirect::back();
    }
    if(!$materia = materiaModel::by_id($id)){
      Flasher::new('No existe el curso en la base de datos. ', 'danger');
      Redirect::to('dashboard');
    }

    $data=
    [
      'title'=> sprintf('Lecciones disponibles para %s', $materia['nombre']),
      'slug' =>'cursos',
      'button' => ['url'=>'materias/asignadas','text'=>'<i class="fas fa-table"></i>Todas mis materias'],
      'materia' => $materia,
      'lecciones'   =>leccionModel::by_materia_profesor($id,get_user('id'))
    ];


    View::render('materia', $data);
  }

}