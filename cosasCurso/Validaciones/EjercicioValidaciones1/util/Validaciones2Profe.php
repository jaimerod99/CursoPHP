<?php
class Validador2Profe
{
    // Validar email
    public static function validaremail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    //validar ip
    public static function validarip($ip)
    {
        return filter_var($ip, FILTER_VALIDATE_IP);
    }
    //validar url
    public static function validarurl($url)
    {
        return filter_var($url, FILTER_VALIDATE_URL);
    }

    //validar entero entre min y max
    public static function validarenterorango($num, $min, $max)
    {
        return (   (filter_var($num, FILTER_VALIDATE_INT)) 
                && ($num>=$min)   
                && ($num<=$max) 
               );
        //3 condiciones, numero, >=min y <=max
        

    }    
    /*****************************/
    /*       Teléfono fijo       */
    /*****************************/
     public static function validarfijo($n) {
        $re = '/^(8|9)[0-9]{8}$/';
        return (preg_match($re, $n));
    }
    /******************************/
    /*       Teléfono móvil       */
    /******************************/
     public static function validarmovil($n) {
        $re = '/^(6|7)[0-9]{8}$/';
        return (preg_match($re, $n));
    }
    /*****************************/
    /*       CP                  */
    /*****************************/
     public static function validarcp($cp) {
        $re = '/^(0[1-9]|[1-4][0-9]|5[0-2])[0-9]{3}$/';
        
        return (preg_match($re, $cp));
    }
    /*****************************/
    /*       Nif                 */
    /*****************************/
     public static function validarnif($nif) {
        $nif = strtoupper($nif);
        $nifRegEx = '/^[0-9]{8}[A-Z]$/i';
        $nieRegEx = '/^[KLMXYZ][0-9]{7}[A-Z]$/i';
        $letras = "TRWAGMYFPDXBNJZSQVHLCKE";
    
        if (preg_match($nifRegEx, $nif)) return ($letras[(substr($nif, 0, 8) % 23)] == $nif[8]);
        else if (preg_match($nieRegEx, $nif))
        {
         /*   Los NIE's de extranjeros residentes en España tienen una letra (X, Y, Z), 7 números y dígito de control   */
         /*     Para el cálculo del dígito de control se sustituye:                                                     */
         /*    X =0                                                                                                     */
         /*    Y =1                                                                                                     */
         /*    Z = 2                                                                                                    */
         /*    y se aplica el mismo algoritmo que para el NIF.                                                          */
    
            $r = str_replace(array('X', 'Y', 'Z'), array(0, 1, 2), $nif);
    
            return ($letras[(substr($r, 0, 8) % 23)] == $nif[8]);
        }
        else return false;
    }

     public static function validarcif($cif) {
        $cif = strtoupper($cif);
        
        $cifRegEx1 = '/^[ABEH][0-9]{8}$/i';
        $cifRegEx2 = '/^[KPQS][0-9]{7}[A-J]$/i';
        $cifRegEx3 = '/^[CDFGJLMNRUVW][0-9]{7}[0-9A-J]$/i';
        
        if (preg_match($cifRegEx1, $cif) || preg_match($cifRegEx2, $cif) || preg_match($cifRegEx3, $cif)) {
            $control = $cif[strlen($cif) - 1];
            $suma_A = 0;
            $suma_B = 0;
            
            for ($i = 1; $i < 8; $i++) {
                if ($i % 2 == 0) $suma_A += intval($cif[$i]);
                else {
                    $t = (intval($cif[$i]) * 2);
                    $p = 0;
                    
                    for ($j = 0; $j < strlen($t); $j++) {
                        $p += substr($t, $j, 1);
                    }
                    $suma_B += $p;
                }
            }
            
            $suma_C = (intval($suma_A + $suma_B)) . "";
            $suma_D = (10 - intval($suma_C[strlen($suma_C) - 1])) % 10;
            
            $letras = "JABCDEFGHI";
            
            if ($control >= "0" && $control <= "9") return ($control == $suma_D);
            else return (strtoupper($control) == $letras[$suma_D]);
        }
        else return false;
    }

    /***ES TEXTO **/
    public static function es_alfabetico($c) {
        $re = '/^[a-zA-ZñÑ]+$/';
        
        return (preg_match($re, $c));
    }

    
}    
?>