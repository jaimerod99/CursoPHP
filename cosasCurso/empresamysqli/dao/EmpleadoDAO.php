<?php
 include_once '../config/Conexionmysqli.php';
 include_once '../models/Empleado.php';
/**
 * En esta clase se gestionan todas las operaciones de insercion, borrado, 
 * eliminacion, leer un registro y leer todos los registros de la tabla
 * empleado de la BBDD
 * @author Nombre
 * @version 1.0
 * @since 05/02/2024
 */
 class EmpleadoDAO {
    /**
     * Este método permite
     *
     * @param [type] $empleado
     * @return void
     */
	public function insertar($empleado){
         $rdo=false; 
	 $conexion = new Conexionmysqli();
        //ALTA EN LA BASE DE DATOS
	 $sql = $conexion->prepare("INSERT INTO Empleado (dni, nombre, apellidos, edad, iddepartamento) VALUES (?,?,?,?,?)");
         $dni=          $empleado->getDni();
         $nombre=       $empleado->getNombre();
         $apellidos=    $empleado->getApellidos();
         $edad=         $empleado->getEdad();
         $iddepartamento=$empleado->getIddepartamento();
         $sql->bind_param('sssii',$dni,$nombre,$apellidos,$edad,$iddepartamento);
        if ($sql->execute() === TRUE) 
	{
                echo "Nuevo registro, SUCCESS";
                $rdo=true;
        }  
        else {
		echo 'Ha surgido un error';
        }
	$sql->close();
        $conexion->close();  
        return $rdo;
	}
    /**
     * Este método permite
     *
     * @param [type] $dni
     * @return void
     */
    public function buscarPorDni($dni){
            $conexion = new Conexionmysqli();
            $sql = $conexion->prepare('SELECT * FROM empleado WHERE dni = ?');
            $sql->bind_param('s', $dni);
            $sql->execute();
            $result =   $sql->get_result();
            $row =      $result->fetch_assoc();
            if($row)  return new Empleado($row['dni'], $row['nombre'], $row['apellidos'],$row['edad'],$row['iddepartamento']);
            else       return false;
     }
     /**
      * Este método permite
      *
      * @param [type] $empleado
      * @return void
      */
    public function modificar($empleado){
          $rdo=false;
          $Empleadoresul=$this->buscarPorDni($empleado->getDni());
            if ($Empleadoresul) 
            {  
                $conexion = new Conexionmysqli();
                $sql = $conexion->prepare('UPDATE Empleado SET nombre=?, apellidos=?, edad=?, iddepartamento=? WHERE dni=?'); 
                $uno=$empleado->getNombre();
                $dos=$empleado ->getApellidos();
                $tres=$empleado ->getEdad() ;
                $cuatro=$empleado ->getIddepartamento();
                $cinco=$empleado->getDni();
                $sql->bind_param('ssiis',$uno,$dos,$tres,$cuatro,$cinco);
                if ($sql->execute() === TRUE) 
                    {
                        echo "Record updated successfully";
                        $rdo=true;
                    }
                else  echo 'Ha surgido un error';
            }      
            else    echo 'El Empleado no ha podido ser encontrado';           
            return $rdo; 
	}
    /**
     * Este método permite
     *
     * @param [type] $dni
     * @return void
     */
    public function borrar($dni){
        $rdo=false;
        $empleadoresul=$this->buscarPorDni($dni);
          if ($empleadoresul) 
          {
              $conexion = new Conexionmysqli();
              $sql = $conexion->prepare('DELETE FROM Empleado WHERE dni= ?'); 
              $sql->bind_param('s', $dni);   
                    if ($sql->execute() === TRUE) {
                        echo "Record borrado successfully";   
                        $rdo=true;
                    }
                    else   echo 'Ha surgido un error.';
            }  
          else   {
		echo 'El Empleado no ha podido ser encontrado';
	  }	
          return $rdo;      
  }
  /**
   * Este método permite leer los registros de la tabla Empleado
   *
   * @return devuelve un array donde estan almacenados todos los registros
   */
  public function leerTodos() 
    {
        $conexion = new Conexionmysqli();
        $sql = $conexion->prepare('SELECT Empleado.*,Departamento.nombre as nombredepartamento FROM Empleado inner join Departamento on Empleado.iddepartamento=Departamento.id');
        $sql->execute();
        $result = $sql->get_result();
        return $result;
     }
 
   /**
    * Este método permite
    *
    * @param [type] $id
    * @return void
    */
  public function leerTodosConFiltroDpto($iddepartamento) 
    {
        $conexion = new Conexionmysqli();
        $sql = $conexion->prepare('SELECT * FROM Empleado WHERE iddepartamento =? ORDER BY dni ');
        $sql->bind_param('i', $iddepartamento); 
        $sql->execute();
        $registros = $sql->get_result();
        return $registros;
     }
    
 }
 ?>
 
