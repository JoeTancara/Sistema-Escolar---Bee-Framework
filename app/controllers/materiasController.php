<?php

/**
 * Plantilla general de controladores
 * Versión 1.0.2
 *
 * Controlador de materias
 */
class materiasController extends Controller {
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
    if(!is_admin(get_user_role())) {
      Flasher::new(get_notificationes(), 'danger');
      Redirect::to('dashboard');
    }
    $data = 
    [
      'title' => 'Todas las materias',
      'slug' => 'materias',
      'button' => ['url'=>'materias/agregar','text'=>'<i class="fas fa-plus"></i>Agregar Materia'],
      'materias' => materiaModel::all_paginated()
    ];
    
    // Descomentar vista si requerida
    View::render('index', $data);
  }

  function ver($id)
  {
    if(!is_admin(get_user_role())) {
      Flasher::new(get_notificationes(), 'danger');
      Redirect::to('dashboard');
    } 
    if(!$materia = materiaModel::by_id($id)){
      Flasher::new('No existe la materia en la base de datos.','danger');
      Redirect::to('materias');
    }

    $data = 
    [
      'title' => sprintf('Viendo %s', $materia['nombre']),
      'slug' => 'materias',
      'button' => ['url'=>'materias','text'=>'<i class="fas fa-table"></i>Materias'],
      'm' => $materia
    ];

    View::render('ver', $data);
  }

  function asignadas()
  {
    if(!is_profesor(get_user_role())) {
      Flasher::new(get_notificationes(), 'danger');
      Redirect::to('dashboard');
    }
    $id_profesor=get_user('id');
    $data=
    [
      'title'=> 'Materias Asignados',
      'slug' =>'materias',
      'materias' => materiaModel::materias_profesor($id_profesor)
    ];

    View::render('asignadas', $data);
  }

  function agregar()
  {
    if(!is_admin(get_user_role())) {
      Flasher::new(get_notificationes(), 'danger');
      Redirect::to('dashboard');
    }
    $data =
    [
      'title' => 'Agregar Materia',
      'button' => ['url'=>'materias','text'=>'<i class="fas fa-undo"></i> Todas las Materias'],
      'slug' => 'materias'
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
        throw new Exception('Nombre de la materia demasiado corta.');
      }

      $sql = 'SELECT * FROM materias WHERE nombre = :nombre LIMIT 1';
      if(materiaModel::query($sql, ['nombre' => $nombre])){
        throw new Exception(sprintf('Ya existe la materia <b>%s</b> en la base de datos.', $nombre));
        
      }

      $data=
      [
        'nombre' => $nombre,
        'descripcion' => $descripcion,
        'creado' =>now()
      ];

      //insertar a la base de datos
      if(!$id =materiaModel::add(materiaModel::$t1,$data)){
        throw new Exception('Hubo un error al actualizar registro');
      }

      Flasher::new(sprintf('Materia <b>%s</b> agregada con existo. ', $nombre), 'success');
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
        throw new Exception('Acceso autorizado.');
      }

      if(!is_admin(get_user_role())){
        throw new Exception(get_notificationes(1));
      }

      $id   = clean($_POST["id"]);
      $nombre = clean($_POST["nombre"]);
      $descripcion = clean($_POST["descripcion"]);

      if(!$materia = materiaModel::by_id($id)){
        throw new Exception('No existe la materia en la base de datos.');
      }

      //Validar longitud del nombre
      if(strlen($nombre)<5){
        throw new Exception('Nombre de la materia demasiado corta.');
      }
      //Validar que el nombre de la materia no se repita en la base de datos
      $sql = 'SELECT * FROM materias WHERE id != :id AND nombre = :nombre LIMIT 1';
      if(materiaModel::query($sql, ['id' => $id, 'nombre' => $nombre])){
        throw new Exception(sprintf('Ya existe la materia <b>%s</b> en la base de datos.', $nombre));
        
      }

      $data=
      [
        'nombre' => $nombre,
        'descripcion' => $descripcion,
      ];

      //insertar a la base de datos
      if(!materiaModel::update(materiaModel::$t1,['id' =>$id],$data)){
        throw new Exception('Hubo un error al actualizar registro');
      }

      Flasher::new(sprintf('Materia <b>%s</b> actualizada con existo. ', $nombre), 'success');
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
    {
      try {
        if(!check_get_data(['_t'], $_GET) || !Csrf::validate($_GET['_t'])){
          throw new Exception(get_notificationes());
        }
  
        if(!is_admin(get_user_role())){
          throw new Exception(get_notificationes(1));
        }
  
        if(!$materia = materiaModel::by_id($id)){
          throw new Exception('No existe la materia en la base de datos.');
        }
  
        //eliminar de la base de datos
        if(!materiaModel::remove(materiaModel::$t1,['id' =>$id],1)){
          throw new Exception(get_notificationes(4));
        }
  
        Flasher::new(sprintf('Materia <b>%s</b> borrada con existo. ', $materia['nombre']), 'success');
        Redirect::back();
  
      } catch (PDOException $e) {
        Flasher::new($e->getMessage(),'danger');
        Redirect::back();
      }catch (Exception $e) {
        Flasher::new($e->getMessage(),'danger');
        Redirect::back();
      }
    }
  
  }
}