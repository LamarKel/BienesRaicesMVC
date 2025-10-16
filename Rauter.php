<?php

namespace MVC;

use Dom\Document;

class Rauter
{
    public $rutasGet = [];
    public $rutasPost = [];
    
    public function get($url, $fn)
    {
        $this->rutasGet[$url] = $fn;
    }
    //metodo post
      public function post($url, $fn)
    {
        $this->rutasPost[$url] = $fn;
    }
    public function ComprobarRutas()
    {
        $urlActual = $_SERVER['PATH_INFO'] ?? '/';
        $metodo = $_SERVER['REQUEST_METHOD'];
          // debuguear($urlActual);
        if ($metodo === 'GET') {
            $fn = $this->rutasGet[$urlActual] ?? null;
                     
        }else{
            $fn = $this->rutasPost[$urlActual] ?? null;
        }

        if ($fn) {
            call_user_func($fn, $this);
        } else {
            echo "Pagina no encotradad";
           
        }
    }
    //mostrar vista
    public function render($view, $dato=[])
    {
        foreach($dato as $key => $value){
            $$key = $value;
        }
        ob_start(); // almacenamiento en memoria durante un momento
        include_once __DIR__ . "/views/$view.php";
        $contenido = ob_get_clean(); //limpiar la memoria buffer
        include_once __DIR__ . "/views/layaut.php";
    }
}
