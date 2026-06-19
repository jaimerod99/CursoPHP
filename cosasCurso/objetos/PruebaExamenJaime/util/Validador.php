 <?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of Validador
 *
 * @author jaime.rodcas.3
 */
class Validador {
    //put your code here
    public static function  numValidador($num){
        $resultado=true;
        if($num<0 || $num>120){
            $resultado=false;
        }
        return $resultado;
        
    }
}
