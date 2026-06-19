<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of Coordenada
 *
 * @author jaime.rodcas.3
 */
class Coordenada {
    
    private string $latitud;
    private string $longitud;
    public function __construct(string $latitud, string $longitud) {
        $this->latitud = $latitud;
        $this->longitud = $longitud;
    }
    public function getLatitud(): string {
        return $this->latitud;
    }

    public function getLongitud(): string {
        return $this->longitud;
    }

    public function setLatitud(string $latitud): void {
        $this->latitud = $latitud;
    }

    public function setLongitud(string $longitud): void {
        $this->longitud = $longitud;
    }



    
}
