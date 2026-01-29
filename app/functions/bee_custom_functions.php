<?php 

/**
 * Regresa el rol del usuario
 * 
 * @return mixed
 */

function get_user_role(){
  return $rol = get_user('rol');
}
function get_default_roles(){
  return['root', 'admin'];
}
function is_root($rol){
  return in_array($rol, ['root']);
}
function is_admin($rol){
  return in_array($rol, ['admin', 'root' ]);
}
function is_profesor($rol){
  return in_array($rol, ['profesor','admin', 'root']);
}
function is_alumno($rol){
  return in_array($rol, ['alumno','admin', 'root']);
}
function is_user($rol, $roles_aceptados){
  $default = get_default_roles();

  if(!is_array($roles_aceptados)){
    array_push($default, $roles_aceptados);
    return in_array($rol, $default);
  }
  return in_array($rol, array_merge($default, $roles_aceptados));
}
/*
*0 Acceso no autorizado
*1 Accion no autorizada
*2 agregar
*3 actualizar
*4 borrar
*  @param integer $index
*   @return void
*/
function get_notificationes($index = 0)
{

  $notificaciones =
  [
    'Acceso no autorizado.',
    'Acción no autorizada.',
    'Hubo un error al agregar registro',
    'Hubo un error al actualizar registro',
    'Hubo un error al borrar registro'
  ];
  return isset($notificaciones[$index])? $notificaciones[$index]: $notificaciones[0];
}
function get_estados_usuarios(){
  return
  [
    ['activo'     , 'Activo'],
    ['suspendido' , 'Suspendido']
  ];
}
function format_estado_usuario($status){
  $placeholder = '<div class="badge %s"><i class="%s"></i>%s</div>';
  $classes     = '';
  $icon        = '';
  $text        = '';

  switch ($status) {
    case 'activo':
      $classes ='badge-success';
      $icon    ='fas fa-check';
      $text    ='Activo';
      break;
    case 'suspendido':
      $classes ='badge-danger';
      $icon    ='fas fa-times';
      $text    ='Suspendido';
      break;
    default:
    $classes ='badge-success';
    $icon    ='fas fa-check';
    $text    ='Activo';
    break;
  }
  return sprintf($placeholder, $classes, $icon, $text);
}

function mail_confirmar_cuenta($id_usuario)
{
  if(!$usuario = usuarioModel::by_id($id_usuario)) return false;
  
  $nombre = $usuario['nombres'];
  $hash   = $usuario['hash'];
  $email  = $usuario['email'];
  $status = $usuario['status'];

  //SI EL ESTADO NO ES PENDIENTE EL STATUS NO REQUIERE ACTIVACION

  if($status !== 'pendiente') return false;

  $subjet = sprintf('Confirma tu correo electronico por favor %s', $nombre);
  $alt    = sprintf('Debes confrimar tu correro electronico para poder ingresar a %s. ', get_sitename());
  $url    = buildURL(URL.'login/Activate', ['email' =>$email, 'hash'=>$hash], false, false);
  $text   = '!Hola %s¡ <br>Para ingresar al sistema de <b>%s</b> primero debes confirmar tu direccion de correo electronico dando clic en el siguiente enlace seguro: <a href="%s">%s</a>';
  $body   = sprintf($text, $nombre, get_sitename(),$url,$url);

  // CREANDO EL CORREO ELECTRONICO
  if(send_email(get_siteemail(), $email, $subjet,$body,$alt) !==true) return false;

  return true;



}
function mail_recuperacion_contrasena($id_usuario){
  $usuario =usuarioModel::by_id($id_usuario);
  if(empty($usuario))return false;

  //UN ARRAY PARA UN NUEVO TOKEN DE CONTRASEÑA
  $email  = $usuario['email'];
  $nombre = $usuario['nombre_completo'];
  $token = generate_token();
  $url = buildURL(URL. 'login/password', ['id' =>$id_usuario, 'token' => $token], false, false);
  $post =
  [
  'tipo'  =>'token_recuperacion',
  'id_ref'=> 0,
  'id_usuario' =>$id_usuario,
  'titulo'=>'Token de recuperacion de contraseña.',
  'contenido' =>$token,
  'permalink'=>$url,
  'creado'=>now()
  ];
  //AGREGANDO EL POST TOKEN A LA BASE DE DATOS
  if(!$id_post =postModel::add(postModel::$t1, $post)){
    return false;
  }

  $subjet = sprintf('Recuperacion de contraseña para $s', $nombre);
  $alt    ='Ingresa para realizar el cambio de contraseña para tu cuenta.';
  $text   ='¡Hola %s! <br>Para actualizar tu contraseña ingresa al siguiente enlace: <a href="%s">%s</a>';
  $body   = sprintf($text, $nombre, $url, $url);

  //CREANDO CORREO ELECTRONICO
  if(send_email(get_siteemail(),$email, $subjet, $body,$alt)!== true ) return false;
  return true;
} 
/**
 * Enviar email de suspencion de cuenta
 * 
 * @param integer $id_usuario
 * @return bool
 */
function mail_suspension_cuenta($id_usuario){
  $usuario = usuarioModel::by_id($id_usuario);
  if(empty($usuario)) return false;

  $nombre = $usuario['nombre_completo'];
  $email  = $usuario['email'];
  $status = $usuario['status'];

  if($status !== 'suspendido') return false;
  $subjet = sprintf('%s tu cuenta ha sido suspendida', $nombre);
  $alt    = sprintf('Regulariza tu situación %s para poder ingresar.', get_sitename());
  $text   ='Hola %s<br>Te informamos que tu cuenta ha sido suspendida, regulariza tu situacion para poder ingresar de nuevo a  <b>%s</b>';
  $body   = sprintf($text, $nombre, get_sitename());

  //CREANDO CORREO ELECTRONICO
  if(send_email(get_siteemail(), $email, $subjet, $body, $alt) !== true)return false;
  return true;
}
/**
 * Enviar email de retiro de suspencion
 * 
 * @param integer $id_usuario
 * @return bool
 */
function mail_retirar_suspencion_cuenta($id_usuario){
  $usuario = usuarioModel::by_id($id_usuario);
  if(empty($usuario)) return false;

  $nombre = $usuario['nombre_completo'];
  $email  = $usuario['email'];
  $status = $usuario['status'];

  if($status === 'suspendido') return false;
  $subjet = sprintf('%s suspension retirada de tu ceunta', $nombre);
  $alt    = sprintf('Puedes ingresar de nuevo a %s.', get_sitename());
  $text   ='Hola %s<br>Te informamos que tu cuenta ha sido habilitada,ya puedes ingresar de nuevo a  <b>%s</b>';
  $body   = sprintf($text, $nombre, get_sitename());

  //CREANDO CORREO ELECTRONICO
  if(send_email(get_siteemail(), $email, $subjet, $body, $alt) !== true)return false;
  return true;
}
/**
 * REGRESA LOS ESTADOS DISPONIBLES PARA LA LECCION
 * 
 * @return array
 * 
 */
function get_estados_lecciones(){

  return
  [
    ['borrador', 'Borrador'],
    ['publica',  'Publicada']
  ];
}
function format_estado_leccion($status){
  $placeholder = '<div class="badge %s"><i class="%s"></i>%s</div>';
  $classes     = '';
  $icon        = '';
  $text        = '';

  switch ($status) {
    case 'borrador':
      $classes ='badge-info';
      $icon    ='fas fa-eraser';
      $text    ='Borrador';
      break;
    case 'publica':
      $classes ='badge-success';
      $icon    ='fas fa-check';
      $text    ='Publicada';
      break;

    default:
      $classes ='badge-danger';
      $icon    ='fas fa-question';
      $text    ='Desconocido';
      break;
  }
  return sprintf($placeholder, $classes, $icon, $text);
}
function format_tiempo_restante($fecha)
{
  $output = '';
  $segundos =strtotime($fecha)- time();
  $segundos = $segundos < 0 ? 0 : $segundos;
  $minutos = $segundos / 60;
  $horas = $minutos / 60;
  $dias = $horas / 24;
  $semanas = $dias / 7;
  $meses = $semanas / 4;
  $anos = $meses / 12;

  switch(true){
    case  $anos >= 1:
      $anos = floor($anos);
      $output = sprintf('%s %s', $anos, $anos === 1 ? 'años restantes.' : 'años restantes. ');
      break;
    case  $meses >= 2:
      $output = sprintf('%s meses restantes. ', floor($meses));
      break;
    case $semanas >= 2:
      $output = sprintf('%s semanas restantes. ', floor($semanas));
      break;
    case $dias >= 3:
      $output = sprintf('%s dias restantes. ', floor($dias));
      break;
    case $horas >= 2:
      $output = sprintf('%s horas restantes. ', floor($horas));
      break;
    case $minutos >= 2:
      $output = sprintf('%s minutos restantes. ', floor($minutos));
      break;
    case $segundos >= 0:
      $output = sprintf('%s segundos restantes. ', floor($segundos));
      break;
    case $segundos === 0:
      $output = 'El tiempo se ha terminado.';
      break;
    default:
      $output = 'Deconocido';
      break;
  }
  return $output;
}
function get_ingresos()
{
  return
  [
    ['Enero'      , 5234],
    ['Febrero'      , 2113],
    ['Marzo'      , 1212],
    ['Abril'      , 1214],
    ['Mayo'      , 1114], 
    ['Junio'      , 2234],
    ['Julio'      , 2234],
    ['Agosto'      , 3234],
    ['Septiembre'  , 4234],
    ['Octubre'      , 5234],
    ['Noviembre'      , 6234],
    ['Diciembre'      , 3234]
  ];
}
function get_proyecto()
{
  return
  [
    [
      'titulo' => 'Califiacion del Sistema Escolar',
      'tipo'   => 'danger',
      'progreso' => 100
    ],
    [
      'titulo' => 'Porcentaje de Alumnos',
      'tipo'   => 'warning',
      'progreso' => rand(40, 90)
    ],
    [
      'titulo' => 'Total de Profesores',
      'tipo'   => 'primary',
      'progreso' => rand(10, 90)
    ],
    [
      'titulo' => 'Total de Materias',
      'tipo'   => 'info',
      'progreso' => rand(20, 70)
    ],
    [
      'titulo' => 'Total de Cursos',
      'tipo'   => 'succes',
      'progreso' => rand(30, 90)
    ]
  ];
}