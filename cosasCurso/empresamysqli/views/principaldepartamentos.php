<?php
    include_once '../dao/DepartamentoDAO.php';
    $dpoDAO=new DepartamentoDAO();
    $result = $dpoDAO->leerTodos();
?>   
<html>
    <head>
        <link href="../css/tabla.css"       rel="stylesheet">
        <link href="../css/botonenlace.css" rel="stylesheet">
    </head>
    <body>
        <header>
            <p>MANTENIMIENTO DE DEPARTAMENTOS</p>
        </header>
        <table class="table">
            <thead>
                <tr>
                    <th>Identicador</th>
                    <th>Nombre</th>
                    <th>Acciones</th>
                </tr>
            </thead>
             
            <tbody>
                  <?php foreach($result as $item): ?>
                    <tr>
                        <td><?php echo $item['id'] ?></td>
                        <td><?php echo $item['nombre'] ?></td>           
                        <td>
                          <a href="modificardepartamento.php?id=<?php echo $item['id'] ?>"  class="button">Modificar</a>
                          <a href="eliminardepartamento.php?id=<?php echo $item['id'] ?>" class="button">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?> 
            </tbody>    
    </table>
        <br>
		<a href="altadepartamento.php"  class="button">Alta</a>
        <br>
		<a href="../index.php"  class="button">Volver</a>
  </body>
</html>