<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of Gato
 *
 * @author jaime.rodcas.3
 */
include 'Animal.php';
class Gato extends Animal {
    private $raza;
    public function __construct($sexo,$raza) {
        parent::__construct($sexo);
        $this->raza = $raza;
    }

    public function getRaza() {
        return $this->raza;
    }

    public function setRaza($raza): void {
        $this->raza = $raza;
    }
    public function maulla(){
        return 'miau';
    }
    public function mostrarAnimal(){
        return "El animal de sexo :".$this->getSexo()." hace". $this->maulla()." y ".$this->duerme();
    }

}
