<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of Libro
 *
 * @author jaime.rodcas.3
 */
class Libro {
    private  string $titulo;
    private string $autor;
    private int $anio;
    public function __construct(string $titulo, string $autor, int $anio) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->anio = $anio;
    }
    public function getTitulo(): string {
        return $this->titulo;
    }

    public function getAutor(): string {
        return $this->autor;
    }

    public function getAnio(): int {
        return $this->anio;
    }

    public function setTitulo(string $titulo): void {
        $this->titulo = $titulo;
    }

    public function setAutor(string $autor): void {
        $this->autor = $autor;
    }

    public function setAnio(int $anio): void {
        $this->anio = $anio;
    }

        
    //put your code here
}
