<?php

/**
 * Plantilla general de controladores
 * Versión 1.0.2
 *
 * Controlador de alumno
 */
class alumnoController extends Controller {
  private $id_alumno = null;
  
  function __construct()
  {
    // Validación de sesión de usuario, descomentar si requerida
    
    if (!Auth::validate()) {
      Flasher::new('Debes iniciar sesión primero.', 'danger');
      Redirect::to('login');
    }
    
    if(!is_alumno(get_user_role())) {
      Flasher::new(get_notificationes(), 'danger');
      Redirect::back();
    }
    //inicializamos los valores de nuestras propiedades
    $this->id_alumno = get_user('id');
  }
  
  function index()
  {
    $this->curso();
  }
  function curso()
  {
    if(!$curso = cursoModel::by_alumno($this->id_alumno)){
      Flasher::new('El curso no existe en la base de datos.', 'danger');
      Redirect::back();
    }
    $data =
    [
      'title' => $curso['nombre'],
      'slug'  =>'alumno-curso',
      'c'     => $curso
    ];
    View::render('curso', $data);
  }
  function lecciones()
  {
    $publicadas = true;
    $id_materia =isset($_GET["id_materia"]) ?  clean($_GET["id_materia"], true) : null;
    $id_profesor =isset($_GET["id_profesor"]) ?  clean($_GET["id_profesor"], true) : null;
    
    $data =
    [
      'title' => 'Todas mis lecciones',
      'slug' => 'alumnos-lecciones',
      'lecciones'=>leccionModel::by_alumno($this->id_alumno, $publicadas,$id_materia, $id_profesor)
    ];
    View::render('lecciones', $data);
  }
  function leccion($id_leccion)
  {
    //VALIDAR QUE EXISTE LA LECCION
    if(!$leccion = leccionModel::by_id($id_leccion))
    {Flasher::new('No existe la leccion seleccionada. ', 'Danger');
    Redirect::back();
    }
    //VALIDAR SI LA LECCION  LE PERTENECE AL CURSO DEL ALUMNO
    $sql = 
    'SELECT u.*
    FROM
    usuarios u
    JOIN cursos_alumnos ca ON ca.id_alumno = u.id
    JOIN cursos c ON c.id = ca.id_curso
    JOIN cursos_materias cm ON cm.id_curso = c.id
    JOIN materias_profesores mp ON mp.id = cm.id_mp
    JOIN lecciones l ON l.id_materia = mp.id_materia
    AND l.id_profesor = mp.id_profesor
    WHERE
      u.id = :id_usuario
      AND l.id = :id_leccion LIMIT 1';

    if(!leccionModel::query($sql, ['id_usuario' => $this->id_alumno, 'id_leccion'=> $id_leccion])){
      Flasher::new(get_notificationes(), 'danger');
      Redirect::to('alumno/lecciones');
    }
    //GUARDAR NUESTROS VALORES PARA VALIDACINO
    $time = time();
    $min = strtotime($leccion['fecha_inicial']);
    $max = strtotime($leccion['fecha_disponible']);
    //VALIDAR EL ACCESO CON BASE A LA FECHA INICIAL
    if(($min - $time)>0){
      Flasher::new(sprintf('Esta leccion aun no esta disponible, lo estara el dia <b>%s</b>.', format_date($leccion['fecha_inicial'])), 'danger');
      Redirect::to('alumno/lecciones');
    }
    //VALIDAR LA FECHA FINAL
    if(($max - $time) < 0){
      Flasher::new(sprintf('Esta leccion ya no esta disponible, caducó el dia <b>%s</b>.', format_date($leccion['fecha_disponible'])), 'danger');
      Redirect::to('alumno/lecciones');
    }

    $data =
    [
      'title' => sprintf('Leccion %s', $leccion['titulo']),
      'hide_title' => true,
      'slug' =>'alumno-lecciones',
      'l' => $leccion
    ];

    View::render('leccion', $data);
  }
}