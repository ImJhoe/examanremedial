<?php
// models/Pedido.php
class Pedido {
    public $ped_id;
    public $cli_id;
    public $fecha_pedido;
    public $total;
    public $anulado;
    public $estado;

    public function __construct($ped_id, $cli_id, $fecha_pedido, $total, $anulado = 0, $estado = 'A') {
        $this->ped_id = $ped_id;
        $this->cli_id = $cli_id;
        $this->fecha_pedido = $fecha_pedido;
        $this->total = $total;
        $this->anulado = $anulado;
        $this->estado = $estado;
    }

    // Getters
    public function getPed_id() { return $this->ped_id; }
    public function getCli_id() { return $this->cli_id; }
    public function getFecha_pedido() { return $this->fecha_pedido; }
    public function getTotal() { return $this->total; }
    public function getAnulado() { return $this->anulado; }
    public function getEstado() { return $this->estado; }
}