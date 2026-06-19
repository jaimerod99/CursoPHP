<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
require_once __DIR__ . '/../config/conexion.php';
//require_once '../models/Producto.php';
require_once __DIR__ . '/../models/Producto.php';

class ProductoDAO {

    public function leerTodos($order = null) {
        try {
            $miconex = new Conexion();
            $conexion = $miconex->conectar();
            //1-EJECUTO EL SQL
            $sql = "SELECT * FROM productos p INNER JOIN categorias c on p.idCategoria=c.idCategoria ";
            if ($order === 'ASC') {
                $sql .= " ORDER BY nombreProducto ASC";
            } elseif ($order === 'DESC') {
                $sql .= " ORDER BY nombreProducto DESC";
            } else {
                $sql .= " ORDER BY idProducto ASC";
            }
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

    public function insertar($producto) {

        $rdo = false;
        try {
            $miconex = new Conexion();
            $conexion = $miconex->conectar();
            $sql = $conexion->prepare("INSERT INTO productos(nombreProducto,precio,fecha_caducidad,stock) VALUES(?,?,?,?)");
            $nombreP = $producto->getNombreProducto();
            $precioP = $producto->getPrecio();

            $stockP = $producto->getStock();
            $idCategoria=$producto->getIdCategoria();
            $fechaObj = $producto->getFecha_caducidad();
            $fechaProducto = $fechaObj->format('Y-m-d');

            $sql->bind_param('sdsdi', $nombreP, $precioP, $fechaProducto, $stockP,$idCategoria);
            if ($sql->execute() === TRUE) {
                echo "Nuevo registro, SUCCESS";
                $rdo = true;
            } else {
                echo 'Ha surgido un error';
            }
            $sql->close();
            $conexion->close();
        } catch (Exception $e) {
            echo $e->getMessage();
        }
        return $rdo;
    }

    public function buscarPorId($id) {
        $miconex = new Conexion();
        $conexion = $miconex->conectar();
        $sql = $conexion->prepare('SELECT * FROM productos where idProducto=?');
        $sql->bind_param('d', $id);
        $sql->execute();
        $result = $sql->get_result();
        $row = $result->fetch_assoc();
        if ($row) {
            return new Producto($row['nombreProducto'], $row['precio'], $row['fecha_caducidad'], $row['stock'], $row['idProducto']);
        } else {
            return false;
        }
    }

    public function actualizarProducto($producto) {
        $rdo = false;
        $ProductoResul = $this->buscarPorId($producto->getIdProducto());
        if ($ProductoResul) {
            $miconex = new Conexion();
            $conexion = $miconex->conectar();
            $sql = $conexion->prepare('UPDATE productos SET nombreProducto=?,precio=?,fecha_caducidad=?,stock=? where idProducto=?');
            $idProducto = $producto->getIdProducto();
            $nombre = $producto->getNombreProducto();
            $precio = $producto->getPrecio();
            //$fecha = $producto->getFecha_caducidad();
            $stock = $producto->getStock();
            $fechaObj = $producto->getFecha_caducidad();
            $fechaProducto = $fechaObj->format('Y-m-d');
            $sql->bind_param("sdsdi", $nombre, $precio, $fechaProducto, $stock, $idProducto);
            if ($sql->execute() === TRUE) {
                echo "Record updated successfully";
                $rdo = true;
            } else
                echo 'Ha surgido un error';
        } else
            echo 'El producto no ha podido ser encontrado';
        return $rdo;
    }

    public function borrar($id) {
        $rdo = false;
        $empleadoresul = $this->buscarPorId($id);
        if ($empleadoresul) {
            $miconex = new Conexion();
            $conexion = $miconex->conectar();
            $sql = $conexion->prepare('DELETE FROM productos WHERE idProducto= ?');
            $sql->bind_param('s', $id);
            if ($sql->execute() === TRUE) {
                echo "Registro borrado  ";
                $rdo = true;
            } else
                echo 'Ha surgido un error.';
        } else {
            echo 'El Empleado no ha podido ser encontrado';
        }
        return $rdo;
    }

    public function leerProductosFiltrado($nombreProducto) {
        try {
            $miconex = new Conexion();
            $conexion = $miconex->conectar();
            //1-EJECUTO EL SQL
            $sql = $conexion->prepare('SELECT * FROM productos  where nombreProducto like ? ORDER BY idProducto');
            $busqueda = "%" . $nombreProducto . "%";

            // 3. BINDEAR EL PARÁMETRO
            $sql->bind_param("s", $busqueda);

            // 4. EJECUTAR
            $sql->execute();

            // 5. RECOGER EL RESULTADO
            $registros = $sql->get_result();

            // 6. CERRAR CONSULTA Y CONEXIÓN
            $sql->close();
            $miconex->desconectar();

            return $registros;
        } catch (Exception $e) {
            echo $e->getMessage();
        }
    }

    public function ordenarProductosFecha() {
        try {
            $miconex = new Conexion();
            $conexion = $miconex->conectar();
            //1-EJECUTO EL SQL
            $sql = $conexion->prepare('SELECT * FROM productos  ORDER BY fecha_caducidad asc');

            $sql->execute();
            //2-RECOJO EL RESULTADO
            $registros = $sql->get_result();
            //3-CIERRO CONSULTA
            $sql->close();
            //4-CIERRO CONEXION
            $miconex->desconectar();
            return $registros;
        } catch (Exception $e) {
            echo $e->getMessage();
        }
    }
}
