<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
require_once './Models/Producto.php';
session_start();
if(!empty($_GET)){
    $idEl=$_GET['id'];
    foreach($_SESSION['arrayProductos'] as $key=>$producto){
        if($producto->getId()==$idEl){
            unset($_SESSION['arrayProductos'][$key]);
            break;
        }
    }
    $_SESSION['arrayProductos']=array_values($_SESSION['arrayProductos']);
    header('Location:index.php');
    exit();
    
}
echo "<a href='index.php'>Volver</a>"
?>