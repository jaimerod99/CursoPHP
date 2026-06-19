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
    private string $nombre;
    private int $precio;
    private string $tipo;
    private bool $notificaciones;
    private array $caracteristicas;
    public function __construct( string $nombre, string $tipo, bool $notificaciones,
            array $caracteristicas) {
        $this->id = uniqid();
        $this->nombre = $nombre;
        $this->precio = rand(10,50);
        $this->tipo = $tipo;
       
        $this->notificaciones=$notificaciones;
       
        $this->caracteristicas=$caracteristicas;
    }
    public function getId(): string {
        return $this->id;
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getPrecio(): int {
        return $this->precio;
    }

    public function getTipo(): string {
        return $this->tipo;
    }

    public function getNotificaciones(): bool {
        return $this->notificaciones;
    }

    public function setId(string $id): void {
        $this->id = $id;
    }

    public function setNombre(string $nombre): void {
        $this->nombre = $nombre;
    }

    public function setPrecio(int $precio): void {
        $this->precio = $precio;
    }

    public function setTipo(string $tipo): void {
        $this->tipo = $tipo;
    }

    public function setNotificaciones(bool $notificaciones): void {
        $this->notificaciones = $notificaciones;
    }
    public function getNotificacionesTexto(): string {
        return $this->notificaciones ? "Sí" : "No";
    }
    public function getCaracteristicas(): array {
        return $this->caracteristicas;
    }

    public function setCaracteristicas(array $caracteristicas): void {
        $this->caracteristicas = $caracteristicas;
    }







}
