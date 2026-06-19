<?php 
include ("conexion.php");
$accion=$_POST['accion'];
if($accion=='crear' || $accion=='actualizar'){
    $id=$_POST['nombre'];
    $correo=$_POST['correo'];
    $nombre=$_POST['nombre'];
    if($accion=="crear"){
        $stmt=$conexion->prepare("INSERT INTO USERS(nombre,correo) values (?,?)");
        $stmt->bind_param("ss",$correo,$nombre);
    }else{
        $stmt=$conexion->prepare("UPDATE users set nombre=?,correo=?  WHERE id=?");
        $stmt->bind_param("ss",$correo,$nombre);
    }
    $stmt->execute();
    echo "Operacion exitosa";


}elseif($accion=='leer'){
    $result=$conexion->query('SELECT * FROM users');
    $users=[];
    while($row=$result->fetch_assoc()){
        $users[]=$row;
    }
    echo json_encode($users);

}elseif($accion=='eliminar'){
    $id=$_POST['id'];
    $result=$conexion->prepare("delete * from users where id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    echo "Usuario eliminado";
}
?>