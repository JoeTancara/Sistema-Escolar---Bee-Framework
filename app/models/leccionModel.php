<?php

/**
 * Plantilla general de modelos
 * Versión 1.0.1
 *
 * Modelo de leccion
 */
class leccionModel extends Model
{
  public static $t1   = 'lecciones'; // Nombre de la tabla en la base de datos;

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
    $sql = 'SELECT * FROM lecciones ORDER BY id DESC';
    return ($rows = parent::query($sql)) ? $rows : [];
  }
  static function all_paginated()
  {
    // Todos los registros
    $sql = 'SELECT 
    l.*,
    u.nombre_completo AS profesor,
    m.nombre AS materia
    FROM lecciones l 
    LEFT JOIN usuarios u ON u.id = l.id_profesor
    LEFT JOIN materias m ON m.id = l.id_materia
    ORDER BY id DESC';
    return PaginationHandler::paginate($sql);
  }

  static function by_id($id)
  {
    // Un registro con $id
    $sql =
    'SELECT l.*,
    m.nombre AS materia, 
    p.nombre_completo AS profesor
    FROM lecciones l 
    LEFT JOIN usuarios p ON p.id = l.id_profesor AND p.rol = "profesor"
    LEFT JOIN materias m ON m.id = l.id_materia
    WHERE l.id = :id LIMIT 1';
    return ($rows = parent::query($sql, ['id' => $id])) ? $rows[0] : [];
  }
  static function by_materia_profesor($id_materia, $id_profesor)
  {

    $sql =
      'SELECT 
    l.*,
    m.nombre AS materia,
    u.nombre_completo AS  profesor 
    FROM 
    lecciones l 
    JOIN materias_profesores mp ON mp.id_materia = l.id_materia
    AND mp.id_profesor = l.id_profesor
    LEFT JOIN materias m ON m.id = mp.id_materia
    LEFT JOIN usuarios u ON u.id = mp.id_profesor AND u.rol = "profesor"
    WHERE 
    l.id_materia = :id_materia AND l.id_profesor = :id_profesor';
    return PaginationHandler::paginate($sql, ['id_materia' => $id_materia, 'id_profesor' => $id_profesor]);
  }
  static function by_materia($id_materia)
  {

    $sql =
      'SELECT 
    l.*,
    m.nombre AS materia,
    u.nombre_completo AS  profesor 
    FROM 
    lecciones l 
    JOIN materias_profesores mp ON mp.id_materia = l.id_materia
    AND mp.id_profesor = l.id_profesor
    LEFT JOIN materias m ON m.id = mp.id_materia
    LEFT JOIN usuarios u ON u.id = mp.id_profesor AND u.rol = "profesor"
    WHERE 
    l.id_materia = :id_materia';
    return PaginationHandler::paginate($sql, ['id_materia' => $id_materia]);
  }
  static function by_alumno($id_alumno, $publicadas = true, $id_materia = null, $id_profesor = null)
  {
    //TODAS LAS LECCIONES PUBLICADAS
    if($publicadas === true){
      $sql =
      'SELECT
      l.*,
      m.nombre AS materia,
      u.nombre_completo AS profesor
      FROM lecciones l
      JOIN materias_profesores mp ON mp.id_materia = l.id_materia AND mp.id_profesor = l.id_profesor
      LEFT JOIN materias m ON m.id = mp.id_materia
      LEFT JOIN usuarios u ON u.id = mp.id_profesor AND u.rol = "profesor"
      LEFT JOIN cursos_materias cm ON cm.id_mp = mp.id
      LEFT JOIN cursos c ON c.id = cm.id_curso
      JOIN cursos_alumnos ca ON ca.id_curso = c.id
      WHERE ca.id_alumno = :id_alumno AND l.status IN ("publica") ' .($id_materia === null || $id_profesor === null ? '' : 'AND l.id_materia = :id_materia AND l.id_profesor = :id_profesor');
  
      $data =
        [
          'id_alumno' => $id_alumno
        ];
      if ($id_materia !== null && $id_profesor !== null) {
        $data['id_materia'] = $id_materia;
        $data['id_profesor'] = $id_profesor;
      }
      return PaginationHandler::paginate($sql, $data);  
    }
    //TODAS LAS LECCIONES SIN IMPORTAR SU STATUS
    $sql =
    'SELECT
    l.*,
    m.nombre AS materia,
    u.nombre_completo AS profesor
    FROM lecciones l
    JOIN materias_profesores mp ON mp.id_materia = l.id_materia AND mp.id_profesor = l.id_profesor
    LEFT JOIN materias m ON m.id = mp.id_materia
    LEFT JOIN usuarios u ON u.id = mp.id_profesor AND u.rol = "profesor"
    LEFT JOIN cursos_materias cm ON cm.id_mp = mp.id
    LEFT JOIN cursos c ON c.id = cm.id_curso
    JOIN cursos_alumnos ca ON ca.id_curso = c.id
    WHERE ca.id_alumno = :id_alumno' . ($id_materia === null || $id_profesor === null ? '' : 'AND l.id_materia = :id_materia AND l.id_profesor = :id_profesor');

    $data =
      [
        'id_alumno' => $id_alumno
      ];
    if ($id_materia !== null AND $id_profesor !== null) {
      $data['id_materia'] = $id_materia;
      $data['id_profesor'] = $id_profesor;
    }
    return PaginationHandler::paginate($sql, $data);
  }
  static function total_by_year($año = null)
  {
    $año = $año === null ? date('Y') : $año;
    $sql = 
    "SELECT
      Months.mm AS mes,
      Months.m AS month,
      COUNT(l.id) AS total
    FROM
    (
      SELECT 1 AS m, 'Enero' AS mm
      UNION SELECT 2 AS m, 'Febrero' AS mm
      UNION SELECT 3 AS m, 'Marzo' AS mm
      UNION SELECT 4 AS m, 'Abril' AS mm
      UNION SELECT 5 AS m, 'Mayo' AS mm
      UNION SELECT 6 AS m, 'Junio' AS mm
      UNION SELECT 7 AS m, 'Julio' AS mm
      UNION SELECT 8 AS m, 'Agosto' AS mm
      UNION SELECT 9 AS m, 'Septiembre' AS mm
      UNION SELECT 10 AS m, 'Octubre' AS mm
      UNION SELECT 11 AS m, 'Noviembre' AS mm
      UNION SELECT 12 AS m, 'Diciembre' AS mm
    )AS Months
    LEFT JOIN lecciones l ON Months.m = MONTH(l.creado)
    AND YEAR(l.creado) = :ano GROUP BY Months.m";

    return parent::query($sql, ['ano' => $año]);
  }
}
