<?php

/**
 * Plantilla general de modelos
 * Versión 1.0.1
 *
 * Modelo de segundo_trimestre
 */
class segundo_trimestreModel extends Model {
  public static $t1   = 'st_alumnos'; // Nombre de la tabla en la base de datos;
  public static $t2   = 'usuarios';// Nombre de tabla 2 que talvez tenga conexión con registros
  public static $t3   = 'cursos_alumnos';//public static $t2 = '__tabla 2___'; 
  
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
    $sql = 'SELECT * FROM st_alumnos  ORDER BY id DESC';
    return ($rows = parent::query($sql)) ? $rows : [];
  }
  static function all_paginated()
  {
    // Todos los registros
    $sql = 'SELECT * FROM st_alumnos  ORDER BY id DESC';
    return ($rows = parent::query($sql)) ? $rows : [];
  }

  static function by_id($id)
  {
    // Un registro con $id
    $sql = 'SELECT * FROM st_alumnos AND id_alumno = :id';
    return ($rows = parent::query($sql, ['id' => $id])) ? $rows[0] : [];
  }
  static function listar_notas($id)
  {
    // Un registro con $id
    $sql =
    'SELECT nombre_completo, ser, saber, hacer, decidir, autoevaluacion
    from usuarios u
    inner join st_alumnos t
    where u.id = :id_alumno LIMIT 1';
    return ($rows = parent::query($sql, ['id_alumno' => $id])) ? $rows[0] : [];
  }
  

  static function cursos_asignados($id_profesor)
  {
    $sql =
      'SELECT DISTINCT c. *
    FROM 
    cursos c
    JOIN cursos_materias cm ON cm.id_curso = c.id
    JOIN materias_profesores mp ON mp.id = cm.id_mp
    WHERE mp.id_profesor = :id';
    return PaginationHandler::paginate($sql, ['id' => $id_profesor]);
  }

  //PROBAR ESTE  QUERY, AUN NO FUNCIONA
  static function asignado_a_curso($id_profesor, $id_curso)
  {
    $sql =
      'SELECT DISTINCT c. *
    FROM 
    cursos c
    JOIN cursos_materias cm ON cm.id_curso = c.id
    JOIN materias_profesores mp ON mp.id = cm.id_mp
    WHERE mp.id_profesor = :id_profesor AND c.id = :id_curso';
    return parent::query($sql, ['id_profesor' => $id_profesor, 'id_curso' => $id_curso]) ? true : false;
  }
  static function alumnos_notas()
  {
    $sql =
      'SELECT nombre_completo, ser, saber, hacer, decidir, autoevaluacion
      from usuarios u
      inner join st_alumnos t
      where u.id = t.id_alumno';
    return ($rows = parent::query($sql)) ? $rows : [];
  }

  static function ver_nota($id_curso)
  {
    $sql =
      'SELECT *
    from usuarios u 
    inner join st_alumnos t
    on u.id = t.id_alumno
    inner join cursos_alumnos ca
    on t.id_alumno = ca.id_alumno
    where ca.id_curso = :id';
    return PaginationHandler::paginate($sql, ['id' => $id_curso]);
  }
}

