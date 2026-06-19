<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lanzamiento Moneda</title>
    <style>
        body,h4{
            margin-top:20px;
            margin:0;
            padding:0;
            font-family:sans-serif;
            font-size:40px;
            text-align:center;
        }
        img{
            width:fit-content;
            filter: drop-shadow(30px 10px 4px #4444dd);
            min-width:100%;
            height:80vh;
            opacity: 0.7;
        }
        .fondo{
            background-color:#48e;
        }
    </style>
</head>
<body>
    <div class="fondo">
    <?php
    $num=rand(1,50);
    echo ($num >= 25) ? "<h4>Salió cara</h4><img alt='cara' src='./img/pruebacaragimp.png'/>" : 
    "<h4>Salió cruz</h4><img src='./img/pruebacruzgimp.jpg' alt='cruz'/>"

    ?>
    </div>
    <!-- sobre editar imagen en gimp -->
    <!-- Aquí tienes una guía paso a paso para quitar el fondo de una imagen en GIMP y recortarla al contenido (con fondo transparente).

1) Abre la imagen
- Archivo > Abrir y selecciona la imagen.

2) Asegura que la capa tenga canal alfa (transparencia)
- Capa > Transparencia > Añadir canal alfa
- Si ves el canal alfa ya añadido, continúa.

3) Elige una técnica de selección para el objeto
Puedes usar cualquiera de estas opciones según la imagen:
- Varita mágica (Herramienta Selección por Color): pulsa Q o selecciona la varita en la caja de herramientas. Haz clic en el fondo para seleccionarlo. Ajusta Umbral en la parte superior para incluir menos o más colores.
- Selección por color: útil si el fondo es de un solo color.
- Lazo o ruta (Herramienta de Ruta / Paths): para recortes precisos alrededor del objeto. Dibujas un contorno con Bezier y luego conviertes a selección (Seleccionar desde la ruta).
- Lazo libre (Herramienta de selección libre) para borrar áreas que la herramienta anterior no cubra.

4) Selecciona el fondo (o el objeto)
- Si hiciste una selección del fondo, invierte la selección para quedarse con el objeto:
  Selección > Invertir
- Si haz seleccionado el objeto directamente, continúa.

5) Elimina el fondo (transparencia)
- Tecla Supr/Delete para eliminar el fondo (dejará transparentes las áreas seleccionadas).
- Si ves un borde con halos, usa:
  Selección > Desvanecer (Feather) para suavizar el borde antes de eliminar.
  O aplica una máscara: Capa > Máscara > Mostrar selección, luego pinta en negro/blanco para ocultar o revelar con la brocha.

6) Limpia bordes
- Desactiva la selección: Selección > Ninguna.
- Puedes refinar bordes con:
  - Selección > Difuminar para suavizar.
  - Máscara rápida o pinceles en la máscara para corregir píxeles no deseados.

7) Recorta el lienzo al contenido (opcional, para quitar bordes transparentes)
- Imagen > Recortar al contenido (Image > Crop to Content)
- Esto elimina el espacio transparente sobrante alrededor del objeto.

8) Guarda o exporta
- Archivo > Exportar como (o Guardar como) y elige PNG para conservar la transparencia.
- Si planeas seguir editando en GIMP, guarda como .xcf para conservar capas.

Consejos rápidos
- Para objetos con bordes complicados, usar la Ruta (Paths) y convertir a selección suele dar mejores resultados.
- Si el fondo es blanco uniforme, la Selección por Color con Umbral bajo suele funcionar bien.
- Después de eliminar el fondo, si quieres mantener solo el objeto sin recortar aún, usa Imagen > Recortar al contenido para quitar el espacio vacío.

¿Quieres que adapte las instrucciones a una imagen específica (tipo de fondo y objeto) o te guíe con capturas de pantalla? -->
</body>
</html>