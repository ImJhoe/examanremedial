<?php
// models/Cliente.php
class Cliente {
    public $cli_id;
    public $nombre;
    public $email;
    public $celular;
    public $cedula;
    public $contrasena;

    public function __construct($cli_id, $nombre, $email, $celular, $cedula, $contrasena) {
        $this->cli_id = $cli_id;
        $this->nombre = $nombre;
        $this->email = $email;
        $this->celular = $celular;
        $this->cedula = $cedula;
        $this->contrasena = $contrasena;
    }

    // Getters
    public function getCli_id() { return $this->cli_id; }
    public function getNombre() { return $this->nombre; }
    public function getEmail() { return $this->email; }
    public function getCelular() { return $this->celular; }
    public function getCedula() { return $this->cedula; }
    public function getContrasena() { return $this->contrasena; }
}