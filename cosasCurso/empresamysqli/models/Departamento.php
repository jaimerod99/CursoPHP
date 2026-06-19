<?php
/**
 * Clase Departamento
 * Se corresponde con la tabla Departamento
 * @author Amelia Ruiz
 * @version 1.0
 * @since 05/02/2024
 */
class Departamento
{
   private int $id;
   private string $nombre;
   //const TABLA = 'departamento';
   public function getId()
   {
      return $this->id;
   }
   public function getNombre()
   {
      return $this->nombre;
   }
   public function setNombre($nombre)
   {
      $this->nombre = $nombre;
   }
   public function __construct($id, $nombre)
   {
      $this->id = $id;
      $this->nombre = $nombre;
   }
   public function __toString()
   {
    return self::class . ": " . $this->id . " " . $this->nombre;
   }
}
?>
