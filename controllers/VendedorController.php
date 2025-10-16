<?php

namespace Controllers;

use MVC\Rauter;
use model\vendedor;

class VendedorController
{

    public static function crear(Rauter $rauter)
    {
        $vendedor = new vendedor();
        $errores = vendedor::getErrores();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $vendedor = new vendedor($_POST['vendedor']);

            $errores = $vendedor->validar();

            if (empty($errores)) {

                $vendedor->guardar();
            }
        }

        $rauter->render('vendedor/crear', [
            'vendedor' => $vendedor,
            'errores' => $errores
        ]);
    }

    public static function actualizar(Rauter $rauter)
    {
        $id = ValidarID('/admin');
        //Selecionamos ese id, en la base de dato
        $vendedor = vendedor::find($id);
        //Metodo de errores
        $errores = vendedor::getErrores();


        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $args = $_POST['vendedor'];
       
            //sincronizamos lo datos en memoria 
            $vendedor->sincronizar($args);

            $errores = $vendedor->validar();

            if (empty($errores)) {

                $vendedor->guardar();
            }
        }

        $rauter->render('vendedor/actualizar',[
            'vendedor' => $vendedor,
            'errores' => $errores
        ]);
    }
    public static function eliminar(Rauter $rauter){
         if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Eliminar
            $id = $_POST['id'];
            $id = filter_var($id, FILTER_VALIDATE_INT);
            if ($id) {
                $tipo = $_POST['tipo'];

                //ELiminar la imagen
                if (validarTipoContenido($tipo)) {
                    $vendedor = vendedor::find($id);
                    $vendedor->eliminar();
                }
            }
        }
        
    }
}
