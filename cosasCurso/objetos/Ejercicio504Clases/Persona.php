<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of Persona
 *
 * @author jaime.rodcas.3
 */
class Persona {
    //put your code here
    private $nombre;
    private $edad;
    private $telefono;
    
    public function getNombre() {
        return $this->nombre;
    }

    public function getEdad() {
        return $this->edad;
    }

    public function getTelefono() {
        return $this->telefono;
    }

    public function setNombre($nombre): void {
        $this->nombre = $nombre;
    }

    public function setEdad($edad): void {
        $this->edad = $edad;
    }

    public function setTelefono($telefono): void {
        $this->telefono = $telefono;
    }

    public function __construct($nombre, $edad, $telefono) {
        $this->nombre = $nombre;
        $this->edad = $edad;
        $this->telefono = $telefono;
    }
    public function mostrarDatos(){
        return "
            <p>Nombre : $this->nombre</p>
            <p>Edad: $this->edad</p>
            <p>Telefono: $this->telefono</p>
            
            
         
"; 
        
    }

     
     
    
}
