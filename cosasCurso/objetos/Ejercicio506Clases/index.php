<?php
include_once './Model/Producto.php';
session_start();

// INICIALIZAR VARIABLES DESDE SESIÓN SI EXISTEN
$nombre = $descripcion = $precio = $cat = $fecha = $email = '';
$id_editar = '';

if(isset($_SESSION['editar_producto'])) {
    $nombre = $_SESSION['editar_producto']['nombre'] ?? '';
    $descripcion = $_SESSION['editar_producto']['descripcion'] ?? '';
    $precio = $_SESSION['editar_producto']['precio'] ?? '';
    $cat = $_SESSION['editar_producto']['categoria'] ?? '';
    $fecha = $_SESSION['editar_producto']['fecha'] ?? '';
    $id_editar = $_SESSION['editar_producto']['id'] ?? '';
}

if($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST)){
    $accion = $_POST['accion'];
    $id = $_POST['id'];
    
    if($accion == 'Borrar'){ 
        // Buscar el índice del producto por ID
        foreach($_SESSION['productos'] as $key => $producto) {
            if($producto->getId() == $id) {
                unset($_SESSION['productos'][$key]);
                $_SESSION['productos'] = array_values($_SESSION['productos']);
                break;
            }
        }
        
    } else if($accion == 'Editar'){
        //busco por id en el array
        foreach($_SESSION['productos'] as $producto) {
            if($producto->getId() == $id) {
                // Guardar en sesión
                $_SESSION['editar_producto'] = [
                    'id' => $producto->getId(),
                    'nombre' => $producto->getNombre(),
                    'descripcion' => $producto->getDescripcion(),
                    'precio' => $producto->getPrecio(),
                    'categoria' => $producto->getCategoria(),
                    'fecha' => $producto->getFecha()
                ];
                break;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="./css/estilos.css">
</head>
<body>
<form action="ProcesarProducto.php" method="POST">
    <p><label for="nombre">Nombre 
        <input type="text" name="nombre" id="nombre" value="<?php echo !empty($nombre) ? htmlspecialchars($nombre) : ''; ?>">
    </label></p>
    
    <p><label for="descripcion">Descripcion 
        <textarea name="descripcion" id="descripcion" rows="3" cols="30"><?php echo !empty($descripcion) ? htmlspecialchars($descripcion) : ''; ?></textarea>
    </label></p>
    
    <p><label for="precio">Precio 
        <input type="number" name="precio" id="precio" value="<?php echo !empty($precio) ? htmlspecialchars($precio) : ''; ?>">
    </label></p>
    
    <p><label for="email">Email
        <input type="email" name="email" id="email" value="<?php echo !empty($email) ? htmlspecialchars($email) : ''; ?>">
    </label></p>
    
    <p><label for="fecha">Fecha
        <input type="date" name="fecha" id="fecha" value="<?php echo !empty($fecha) ? htmlspecialchars($fecha) : ''; ?>">
    </label></p>
    
    <?php
    if(empty($id_editar)) {
        echo '<input type="hidden" name="accion" value="Alta">';
    } else {
        echo '<input type="hidden" name="accion" value="Modificar">';
        echo '<input type="hidden" name="id" value="' . htmlspecialchars($id_editar) . '">';
    }
    ?>
    
    <p><label for="categoria">Categoria</label>
        <select name="categoria">
            <?php 
            $categorias = ["comida", "bebida", "ropa"];
            foreach($categorias as $categoria) {
                $selected = ($categoria == $cat) ? 'selected' : '';
                echo "<option value='$categoria' $selected>$categoria</option>";
            }
            ?>
        </select>
    </p>
    
    <button type="submit">Enviar</button>
    <a href="Reiniciar.php">Reiniciar</a>
</form>

    <table>
        <thead>
        <th>Id</th>
        <th>Nombre</th>
        <th>descripcion</th>
        <th>precio</th>
        <th>categoria</th>
        <th>fecha</th>
        <th>Acciones</th>
        <th></th>
        </thead>
        
        <tbody>
    <?php 
    if(isset($_SESSION['productos'])){
        foreach($_SESSION['productos'] as $producto){
            echo "<tr>";
            echo "<td>".$producto->getId()."</td>";
            echo "<td>".$producto->getNombre()."</td>";
            echo "<td>".$producto->getDescripcion()."</td>";
            echo "<td>".$producto->getPrecio()."</td>";
            echo "<td>".$producto->getCategoria()."</td>";
            echo "<td>".$producto->getFecha()."</td>";
            echo "<form method='POST' action=''>";
            echo "<input type='hidden' name='id' value='".$producto->getId()."'>";
            echo "<td><button type='submit' name='accion' value='Borrar' onclick=\"return confirm('¿Está seguro de eliminar el producto?')\">Borrar</button></td>";
            echo "<td><button type='submit' name='accion' value='Editar'>Editar</button></td>";
            echo "</form>";       
            echo "</tr>";
        }
    }
    ?>
        </tbody>
    </table>
</body>
</html>