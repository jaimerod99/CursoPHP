<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of Rectangulo
 *
 * @author jaime.rodcas.3
 */
class Rectangulo {
    //put your code here
    private $altura;
    private $ancho;
    public function getAltura() {
        return $this->altura;
    }

    public function getAncho() {
        return $this->ancho;
    }

    public function setAltura($altura): void {
        $this->altura = $altura;
    }

    public function setAncho($ancho): void {
        $this->ancho = $ancho;
    }
    public function __construct($altura, $ancho) {
        $this->altura = $altura;
        $this->ancho = $ancho;
    }
    public function imprimirRectangulo(){
        echo "<p>Rectangulo de $this->altura cm de alto y $this->ancho cm de ancho</p>";
    }


}
