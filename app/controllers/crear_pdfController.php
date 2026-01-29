<?php

/**
 * Plantilla general de controladores
 * Versión 1.0.2
 *
 * Controlador de crear_pdf
 */
class crear_pdfController extends Controller {
  function __construct()
  {
    // Validación de sesión de usuario, descomentar si requerida
    
    if (!Auth::validate()) {
      Flasher::new('Debes iniciar sesión primero.', 'danger');
      Redirect::to('login');
    }
    
  }

  
  function crear_pdf()
  {
    $data = 
    [
      'title' => 'Crear reporte'
    ];
    View::render('crear_pdf', $data);
  }
  function index()
  {
    $data = 
    [
      'title' => 'Reemplazar título',
      'msg'   => 'Bienvenido al controlador de "crear_pdf", se ha creado con éxito si ves este mensaje.'
    ];
    
    // Descomentar vista si requerida
    View::render('index', $data);
  }

}