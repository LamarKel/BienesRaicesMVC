<?php
require_once __DIR__ . '/../includes/app.php';
use MVC\Rauter;
use Controllers\PropiedadController;
use Controllers\VendedorController;
use model\vendedor;

$rauter = new Rauter();

$rauter->get('/admin', [PropiedadController::class, 'index']);
$rauter->get('/propiedad/crear', [PropiedadController::class, 'crear']);
$rauter->post('/propiedad/crear', [PropiedadController::class, 'crear']);
$rauter->get('/propiedad/actualizar', [PropiedadController::class, 'actualizar']);
$rauter->post('/propiedad/actualizar', [PropiedadController::class, 'actualizar']);
$rauter->post('/propiedad/eliminar', [PropiedadController::class, 'eliminar']);

$rauter->get('/vendedor/crear', [VendedorController::class, 'crear']);
$rauter->post('/vendedor/crear', [VendedorController::class, 'crear']);
$rauter->get('/vendedor/actualizar', [VendedorController::class, 'actualizar']);
$rauter->post('/vendedor/actualizar', [VendedorController::class, 'actualizar']);
$rauter->post('/vendedor/eliminar',[VendedorController::class, 'eliminar']);


$rauter->ComprobarRutas();