<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of Validacion
 *
 * @author jaime.rodcas.3
 */
ini_set('display_errors',1);
error_reporting(E_ALL);
class Validacion {
    //put your code here
    //validar email
    public static function validarEmail($emailVal){
        return(filter_var($emailVal,FILTER_VALIDATE_EMAIL));
    }
   // validar ip
    public static function validarIp($ipVal){
        return(filter_var($ipVal,FILTER_VALIDATE_IP));
    }
    //validar entero entre minimo y maximo
    public static function numeroEnRango($num,$min,$max){
        
        return filter_var($num,FILTER_VALIDATE_INT) && ($num>=$min) && ($num<=$max);
    }
    //validar float 2 decimales
    public static function validarFloat($num){
        $expReg='/^\d{1,}\.\d{2}$/';
        return filter_var($num,FILTER_VALIDATE_FLOAT) && (preg_match($expReg,$num)==1);
    }
    //Validar dni
      public static function validarDniNie($texto): bool {
        if (!is_string($texto)) {
            return false;
        }
        
        $texto = strtoupper(trim($texto));
        
        // Patrón para DNI (8 números + letra) o NIE (X/Y/Z + 7 números + letra)
        $patron = '/^(\d{8}|[XYZ]\d{7})[A-Z]$/';
        
        if (preg_match($patron, $texto) !== 1) {
            return false;
        }
        
        return self::validarLetraDni($texto);
    }
    //Validar letra
        
    private static function validarLetraDni($dni): bool {
        $letras = 'TRWAGMYFPDXBNJZSQVHLCKE';
        $numero = substr($dni, 0, -1);
        
        // Si es NIE, convertir letra inicial a número
        if (preg_match('/^[XYZ]/', $numero)) {
            $numero = str_replace(['X', 'Y', 'Z'], ['0', '1', '2'], $numero);
        }
        
        $letra_calculada = $letras[intval($numero) % 23];
        $letra_dni = substr($dni, -1);
        
        return $letra_calculada === $letra_dni;
    }
    //Validar codigo Postal
       public static function validarCodigoPostal($texto): bool {
        if (!is_string($texto)) {
            return false;
        }
        
        $texto = trim($texto);
        
        // Código postal español: 5 dígitos
        if (preg_match('/^\d{5}$/', $texto) !== 1) {
            return false;
        }
        
        $cp = intval($texto);
        
        // Rangos válidos en España
        return $cp >= 1000 && $cp <= 52999;
    }
    //Validar telefono movil
       public static function validarTelefono($texto): bool {
        if (!is_string($texto)) {
            return false;
        }
        
        $texto = preg_replace('/\s+/', '', $texto); // Eliminar espacios
        $texto = ltrim($texto, '+'); // Quitar + opcional
        
        // Móvil: 6XX XXX XXX o 7XX XXX XXX
        // Fijo: 8XX XXX XXX o 9XX XXX XXX
        // Prefijo internacional: 34
        $patron = '/^(34)?[67]\d{8}$/';
        
        return preg_match($patron, $texto) === 1;
    }
        public static function validarTelefonoFijo($texto): bool {
        if (!is_string($texto)) {
            return false;
        }
        
        $texto = preg_replace('/\s+/', '', $texto); // Eliminar espacios
        $texto = ltrim($texto, '+'); // Quitar + opcional
        
        // Móvil: 6XX XXX XXX o 7XX XXX XXX
        // Fijo: 8XX XXX XXX o 9XX XXX XXX
        // Prefijo internacional: 34
        $patron = '/^(34)?[89]\d{8}$/';
        
        return preg_match($patron, $texto) === 1;
    }
    //Validar fecha
     public static function validarFecha($texto): bool {
        if (!is_string($texto) || empty(trim($texto))) {
            return false;
        }
        
        $texto = trim($texto);
        
        // Intentar formato español DD/MM/YYYY
        if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $texto, $matches)) {
            $dia = intval($matches[1]);
            $mes = intval($matches[2]);
            $año = intval($matches[3]);
            
            // Verificar fecha válida
            if (checkdate($mes, $dia, $año)) {
                // Verificar rango razonable para España (ej: desde 1900)
                return $año >= 1900 && $año <= 2100;
            }
        }
        
        // Intentar formato internacional YYYY-MM-DD
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $texto, $matches)) {
            $año = intval($matches[1]);
            $mes = intval($matches[2]);
            $dia = intval($matches[3]);
            
            if (checkdate($mes, $dia, $año)) {
                return $año >= 1900 && $año <= 2100;
            }
        }
        
        return false;
    }
    //Validar nombre
       public static function validarNombre($texto): bool {
        if (!is_string($texto)) {
            return false;
        }
        
        $texto = trim($texto);
        
        if (empty($texto) || strlen($texto) < 2 || strlen($texto) > 100) {
            return false;
        }
        
        // Patrón para nombres españoles: letras, espacios, acentos, ñ, ç, guiones, apóstrofes
        // Incluye caracteres vascos (ü, ï) y catalanes (ç, l·l)
        $patron = '/^[a-zA-ZáéíóúÁÉÍÓÚàèìòùÀÈÌÒÙäëïöüÄËÏÖÜñÑçÇ\s\-\'·]+$/u';
        
        return preg_match($patron, $texto) === 1;
    }
    
 
}
