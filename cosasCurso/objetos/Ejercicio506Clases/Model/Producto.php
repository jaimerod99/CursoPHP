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
   private string $id;
    private string $nombre; //text
    private string $descripcion; //textarea
    private float $precio; //number
    private string $categoria; //select
    private string $fecha; //fecha
    
    public function __construct(string $nombre, string $descripcion, float $precio, string $categoria, string $fecha) {
        $this->id=uniqid();
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->precio = $precio;
        $this->categoria = $categoria;
        $this->fecha = $fecha;
    }
    public function getId(): string {
        return $this->id;
    }

    public function setId(string $id): void {
        $this->id = $id;
    }

    
        public function getNombre(): string {
        return $this->nombre;
    }

    public function getDescripcion(): string {
        return $this->descripcion;
    }

    public function getPrecio(): float {
        return $this->precio;
    }

    public function getCategoria(): string {
        return $this->categoria;
    }

    public function getFecha(): string {
        return $this->fecha;
    }

    public function setNombre(string $nombre): void {
        $this->nombre = $nombre;
    }

    public function setDescripcion(string $descripcion): void {
        $this->descripcion = $descripcion;
    }

    public function setPrecio(float $precio): void {
        $this->precio = $precio;
    }

    public function setCategoria(string $categoria): void {
        $this->categoria = $categoria;
    }

    public function setFecha(string $fecha): void {
        $this->fecha = $fecha;
    }
    public function mostrarProducto(){
        return "<p>Nombre : $this->nombre , Descripcion: $this->descripcion ,Precio: $this->precio , Categoria: $this->categoria, Fecha: $this->fecha </p>";
     
        
    }


}
