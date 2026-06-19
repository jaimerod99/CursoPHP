<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of Empleado
 *
 * @author jaime.rodcas.3
 */
class Empleado {
    //put your code here
    private $dni;
    private $nombre;
    private $apellido;
    private $salario;
    public function getDni() {
        return $this->dni;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function getApellido() {
        return $this->apellido;
    }

    public function getSalario() {
        return $this->salario;
    }

    public function setDni($dni): void {
        $this->dni = $dni;
    }

    public function setNombre($nombre): void {
        $this->nombre = $nombre;
    }

    public function setApellido($apellido): void {
        $this->apellido = $apellido;
    }

    public function setSalario($salario): void {
        $this->salario = $salario;
    }
    public function __construct($dni, $nombre, $apellido, $salario) {
        $this->dni = $dni;
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->salario = $salario;
    }
    public function imprimirPersona(){
        return "<p>Me llamo $this->nombre $this->apellido con dni $this->dni y con salario $this->salario </p>";
    }


}
