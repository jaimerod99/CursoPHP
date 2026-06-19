<!DOCTYPE html>
<html>
<head>
    <title>Formulario con tipo fichero</title>
    <meta charset="UTF-8">
</head>
<body>
	<form action="procesar_formulario.php" method="post" enctype="multipart/form-data">
	<p>Fichero:
	<input type="file" name="fichero" />
	</br>
	<input type="submit" value="Enviar" />
	</p>
</form>
</body>
</html>
