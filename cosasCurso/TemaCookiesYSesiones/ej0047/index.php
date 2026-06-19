<?php
$mensaje="";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
      $tiempo = time() + 60 * 60 * 24 * 30; // 30 días

      if (isset($_COOKIE['visitas'])) 
      {
        //una visita mas
        $visitas=$_COOKIE[ 'visitas' ] + 1;
        setcookie( 'visitas',$visitas, $tiempo);
        $mensaje = 'Numero de visitas: '.$visitas;     
      }     
      else 
      {
          $visitas = 1;
          //Si no existe la creo con el 1       
          setcookie('visitas', $visitas, $tiempo);
          $mensaje = 'Numero de visitas: '.$visitas; 
      }
}
else {
      $visitas = 0;
      $mensaje = 'Numero de visitas: '.$visitas; 
    // Boton reset
    if (isset($_GET['reset']) && $_GET['reset'] == '1') {
        // Borrar cookie (poner fecha pasada)
        setcookie('visitas', '0', time() - 3600);
        // Redirigir para evitar que el ?reset=1 permanezca en la URL
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
 }
}

?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>303 Contador de visitas (cookie)</title>
    <style>
        body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial; padding: 2rem; max-width: 640px; margin: auto; }
        .card { border: 1px solid #ddd; border-radius: 8px; padding: 1.5rem; box-shadow: 0 2px 6px rgba(0,0,0,0.03); }
        .button { display:inline-block; margin-top: 1rem; padding: .5rem .9rem; border-radius:6px; background:#eee; text-decoration:none; color:#111; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Visitas al sitio</h1>
        <p>Has visitado esta página <strong><?php print htmlspecialchars($visitas, ENT_QUOTES, 'UTF-8'); ?></strong> vez<?php echo ($visitas !== 1) ? 'es' : ''; ?> desde que se creó la cookie.</p>
        <form action="" method="POST">
          <label id="numero">Visitas:<?php print htmlspecialchars($visitas); ?></label>
          <label>Mensaje:<?php print htmlspecialchars($mensaje); ?></label>
          <button type="submit">Visitar</button>
        </form>
        <p>
            <a class="button" href="?reset=1" onclick="return confirm('¿Deseas reiniciar el contador de visitas?')">Reiniciar contador</a>
        </p>
        <hr>
        <small>Cookie: <code><?php print htmlspecialchars($visitas); ?></code> — expira en 30 días (si el navegador la conserva).</small>
    </div>
</body>
</html>