<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of Alumno
 *
 * @author jaime.rodcas.3
 */
class Alumno {
    //put your code here
    private string $id;
    private string $nombre;
    private string $rol;
    private string $email;
    private int $edad;
    public function __construct( string $nombre, string $rol, string $email, int $edad) {
        $this->id = uniqid();
        $this->nombre = $nombre;
        $this->rol = $rol;
        $this->email = $email;
        $this->edad = $edad;
    }
    public function getId(): string {
        return $this->id;
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getRol(): string {
        return $this->rol;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getEdad(): int {
        return $this->edad;
    }

    public function setId(string $id): void {
        $this->id = $id;
    }

    public function setNombre(string $nombre): void {
        $this->nombre = $nombre;
    }

    public function setRol(string $rol): void {
        $this->rol = $rol;
    }

    public function setEmail(string $email): void {
        $this->email = $email;
    }

    public function setEdad(int $edad): void {
        $this->edad = $edad;
    }



  



}
