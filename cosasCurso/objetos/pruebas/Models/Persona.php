<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of Persona
 *
 * @author USUARIO
 */
class Persona {
    //put your code here
    private string $id;
    private string $nombre;
    private int $edad;
    private string $genero;
    private bool $activo;
    private string $observaciones;
    private string $foto="";
    public function __construct( string $nombre, int $edad, string $genero, bool $activo, string $observaciones, string $foto) {
        $this->id = uniqid();
        $this->nombre = $nombre;
        $this->edad = $edad;
        $this->genero = $genero;
        $this->activo = $activo;
        $this->observaciones = $observaciones;
        $this->foto = $foto;
    }
    public function getId(): string {
        return $this->id;
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getEdad(): int {
        return $this->edad;
    }

    public function getGenero(): string {
        return $this->genero;
    }

    public function getActivo(): bool {
        return $this->activo;
    }
    public function getActivoTexto(){
        return ($this->getActivo())?"Si":"No";
    }
    public function getObservaciones(): string {
        return $this->observaciones;
    }

    public function getFoto(): string {
        return $this->foto;
    }

    public function setId(string $id): void {
        $this->id = $id;
    }

    public function setNombre(string $nombre): void {
        $this->nombre = $nombre;
    }

    public function setEdad(int $edad): void {
        $this->edad = $edad;
    }

    public function setGenero(string $genero): void {
        $this->genero = $genero;
    }

    public function setActivo(bool $activo): void {
        $this->activo = $activo;
    }

    public function setObservaciones(string $observaciones): void {
        $this->observaciones = $observaciones;
    }

    public function setFoto(string $foto): void {
        $this->foto = $foto;
    }




    
}
