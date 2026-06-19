<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
require_once __DIR__ . '/../config/conexion.php';
//require_once '../models/Producto.php';
require_once __DIR__ . '/../models/Categorias.php';
class CategoriaDAO{
    public function leerTodos(){
       try{
            $miconex = new Conexion();
            $conexion = $miconex->conectar();
            //1-EJECUTO EL SQL
            $sql = "SELECT * FROM categorias ORDER BY nombreCategoria ASC";
           
            //$sql->execute();
            //2-RECOJO EL RESULTADO
            //$registros = $sql->get_result();
            //3-CIERRO CONSULTA
            //$sql->close();
            //4-CIERRO CONEXION
            $stmt = $conexion->prepare($sql);
            $stmt->execute();

            // Recoger el resultado
            $registros = $stmt->get_result();

            // Cerrar consulta y conexión
            $stmt->close();
            $miconex->desconectar();
            return $registros;
        } catch (Exception $e) {
            echo $e->getMessage();
        }
}
}

?>