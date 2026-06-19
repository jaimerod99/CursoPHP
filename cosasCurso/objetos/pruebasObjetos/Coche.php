<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of Coche
 *
 * @author jaime.rodcas.3
 */
class Coche {
    //put your code here
    private $marca;
    private $modelo;
    private $matricula;
       public function getMarca() {
        return $this->marca;
  }
   public function getModelo() {
        return $this->modelo;
  }
   public function setMarca($marca) {
        $this->marca = $marca;
    }
   public function setModelo($modelo) {
        $this->modelo = $modelo;
    }
    public function obtenerInformacion() {
        return "Este es un coche de la marca $this->marca, modelo $this->modelo.";
    }
    public function __construct($marca, $modelo, $matricula) {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->matricula = $matricula;
    }

}
