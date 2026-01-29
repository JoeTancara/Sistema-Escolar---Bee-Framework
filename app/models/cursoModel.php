<?php

/**
 * Plantilla general de modelos
 * Versión 1.0.1
 *
 * Modelo de curso
 */
class cursoModel extends Model
{
  public static $t1  = 'cursos'; // Nombre de la tabla en la base de datos;
  public static $t2  = 'cursos_materias';
  public static $t3  = 'cursos_alumnos';

  // Nombre de tabla 2 que talvez tenga conexión con registros
  //public static $t2 = '__tabla 2___'; 
  //public static $t3 = '__tabla 3___'; 

  function __construct()
  {
    // Constructor general
  }

  static function all()
  {
    // Todos los registros
    $sql = 'SELECT * FROM cursos ORDER BY id DESC';
    return ($rows = parent::query($sql)) ? $rows : [];
  }
  static function all_paginated()
  {
    // Todos los registros
    $sql = 'SELECT * FROM cursos ORDER BY id DESC';
    return PaginationHandler::paginate($sql);
  }

  static function by_id($id)
  {
    // Un registro con $id
    $sql = 'SELECT * FROM cursos WHERE id = :id LIMIT 1';
    return ($rows = parent::query($sql, ['id' => $id])) ? $rows[0] : [];
  }

  static function materias_disponibles($id)
  {
    $sql =
      'SELECT mp.id, 
    m.nombre AS materia,
    u.nombre_completo AS profesor 
    FROM
    materias_profesores mp
    LEFT JOIN materias m ON m.id = mp.id_materia
    LEFT JOIN usuarios u ON u.id = mp.id_profesor
    WHERE
    mp.id NOT IN(
      SELECT
      cm.id_mp
      FROM
      cursos_materias cm
      WHERE
      cm.id_curso = :id_curso
      )';
    return ($rows = parent::query($sql, ['id_curso' => $id])) ? $rows : [];
  }

  static function materias_asignadas($id, $id_profesor = null)
  {
    //CARGA LAS MATERIAS DEL CURSO SIN IMPORTAR EL PROFESOR
    if($id_profesor === null){
      $sql = 
      'SELECT
      mp.id,
      m.id AS id_materia,
      m.nombre AS materia,
      u.id AS id_profesor,
      u.numero AS num_profesor,
      u.nombre_completo AS profesor
      FROM
      materias_profesores mp
      LEFT JOIN materias m ON m.id = mp.id_materia
      LEFT JOIN usuarios u ON u.id = mp.id_profesor
      WHERE
      mp.id IN (
        SELECT
        cm.id_mp
        FROM
        cursos_materias cm
        WHERE
        cm.id_curso = :id_curso
      )';
      return($rows = parent::query($sql, ['id_curso' => $id])) ? $rows :[];
    }
    $sql =
      'SELECT
     mp.id,
     m.id AS id_materia,
     m.nombre AS materia,
     u.id AS id_profesor,
     u.numero AS num_profesor,
     u.nombre_completo AS profesor
     FROM
      materias_profesores mp
      LEFT JOIN materias m ON m.id = mp.id_materia
      LEFT JOIN usuarios u ON u.id = mp.id_profesor
      WHERE
      mp.id IN(
        SELECT
        cm.id_mp
        FROM
        cursos_materias cm
        WHERE
        cm.id_curso = :id_curso
      ) AND mp.id_profesor = :id_profesor';
    return ($rows = parent::query($sql, ['id_curso' => $id, 'id_profesor' => $id_profesor])) ? $rows : [];
  }
  static function asignar_materia($id_curso, $id_mp)
  {
    $data =
      [
        'id_curso' => $id_curso,
        'id_mp'    => $id_mp
      ];
    if (!$id = self::add(self::$t2, $data)) return false;
    return $id;
  }

  static function quitar_materia($id_curso, $id_mp)
  {
    $data =
      [
        'id_curso' => $id_curso,
        'id_mp'   => $id_mp
      ];
    return (self::remove(self::$t2, $data)) ? true : false;
  }

  static function alumnos_asignados($id_curso){
    $sql=
    'SELECT
    u.*
    FROM
    usuarios u
    JOIN cursos_alumnos ca ON u.id = ca.id_alumno
    JOIN cursos c ON c.id = ca.id_curso
    WHERE
    c.id=:id
    AND u.rol="alumno"';
    return ($rows =parent::query($sql,['id'=>$id_curso])) ? $rows : [];
    
  }


  static function asignar_alumno($id_curso, $id_alumno)
  {
    $data =
      [
        'id_curso' => $id_curso,
        'id_alumno'    => $id_alumno
      ];
    if (!$id = self::add(self::$t3, $data)) return false;
    return $id;
  }

  static function quitar_alumno($id_curso, $id_alumno)
  {
    $data =
      [
        'id_curso' => $id_curso,
        'id_alumno'   => $id_alumno
      ];
    return (self::remove(self::$t3, $data)) ? true : false;
  }
  static function eliminar($id_curso)
  {
    $sql = 
    'DELETE c, cm, ca FROM cursos c LEFT JOIN cursos_materias cm ON c.id = cm.id_curso LEFT JOIN cursos_alumnos ca ON c.id =ca.id_curso WHERE c.id = :id';
    return parent::query($sql, ['id' => $id_curso]) ? true : false;
 }
  static function by_alumno($id_alumno){
     $sql =
     'SELECT
     c.*
     FROM
     cursos c
     JOIN cursos_alumnos ca ON ca.id_curso = c.id
     JOIN usuarios u ON u.id = ca.id_alumno
     WHERE u.id = :id AND u.rol = "alumno"';
     

     $curso =[];
     $rows =parent::query($sql, ['id' => $id_alumno]);
     if(!$rows) return $curso;

     //CARGANDO MATERIAS
     $curso = $rows[0];
     $curso['materias']=cursoModel::materias_asignadas($curso['id']);

      //CARGANDO COMPAÑEROS
      $curso['alumnos']=cursoModel::alumnos_asignados($curso['id']);

      return $curso;
  }
}
