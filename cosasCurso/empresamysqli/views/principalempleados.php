 <?php
        include_once '../dao/DepartamentoDAO.php';
        include_once '../dao/EmpleadoDAO.php';
        $empDAO=new EmpleadoDAO();
        $result = $empDAO->leerTodos();
?>  
<html>
    <head>
        <link href="../css/tabla.css"       rel="stylesheet">
        <link href="../css/botonenlace.css" rel="stylesheet">
    </head>
    <body>
        <header>
            <p>MANTENIMIENTO DE EMPLEADOS</p>
        </header>
        <table class="table">
            <thead>
                <tr>
                    <th>DNI</th>
                    <th>Nombre</th>
                    <th>Apellidos</th>
                    <th>Edad</th>
                    <th>Departamento</th>
                    <th>Acciones</th>
                    
                </tr>
            </thead>        
             <tbody>
                   <?php foreach($result as $item): ?>
                     <tr>
                        <td><?php echo $item['dni'] ?></td>
                        <td><?php echo $item['nombre'] ?></td>       
                        <td><?php echo $item['apellidos'] ?></td>
                        <td><?php echo $item['edad'] ?></td>
                        <td><?php echo $item['nombredepartamento'] ?></td>
                        <td>
                            <a href="modificarempleado.php?dni=<?php echo $item['dni'] ?>" class="button">Modificar</a>
                            <a href="eliminarempleado.php?dni=<?php echo $item['dni'] ?>" class="button">Eliminar</a>
                        </td>
                   </tr> 
                 <?php endforeach; ?> 
            </tbody>    
    </table>
        <br>
		<a href="altaempleado.php"  class="button">Alta</a>
        <br>
		<a href="../index.php"  class="button">Volver</a>
  </body>
</html>