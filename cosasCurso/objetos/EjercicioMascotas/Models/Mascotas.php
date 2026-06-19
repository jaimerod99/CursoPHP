<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of Mascotas
 *
 * @author jaime.rodcas.3
 */
class Mascotas {
    //put your code here
    private string $id;
    private string $nombre;
    private string $fechaNacimiento;
    private string $foto="";
    private array $vacunas;
    public function __construct( string $nombre, string $fechaNacimiento, string $foto, array $vacunas) {
        $this->id = "P".uniqid();
        $this->nombre = $nombre;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->foto = $foto;
        $this->vacunas = $vacunas;
    }
    public function getId(): string {
        return $this->id;
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getFechaNacimiento(): string {
        return $this->fechaNacimiento;
    }

    public function setFechaNacimiento(string $fechaNacimiento): void {
        $this->fechaNacimiento = $fechaNacimiento;
    }

        public function getFoto(): string {
        return $this->foto;
    }

    public function getVacunas(): array {
        return $this->vacunas;
    }

    public function setId(string $id): void {
        $this->id = $id;
    }

    public function setNombre(string $nombre): void {
        $this->nombre = $nombre;
    }

    

    public function setFoto(string $foto): void {
        $this->foto = $foto;
    }

    public function setVacunas(array $vacunas): void {
        $this->vacunas = $vacunas;
    }



}
