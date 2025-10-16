<?php

define('TEMPLATES_URL', __DIR__ . '/templates');
define('FUNCIONES_URL', __DIR__ . 'funciones.php');
define('CARPETAS_IMAGENES', $_SERVER['DOCUMENT_ROOT'] . '/imagenes/');
function incluirTemple(string $nombre, bool $inicio = false)
{
  include TEMPLATES_URL . "/$nombre.php";
}

function estaAutenticado(): bool
{
  session_start();

  $auth = $_SESSION['login'];
  if ($auth) {
    return true;
  }
  return false;
}

function debuguear($variable)
{
  echo "<pre>";
  var_dump($variable);
  echo "</pre>";
  exit;
}
//Escapar HTML
function s($html): string
{
  $s = htmlspecialchars($html);
  return $s;
}

function validarTipoContenido($tipo)
{
  $tipos = ['propiedad', 'vendedor'];

  return in_array($tipo, $tipos);
}

function MostrarNortificacion($codigo)
{
  $mensaje = '';

  switch ($codigo) {

    case 1:
      $mensaje = "Creada Correctamente";
      break;
    case 2:
      $mensaje = "Actualizado Correctamente";
      break;
    case 3:
      $mensaje = "Eliminado Correctamente";
      break;
    default:
      $mensaje = false;
      break;
  }

  return $mensaje;
}
function ValidarID($url)
{
  //Validar
  $id = $_GET['id'];
  $id = filter_var($id, FILTER_VALIDATE_INT);
  if (!$id) {
    header("Location: $url");
  }

  return $id;
}
