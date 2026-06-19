<?php
/**
 * Empleado
 */
/* The class `Empleado` in PHP represents an employee with properties for DNI, name, last name, age,
and department ID, along with getter and setter methods for each property. */
class Empleado
{
   private string $dni;
   private string $nombre;
   private string $apellidos;
   private string $edad;
   private int $iddepartamento;
   //const TABLA = 'empleado';
   public function getDni()
   {
      return $this->dni;
   }
   public function setDni($dni)
   {
      $this->dni = $dni;
   }
   public function getNombre()
   {
      return $this->nombre;
   }
   public function setNombre($nombre)
   {
      $this->nombre = $nombre;
   }
   public function getApellidos()
   {
      return $this->apellidos;
   }
   public function setApellidos($apellidos)
   {
      $this->apellidos = $apellidos;
   }
   public function getEdad()
   {
      return $this->edad;
   }
   public function setEdad($edad)
   {
      $this->edad = $edad;
   }
   public function getIddepartamento()
   {
      return $this->iddepartamento;
   }
   public function setIddepartamento($iddepartamento)
   {
      $this->iddepartamento = $iddepartamento;
   }
   public function __construct($dni, $nombre,$apellidos,$edad,$iddepartamento)
   {
      $this->dni        = $dni;
      $this->nombre     = $nombre;
      $this->apellidos  = $apellidos;
      $this->edad       = $edad;
      $this->iddepartamento = $iddepartamento;
   }
}
?>
