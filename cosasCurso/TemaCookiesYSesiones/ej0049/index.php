<!-- EJERCICIO PRACTICA SESIONES -->
<html>
    <body>
        <?php
            // Comprobamos que nos llega los datos del formulario
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                // 1-Variables que se recuperan de la BBDD
                $usuarioOK = 'amelia';
                $contrasenyaOK = '123';
                // 2-Variables del formulario
                $usuario = isset($_POST['usuario']) ? $_POST['usuario'] : null;
                $contrasenya = isset($_POST['contrasenya']) ? $_POST['contrasenya'] : null;
                // 3-Comprobamos si los datos son correctos
                if ($usuarioOK == $usuario && $contrasenyaOK == $contrasenya) {
                    // Si son correctos, creamos la sesión
                    session_start();
                    $_SESSION['usuario'] = $usuario;
                    // Redireccionamos a la página segura
                    header('Location: loginok.php');
                    die();
                } else {
                    // Si no son correctos, informamos al usuario
                    echo '<p style="color: red">El usuario o la contraseña es incorrecta.</p>';
                }
            }
        ?>
        <form method="POST">
        <h1>Identificate con usuario y contraseña</h1>	
            <p>Introduce el usuario:<input type="text" name="usuario" placebolder="usuario"></p>
            <p>Introduce la contraseña:<input type="password" name="contrasenya" placebolder="contraseña"></p>
            <p><input type="submit" value="Entrar"></p>
        </form>
    </body>
</html>

