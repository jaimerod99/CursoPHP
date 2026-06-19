<?php

//require_once '../config/conexion.php';
require_once __DIR__ . '/../config/conexion.php';
//require_once '../models/Producto.php';
require_once __DIR__ . '/../models/Producto.php';

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of ProductoDAO
 *
 * @author jaime.rodcas.3
 */
class ProductoDAO {
    //put your code here
    public  function leerTodos(){
        $conexion=new conexion();
        $sql=$conexion->prepare('SELECT * from productos;');
        $sql->execute();
        $result=$sql->get_result();
        return $result; 
    }
    public function insertar($producto){
        $rdo=false;
        $conexion=new conexion();
        $sql=$conexion->prepare("INSERT INTO productos(nombreProducto,precio,fecha_caducidad,stock)VALUES(?,?,?,?)");
        $nombreProducto=$producto->getNombreProducto();
        $precioProducto=$producto->getPrecio();
          // **IMPORTANTE: Convertir DateTime a string**
        $fechaObj = $producto->getFecha_caducidad(); // Esto es un objeto DateTime
        $fechaProducto = $fechaObj->format('Y-m-d'); // Convertir a string
        
        $stockProducto = $producto->getStock();
      
        $stockProducto=$producto->getStock();
        $sql->bind_param('sisi',$nombreProducto,$precioProducto,$fechaProducto,$stockProducto);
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
}
