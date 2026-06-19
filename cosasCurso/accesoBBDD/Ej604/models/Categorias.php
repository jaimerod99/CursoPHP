<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

class Categoria{
    private int $idCategoria;
    private string $nombreCategoria;
    public function __construct(int $idCategoria,string $nombreCategoria) {
        $this->idCategoria=$idCategoria;
        $this->nombreCategoria = $nombreCategoria;
    }
    public function getIdCategoria(): int {
        return $this->idCategoria;
    }

    public function getNombreCategoria(): string {
        return $this->nombreCategoria;
    }

    public function setIdCategoria(int $idCategoria): void {
        $this->idCategoria = $idCategoria;
    }

    public function setNombreCategoria(string $nombreCategoria): void {
        $this->nombreCategoria = $nombreCategoria;
    }



    
    
}