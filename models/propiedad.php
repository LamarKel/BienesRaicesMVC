<?php
namespace model;
use model\ActiveRecord;
class Propiedad extends ActiveRecord {
    protected static $tabla = "propiedades";
    protected static $columnasDB = ['id', 'titulo', 'precio', 'imagen', 'descripcion', 'habitaciones', 'ws', 'estacionamiento', 'creado', 'vendedores_id'];

    public $id;
    public $titulo;
    public $precio;
    public $imagen;
    public $descripcion;
    public $habitaciones;
    public $ws;
    public $estacionamiento;
    public $creado ;
    public $vendedores_id;

        public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->titulo = $args['titulo'] ?? '';
        $this->precio = $args['precio'] ?? '';
        $this->imagen = $args['imagen'] ?? '';
        $this->descripcion = $args['descripcion'] ?? '';
        $this->habitaciones = $args['habitaciones'] ?? '';
        $this->ws = $args['ws'] ?? '';
        $this->estacionamiento = $args['estacionamiento'] ?? '';
        $this->creado = $args['creado'] ?? date('Y/m/d');
        $this->vendedores_id = $args['vendedor'] ?? '';
    }

     public function validar()
    {
        // Validacion de campos
        if (!$this->titulo) {
            self::$errores[] = "Debes añadir un titulo";
        }
        if (!$this->precio) {
            self::$errores[] = "El precio es obligatorio";
        }
        if (strlen($this->descripcion) < 50) {
            self::$errores[] = "La descripcion debe tener al menos 50 caracteres";
        }
        if (!$this->habitaciones || $this->habitaciones < 1 || $this->habitaciones > 9) {
            self::$errores[] = "El numero de habitaciones es obligatorio y debe ser entre 1 y 9";
        }
        if (!$this->ws || $this->ws < 1 || $this->ws > 9) {
            self::$errores[] = "El numero de baños es obligatorio y debe ser entre 1 y 9";
        }
        if (!$this->estacionamiento || $this->estacionamiento < 1 || $this->estacionamiento > 9) {
            self::$errores[] = "El numero de estacionamientos es obligatorio y debe ser entre 1 y 9";
        }
        if (!$this->vendedores_id) {
            self::$errores[] = "Elige un vendedor";
        }
        if (!$this->imagen) {
            self::$errores[] = "La imagen es obligatoria";
        }
        return self::$errores;
    }

}