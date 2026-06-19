<?php
 include_once '../config/Conexionmysqli.php';
 include_once '../models/Departamento.php';
 /**
 * En esta clase se gestionan todas las operaciones de insercion, borrado, 
 * eliminacion, leer un registro y leer todos los registros de la tabla
 * departamento de la BBDD
 * @author Nombre
 * @version 1.0
 * @since 08/02/2024
 */
 class DepartamentoDAO {
	/**
     * Este metodo permite insertar un registro en la tabla departamento
     *
     * @param recibe 
     * @return devuelve
     */
    public function insertar($dpo){
        $rdo=false; 
		$conexion = new Conexionmysqli();
        //ALTA EN LA BASE DE DATOS
		$sql = $conexion->prepare("INSERT INTO departamento (id, nombre) VALUES (?,?)");
        $id=$dpo->getId();
        $nombre=$dpo->getNombre();
        $sql->bind_param('is',$id ,$nombre);
        
            if ($sql->execute() === TRUE) {
                echo "Nuevo Registro creado con éxito";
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
     * Undocumented function
     *
     * @param [type] $id
     * @return void
     */
    public function buscarPorId($id){
            $conexion = new Conexionmysqli();
            $sql = $conexion->prepare('SELECT * FROM departamento WHERE id = ?');
            $sql->bind_param('i', $id);
            $sql->execute();
            $result =   $sql->get_result();
            $row =      $result->fetch_assoc();

            if($row)  return new Departamento($row['id'], $row['nombre']);
            else       return false;
     }
     /**
      * Undocumented function
      *
      * @param [type] $id
      * @return void
      */
     public function NombreDeId($id){
            $conexion = new Conexionmysqli();
            $sql = $conexion->prepare('SELECT nombre FROM departamento WHERE id = ?');
            //$identificador=$id;
            $sql->bind_param('i', $id);
            $sql->execute();
            $resul = $sql->fetch();
            if($resul)  {   $nombre=$resul['nombre'];
                            return $nombre;}
            else        return false;
    }
    /**
     * Este metodo permite modificar
     *
     * @param [type] recibe
     * @return devuelve
     */
    public function modificar($dpo){
          $rdo=false;
          $departamentoresul=$this->buscarPorId($dpo->getId());
            if ($departamentoresul) 
            {  
                $conexion = new Conexionmysqli();
                $sql = $conexion->prepare('UPDATE departamento SET nombre=? WHERE id=?'); 
                $id=$dpo->getId();
                $nombre=$dpo->getNombre();
                $sql->bind_param('si', $nombre , $id);
                    if ($sql->execute() === TRUE) 
                    {
                        echo "Record updated successfully";
                        $rdo=true;
                    }
                    else echo 'Ha surgido un error';
            }      
            else    echo 'El departamento no ha podido ser encontrado';           
            return $rdo; 
	}
    /**
     * Este metodo
     *
     * @param [type] recibe
     * @return devuelve
     */
    public function borrar($id){
        $rdo=false;
        $dporesul=$this->buscarPorId($id);
          if ($dporesul) 
          {
              $conexion = new Conexionmysqli();
              //Comprobar si el departamento tiene empleados, si tiene empleados no se puede borrar
              //Integridad referencial
              $sql = $conexion->prepare('DELETE FROM departamento WHERE id=?'); 
              $sql->bind_param('i', $id);   
              if ($sql->execute() === TRUE) {
                        echo "Registro borrado successfully";   
                        $rdo=true;
                    }
              else  echo 'Ha surgido un error';
          }
          else   echo 'El departamento no ha podido ser encontrado';
          return $rdo;      
  }
  /**
   * Este metodo permite leer los registros de la tabla departamento
   *
   * @return devuelve un array donde estan almacenados todos los registros
   */
  public function leerTodos() 
    {
        $conexion = new Conexionmysqli();
        $sql = $conexion->prepare('SELECT * FROM departamento ORDER BY nombre');
        $sql->execute();
        $registros = $sql->get_result();
        $sql->close();
        $conexion->close();  
        return $registros;
     }
 }
 ?>
 
