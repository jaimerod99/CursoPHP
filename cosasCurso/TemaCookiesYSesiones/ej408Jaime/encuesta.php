<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Encuesta de satisfacción</title>
</head>
<body>
  <h2>🧠 Encuesta de satisfacción del usuario</h2>

  <form action="resultado.php" method="POST">
    <label>Nombre:</label><br>
    <input type="text" name="nombre" required><br><br>

    <label>Nivel de satisfacción:</label><br>
    <input type="radio" name="satisfaccion" value="Muy satisfecho" required> Muy satisfecho<br>
    <input type="radio" name="satisfaccion" value="Satisfecho"> Satisfecho<br>
    <input type="radio" name="satisfaccion" value="Neutral"> Neutral<br>
    <input type="radio" name="satisfaccion" value="Insatisfecho"> Insatisfecho<br><br>
    <label>Comentarios:</label><br>
    <textarea name="comentarios" rows="4" cols="40" placeholder="Tu opinión..."></textarea><br><br>

    <input type="submit" value="Enviar encuesta">
  </form>
</body>
</html>  
