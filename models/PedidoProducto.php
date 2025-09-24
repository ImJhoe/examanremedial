<?php
// models/PedidoProducto.php
class PedidoProducto {
    public $pdd_id;
    public $ped_id;
    public $pro_id;
    public $cantidad;
    public $precio;
    public $valorTotal;

    public function __construct($pdd_id, $ped_id, $pro_id, $cantidad, $precio, $valorTotal) {
        $this->pdd_id = $pdd_id;
        $this->ped_id = $ped_id;
        $this->pro_id = $pro_id;
        $this->cantidad = $cantidad;
        $this->precio = $precio;
        $this->valorTotal = $valorTotal;
    }

    // Getters
    public function getPdd_id() { return $this->pdd_id; }
    public function getPed_id() { return $this->ped_id; }
    public function getPro_id() { return $this->pro_id; }
    public function getCantidad() { return $this->cantidad; }
    public function getPrecio() { return $this->precio; }
    public function getValorTotal() { return $this->valorTotal; }
}