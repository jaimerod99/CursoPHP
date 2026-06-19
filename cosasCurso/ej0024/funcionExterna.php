<?php 
function generaMatrizEnterosRand( $n, $min, $max):array{
    $nums=array();
    for($i=0;$i<$n;$i++){
        $nums[$i]=(rand($min*100,$max*100))/100;
        // $nums[$i]=rand($min,$max);
    };
    return $nums;
};
function recorrerArray($array){
    foreach($array as $key=>$a){
        echo "<h4> ".$key." con valor ".$a."</h4>";
    }
};
function sumarElementos($array){
    $suma=0;
    foreach($array as $a){
        $suma+=$a;
    }
    return $suma;
}
?>