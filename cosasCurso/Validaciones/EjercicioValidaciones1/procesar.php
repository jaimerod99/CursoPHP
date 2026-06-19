<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

require_once './util/Validacion.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST)) {
    $email = htmlspecialchars($_POST['email']);
    $ip = htmlspecialchars($_POST['ip']);
    $numeroRango = htmlspecialchars($_POST['numero']);
    $numFloat = htmlspecialchars($_POST['precio']);
    $dni = htmlspecialchars($_POST['dni']);
    $cPostal = htmlspecialchars($_POST['codigoPostal']);
    $telefono = htmlspecialchars($_POST['telefono']);
    $fecha = htmlspecialchars($_POST['fecha']);
    $nombre = htmlspecialchars($_POST['nombre']);
    $telefonoFijo=htmlspecialchars($_POST['telefonoFijo']);
    //valido email
    if (!Validacion::validarEmail($email)) {
        //esta mal
        echo "<script>alert('Error email');window.location.href='index.php';</script>";
        //valido ip
    } else if (!Validacion::validarIp($ip)) {
        echo "<script>alert('Error ip');window.location.href='index.php';</script>";
        //validar número
    } else if (!Validacion::numeroEnRango($numeroRango, 0, 120)) {
        echo "<script>alert('Error número');window.location.href='index.php';</script>";
    } else if (!Validacion::validarFloat($numFloat)) {
        echo "<script>alert('Error número tiene que tener 2 decimales');window.location.href='index.php';</script>";
    } else if (!Validacion::validarDniNie($dni)) {
        echo "<script>alert('Error validacion DNI incorrecto');window.location.href='index.php';</script>";
    } else if (!Validacion::validarCodigoPostal($cPostal)) {
        echo "<script>alert('Error codigo postal incorrecto');window.location.href='index.php';</script>";
    } else if (!Validacion::validarTelefono($telefono)) {
        echo "<script>alert('Error telefono');window.location.href='index.php';</script>";
    } else if (!Validacion::validarFecha($fecha)) {
        echo "<script>alert('Error fecha');window.location.href='index.php';</script>";
    } else if (!Validacion::validarNombre($nombre)) {
        echo "<script>alert('Error nombre');window.location.href='index.php';</script>";
    } else if (!Validacion::validarTelefonoFijo($telefonoFijo)) {
        echo "<script>alert('Error telefono fijo');window.location.href='index.php';</script>";
    } else {
        //el email es correcto
        echo "bien";
        echo "<a href='index.php'>Volver</a>";
    }
    //header('Location:index.php');
} else {
    header('Location:index.php');
}
?>