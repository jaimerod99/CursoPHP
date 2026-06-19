<!DOCTYPE html>
		<html>
			<head>
				<title>ALTA DEPARTAMENTO</title>
				<link href="../css/formulario.css" rel="stylesheet">
			</head>
			<body>
			<div class="testbox">
				<h3>Alta de Departamento</h3>
				<form action="altadepartamentoresul.php" method="POST">
					<br>
				    <label for="id">Id:</label>
					<br>
						<input type="text" name="id" placeholder="Escriba su id" required>
					<br>
					<label for="nombre">Nombre:</label>
					<br>
						<input type="text" name="nombre" placeholder="Escriba el nombre del departamento" required>
					<br>
					<input type="submit" value="Crear">
					<br>
					<br>
					<a href="principaldepartamentos.php"  class="button">Volver</a>
				</form>
			</div>	
			</body>
			</html>
	
