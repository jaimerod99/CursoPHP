<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla</title>
</head>
<body>
<?php
for($j=0; $j<=10; $j++){
    echo "<h3>Tabla del número $j</h3>"; 
    echo "<table border='1' style='border-collapse: collapse; margin-bottom: 20px;'>"; // Inicio de la tabla
    for($i=0; $i<=10; $i++){
        $res = $j * $i;
        echo "<tr>";
        echo "<td>$j x $i = $res</td>";
        echo "</tr>";
    }
    echo "</table>"; 
}
?>

</body>
</html>