<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of Producto
 *
 * @author jaime.rodcas.3
 */
class Producto {
    //put your code here
  private ?int $idProducto;
  private string $nombreProducto;
  private float $precio;
  private DateTime $fecha_caducidad;
  private int $stock;
  private $idCategoria;
   public function __construct(
        string $nombreProducto, 
        float $precio, 
        string $fecha_caducidad, // Formato: 'Y-m-d' o 'd-m-Y'
        int $stock,
        int $idCategoria,
        ?int $idProducto = null // Opcional, se asigna desde BD
    ) {
        $this->nombreProducto = $nombreProducto;
        $this->precio = $precio;
        $this->fecha_caducidad = new DateTime($fecha_caducidad);
        $this->stock = $stock;
        $this->idCategoria=$idCategoria;
        $this->idProducto = $idProducto;
    }
    public function getIdCategoria() {
        return $this->idCategoria;
    }

    public function setIdCategoria($idCategoria): void {
        $this->idCategoria = $idCategoria;
    }

        public function getIdProducto(): int {
        return $this->idProducto;
    }

    public function setIdProducto(int $idProducto): void {
        $this->idProducto = $idProducto;
    }

        public function getNombreProducto(): string {
        return $this->nombreProducto;
    }

    public function getPrecio(): float {
        return $this->precio;
    }

    public function getFecha_caducidad(): DateTime {
        return $this->fecha_caducidad;
    }

    public function getStock(): int {
        return $this->stock;
    }

    public function setNombreProducto(string $nombreProducto): void {
        $this->nombreProducto = $nombreProducto;
    }

    public function setPrecio(int $precio): void {
        $this->precio = $precio;
    }

    public function setFecha_caducidad(DateTime $fecha_caducidad): void {
        $this->fecha_caducidad = $fecha_caducidad;
    }

    public function setStock(int $stock): void {
        $this->stock = $stock;
    }



}
