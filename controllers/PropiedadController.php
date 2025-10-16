<?php

namespace Controllers;

use MVC\Rauter;
use model\Propiedad;
use model\vendedor;
use Intervention\Image\ImageManager as Image;
use Intervention\Image\Drivers\Gd\Driver;

class PropiedadController
{
    public static function index(Rauter $rauter)
    {
        $propiedades = Propiedad::all();
        $vendedores = vendedor::all();
        $resultado = $_GET['resultado'] ?? null;

        $rauter->render('propiedade/admin', [
            'propiedades' => $propiedades,
            'resultado' => $resultado,
            'vendedores' => $vendedores
        ]);
    }
    public static function crear(Rauter $rauter)
    {
        $propiedad = new Propiedad();
        $vendedores = vendedor::all();
        $errores = Propiedad::getErrores();
        

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $propiedad = new Propiedad($_POST['propiedad']);
           // debuguear($propiedad);
            // Generar nombre unico
            $nombreImagen = md5(uniqid(rand(), true)) . ".jpg";
            if ($_FILES['propiedad']['tmp_name']['imagen']) {
               
                $maneger = new Image(Driver::class);
                
                $imagen = $maneger->read($_FILES['propiedad']['tmp_name']['imagen'])->cover(30, 30);
               
                $propiedad->setImagen($nombreImagen);
                
            }
            $errores = $propiedad->validar();

            if (empty($errores)) {

                // Crear carpeta de imagenes
                if (!is_dir(CARPETAS_IMAGENES)) {
                    mkdir(CARPETAS_IMAGENES);
                }
                //Guarda la imagen en el servidro
                $imagen->save(CARPETAS_IMAGENES . $nombreImagen);
                $propiedad->guardar();
            }
        }

        $rauter->render('propiedade/crear', [
            'propiedad' => $propiedad,
            'vendedores' => $vendedores,
            'errores' => $errores
        ]);
    }
    public static function actualizar(Rauter $rauter)
    {
        $id = ValidarID('/admin');
        $propiedad = Propiedad::find($id);
        $errores = Propiedad::getErrores();
        $vendedores = vendedor::all();


        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            // debuguear($_POST['propiedad']);
            $args = $_POST['propiedad'];
            $propiedad->sincronizar($args);

            $errores = $propiedad->validar();
            //subidad de archivos
            // Generar nombre unico
            $nombreImagen = md5(uniqid(rand(), true)) . ".jpg";

            if ($_FILES['propiedad']['tmp_name']['imagen']) {
                $maneger = new Image(Driver::class);
                $imagen = $maneger->read($_FILES['propiedad']['tmp_name']['imagen'])->cover(30, 20);
                $propiedad->setImagen($nombreImagen);
            }

            if (empty($errores)) {
                if ($_FILES['propiedad']['tmp_name']['imagen']) {
                    $imagen->save(CARPETAS_IMAGENES . $nombreImagen);
                }
                $propiedad->guardar();
                //   debuguear($propiedad);
            }
        }

        $rauter->render('propiedade/actualizar', [
            'propiedad' => $propiedad,
            'vendedores' => $vendedores,
            'errores' => $errores
        ]);
    }
    public static function eliminar(Rauter $rauter)
    {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Eliminar
            $id = $_POST['id'];
            $id = filter_var($id, FILTER_VALIDATE_INT);
            if ($id) {
                $tipo = $_POST['tipo'];

                //ELiminar la imagen
                if (validarTipoContenido($tipo)) {
                    $propiedad = Propiedad::find($id);
                    $propiedad->eliminar();
                }
            }
        }
          $rauter->render('propiedade/eliminar', [
            'propiedad' => $propiedad
           
        ]);

        
    }
}
