<?php
// models/Producto.php
class Producto {
    public $pro_id;
    public $nombre;
    public $precio;
    public $stock;

    public function __construct($pro_id, $nombre, $precio, $stock) {
        $this->pro_id = $pro_id;
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->stock = $stock;
    }

    // Getters
    public function getPro_id() { return $this->pro_id; }
    public function getNombre() { return $this->nombre; }
    public function getPrecio() { return $this->precio; }
    public function getStock() { return $this->stock; }
}