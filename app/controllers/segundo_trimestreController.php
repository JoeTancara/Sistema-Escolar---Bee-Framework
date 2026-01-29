<?php

/**
 * Plantilla general de controladores
 * Versión 1.0.2
 *
 * Controlador de segundo_trimestre
 */
class segundo_trimestreController extends Controller {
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
    $data = 
    [
      'title' => 'Todos los cursos del Segundo Trimestre',
      'slug' =>'segundo_trimestre',
      'cursos' => profesorModel::cursos_asignados(get_user('id')),
      'button' => ['url' => 'dashboard','text' => ' <i class="fas fa-table"></i> Menu']
    ];
    
    // Descomentar vista si requerida
    View::render('index', $data);
  }

  function ver($id)
  {
    if(!$curso = cursoModel::by_id($id)){
      Flasher::new('No existe el curso en la base de datos. ', 'danger');
      Redirect::back();
    }
    $curso ['materias']= cursoModel::materias_asignadas($id, get_user('id'));
    $curso ['alumnos']= cursoModel::alumnos_asignados($id);
    $curso['ver_nota']= segundo_trimestreModel::ver_nota($id);

    
    if(!profesorModel::asignado_a_curso(get_user('id'),$id)){
      Flasher::new('No eres profesor de este curso.', 'danger');
      Redirect::to('dashboard' );
    }
    $data=
    [
      'title'=> sprintf('Curso %s', $curso['nombre']),
      'slug' =>'segundo_trimestre',
      'button' => ['url'=>'segundo_trimestre','text'=>'<i class="fas fa-table"></i> Todos mis cursos'],
      'cursos' => cursoModel::all_paginated(),
      'c'   =>$curso
    ];

    View::render('ver', $data);
  }
  function lista_notas($id)
  {
    $nota['ver_nota']= segundo_trimestreModel::ver_nota($id);
    $data = 
    [
      'title' => 'Lista de notas',
      'slug' =>'segundo_trimestre',
      'button' => ['url'=>'segundo_trimestre','text'=>'<i class="fas fa-table"></i> Todos mis cursos'],
      'nt'=>$nota
    ];
 
    // Descomentar vista si requerida
    View::render('lista_notas', $data);
  }

  function notas($id)
  {
    if(!$alumno = alumnoModel::by_id($id)){
      Flasher::new('No existe el alumno en la base de datos. ', 'danger');
      Redirect::back();
    }
    $alumno['listar_notas'] = segundo_trimestreModel::listar_notas($id);

    $data=
    [
      'title'=> sprintf('Alumno '),
      'slug' =>'segundo_trimestre',
      'button'=> ['url'=>'segundo_trimestre','text'=>'<i class="fas fa-undo"></i> Mis cursos'],
      'a'   =>$alumno
    ];

    View::render('notas', $data);
  }
  function editar($id)
  {
    if(!$alumno = alumnoModel::by_id($id)){
      Flasher::new('No existe el alumno en la base de datos. ', 'danger');
      Redirect::back();
    }
    $alumno['ver_nota']= segundo_trimestreModel::listar_notas($id);
    // $alumno = primer_trimestreModel::listar_notas($id);

    $data=
    [
      'title'=> sprintf('Alumno '),
      'slug' =>'segundo_trimestre',
      'button'=> ['url'=>'segundo_trimestre','text'=>'<i class="fas fa-undo"></i> Mis cursos'],
      'a'   =>$alumno
    ];

    View::render('editar', $data);
  }

  function post_editar_notas()
  {
    try {
      if (!check_posted_data(['csrf', 'ser', 'saber', 'hacer', 'decidir','autoevaluacion', 'id_alumno'], $_POST) || !Csrf::validate($_POST['csrf'])) {
        throw new Exception(get_notificationes());
      }


      $ser            =clean($_POST["ser"]);
      $saber          =clean($_POST["saber"]);
      $hacer          =clean($_POST["hacer"]);
      $decidir        =clean($_POST["decidir"]);
      $autoevaluacion =clean($_POST["autoevaluacion"]);
      $id_alumno      =clean($_POST["id_alumno"]);
     
      $data =
        [
          'ser'             => $ser,
          'saber'           => $saber,
          'hacer'           => $hacer,
          'decidir'         => $decidir,
          'autoevaluacion'  => $autoevaluacion,
          'id_alumno'       => $id_alumno
        ];
      
      $alumno =alumnoModel::by_id($id_alumno);
      
      if(!$id = segundo_trimestreModel::add(segundo_trimestreModel::$t1,$data))
      {
        throw new Exception(get_notificationes(2));
        
      }

      Flasher::new(sprintf('Notas agregadas con exito.', 'success'));
      
       
     Redirect::back();
    } catch (PDOException $e) {
      Flasher::new($e->getMessage(), 'danger');
      Redirect::back();
    } catch (Exception $e) {
      Flasher::new($e->getMessage(), 'danger');
      Redirect::back();
    }
  }
  function post_modificar_notas()
  {
    try {
      if (!check_posted_data(['csrf','ser', 'saber', 'hacer', 'decidir','autoevaluacion', 'id_alumno'], $_POST) || !Csrf::validate($_POST['csrf'])) {
        throw new Exception(get_notificationes());
      }

     $id = clean($_POST['id_alumno']);
    //  if(!$pt_alumnos=primer_trimestreModel::by_id($id)){
    //   throw new Exception('No registro nota a este estudiante.'); 
    //  }

      $ser            =clean($_POST["ser"]);
      $saber          =clean($_POST["saber"]);
      $hacer          =clean($_POST["hacer"]);
      $decidir        =clean($_POST["decidir"]);
      $autoevaluacion =clean($_POST["autoevaluacion"]);

      $data =
        [
          'ser'             => $ser,
          'saber'           => $saber,
          'hacer'           => $hacer,
          'decidir'         => $decidir,
          'autoevaluacion'  => $autoevaluacion,
        ];
      
      //ACTUALIZAMOS NOTAS
      if(!segundo_trimestreModel::update(segundo_trimestreModel::$t1, ['id_alumno'=>$id], $data))
      {
        throw new Exception(get_notificationes(2));
      } 

      Flasher::new(sprintf('Notas actualizadas con exito.', 'info'));
      
       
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