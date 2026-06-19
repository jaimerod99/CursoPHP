<?php
include './Model/Producto.php';
include './Util/Validacion.php';

if($_SERVER["REQUEST_METHOD"]==="POST"){
    session_start();
    $accion = $_POST['accion'] ?? 'Alta';
    
    if(!isset($_SESSION['productos'])){
        $_SESSION['productos'] = [];
    }
    
    $nombrePro = $_POST['nombre'] ?? '';
    $descripcionPro = $_POST['descripcion'] ?? '';
    $precioPro = $_POST['precio'] ?? '';
    $emailPro = $_POST['email'] ?? '';
    $catPro = $_POST['categoria'] ?? '';
    $fechaPro = $_POST['fecha'] ?? '';
    $id = $_POST['id'] ?? '';
    
    if(!Validacion::validarNombre($nombrePro)){
        echo "<script> alert('Nombre Erróneo');"
        . " window.location.href='index.php';</script>";
        exit();
    } else if(!Validacion::validarNumero($precioPro)){
         echo "<script> alert('Número Erróneo');"
        . " window.location.href='index.php';</script>";
        exit();
    } else if(!Validacion::validarEmail($emailPro)){
         echo "<script> alert('Email erróneo');"
        . " window.location.href='index.php';</script>";
        exit();
    } else if(!Validacion::validarFecha($fechaPro)){
        echo "<script> alert('Fecha erróneo');"
        . " window.location.href='index.php';</script>";
        exit();
    } else {
        if($accion === "Alta"){
            $nuevoProd = new Producto($nombrePro, $descripcionPro, $precioPro, $catPro, $fechaPro);
            echo $nuevoProd->mostrarProducto();
            array_push($_SESSION['productos'], $nuevoProd);
            
        } else if($accion === "Modificar"){
            // Buscar y modificar el producto
            foreach($_SESSION['productos'] as $key => $producto) {
                if($producto->getId() == $id) {
                    // Modificar los valores del producto encontrado
                    $_SESSION['productos'][$key]->setNombre($nombrePro);
                    $_SESSION['productos'][$key]->setDescripcion($descripcionPro);
                    $_SESSION['productos'][$key]->setPrecio($precioPro);
                    $_SESSION['productos'][$key]->setCategoria($catPro);
                    $_SESSION['productos'][$key]->setFecha($fechaPro);
                    
                    // Limpiar la sesión de edición
                    if(isset($_SESSION['editar_producto'])) {
                        unset($_SESSION['editar_producto']);
                    }
                    break;
                }
            }
        }
    }
    
    echo "<a href='index.php'>Volver</a>";
    
} else {
    header('Location: index.php');
    exit();
}
?>