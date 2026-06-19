<?php 
function generarMatrizEnterosRand($n,$min,$max):array{
    $nums=array();
    for($i=0;$i<$n;$i++){
        $nums[$i]=rand($min,$max);
    };
    return $nums;

}
function recorrerArray($array){
    foreach($array as $a=>$valor){
        echo "<h2>$a : $valor</h2>";
    }
}
?>