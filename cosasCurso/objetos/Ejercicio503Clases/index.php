<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
include 'Empleado.php';
$empleado1=new Empleado(23456345,"Carlos","Gutiérrez",25000);
$empleado2=new Empleado(34234123,"Ana","Sánchez",27500);
echo $empleado1->imprimirPersona();
echo $empleado2->imprimirPersona();


