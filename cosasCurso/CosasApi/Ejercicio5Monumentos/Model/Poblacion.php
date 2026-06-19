<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of Poblacion
 *
 * @author jaime.rodcas.3
 */
class Poblacion {
    //put your code here
    private string $provincia;
    private string $municipio;
    private string $localidad;
    public function __construct(string $provincia, string $municipio, string $localidad) {
        $this->provincia = $provincia;
        $this->municipio = $municipio;
        $this->localidad = $localidad;
    }
    public function getProvincia(): string {
        return $this->provincia;
    }

    public function getMunicipio(): string {
        return $this->municipio;
    }

    public function getLocalidad(): string {
        return $this->localidad;
    }

    public function setProvincia(string $provincia): void {
        $this->provincia = $provincia;
    }

    public function setMunicipio(string $municipio): void {
        $this->municipio = $municipio;
    }

    public function setLocalidad(string $localidad): void {
        $this->localidad = $localidad;
    }



}
