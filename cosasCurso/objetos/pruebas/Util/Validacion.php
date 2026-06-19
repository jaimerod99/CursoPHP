<?php

class Validacion {
    
    /**
     * Valida números españoles (permite coma decimal y opcionalmente puntos de millares)
     */
 
    public static function validarNum($num){
        $resultado=true;
        if($num<0 || $num>120){
            $resultado=false;
        }
        return $resultado;
    }
    public static function validarNumero($texto): bool {
        if (!is_string($texto) && !is_numeric($texto)) {
            return false;
        }
        
        $texto = (string)$texto;
        $texto = trim($texto);
        
        if ($texto === '') {
            return false;
        }
        
        // Patrón para números españoles: 1.234,56 o 1234,56 o 1234
        $patron_espanol = '/^-?\d{1,3}(?:\.\d{3})*(?:,\d+)?$/';
        
        // También aceptar formato internacional: 1234.56
        $patron_internacional = '/^-?\d+(?:\.\d+)?$/';
        
        $es_valido = preg_match($patron_espanol, $texto) === 1 || 
                    preg_match($patron_internacional, $texto) === 1;
        
        if (!$es_valido) {
            return false;
        }
        
        // Convertir a float para verificar que es un número finito
        $numero = self::convertirNumeroEspanol($texto);
        
        return is_finite($numero);
    }
    
    /**
     * Valida nombres españoles (incluye apellidos compuestos, ñ, ç, acentos)
     */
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
    
    /**
     * Valida fecha en formato español (DD/MM/YYYY) o internacional (YYYY-MM-DD)
     */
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
    
    /**
     * Valida email con dominios españoles comunes
     */
    public static function validarEmail($texto): bool {
        if (!is_string($texto)) {
            return false;
        }
        
        $email = trim($texto);
        
        if (empty($email) || strlen($email) > 254) {
            return false;
        }
        
        // Validación básica con filter_var
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        
        // Verificar caracteres peligrosos
        if (preg_match('/[\r\n<>]/', $email)) {
            return false;
        }
        
        return true;
    }
    
    /**
     * CONVERSIÓN DE NÚMEROS ESPAÑOLES
     */
    private static function convertirNumeroEspanol($numero): float {
        // Reemplazar coma decimal por punto y eliminar puntos de millares
        $numero = str_replace('.', '', $numero); // Eliminar puntos de millares
        $numero = str_replace(',', '.', $numero); // Convertir coma decimal a punto
        
        return floatval($numero);
    }
    
    /**
     * MÉTODOS ADICIONALES ESPECÍFICOS PARA ESPAÑA
     */
    
    /**
     * Valida DNI/NIE español
     */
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
    
    /**
     * Valida teléfono español (móvil o fijo)
     */
    public static function validarTelefono($texto): bool {
        if (!is_string($texto)) {
            return false;
        }
        
        $texto = preg_replace('/\s+/', '', $texto); // Eliminar espacios
        $texto = ltrim($texto, '+'); // Quitar + opcional
        
        // Móvil: 6XX XXX XXX o 7XX XXX XXX
        // Fijo: 8XX XXX XXX o 9XX XXX XXX
        // Prefijo internacional: 34
        $patron = '/^(34)?[6789]\d{8}$/';
        
        return preg_match($patron, $texto) === 1;
    }
    
    /**
     * Valida código postal español (5 dígitos)
     */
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
    
    /**
     * Valida IBAN español
     */
    public static function validarIban($texto): bool {
        if (!is_string($texto)) {
            return false;
        }
        
        $texto = preg_replace('/\s+/', '', strtoupper(trim($texto)));
        
        // Formato IBAN español: ESXX XXXX XXXX XX XXXXXXXXXX
        if (preg_match('/^ES\d{22}$/', $texto) !== 1) {
            return false;
        }
        
        return self::validarIbanCalculo($texto);
    }
    
    /**
     * MÉTODOS PRIVADOS DE AYUDA
     */
    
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
    
    private static function validarIbanCalculo($iban): bool {
        // Mover los 4 primeros caracteres al final
        $iban_reordenado = substr($iban, 4) . substr($iban, 0, 4);
        
        // Convertir letras a números (A=10, B=11, ..., Z=35)
        $iban_numerico = '';
        for ($i = 0; $i < strlen($iban_reordenado); $i++) {
            $caracter = $iban_reordenado[$i];
            if (ctype_alpha($caracter)) {
                $iban_numerico .= (ord($caracter) - 55);
            } else {
                $iban_numerico .= $caracter;
            }
        }
        
        // Calcular módulo 97
        $resto = bcmod($iban_numerico, '97');
        
        return intval($resto) === 1;
    }
}