<?php 
function generaMatrizEnterosRand( $n, $min, $max):array{
    $nums=array();
    for($i=0;$i<$n;$i++){
        $nums[$i]=(rand($min*100,$max*100))/100;
    };
    return $nums;
};
function recorrerArray($array){
    foreach($array as $a){
        echo "<h4>".$a."</h4>";
    }
};
function multiplicaElementos($array){
    $resultado=1;
    foreach($array as $a){
        $resultado*=$a;
    }
    return $resultado;
}
?>