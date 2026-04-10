<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class operacionesController extends Controller
{
 public function sumar ($num1,$num2){

        $resultado=$num1+$num2;
        
        return $resultado;
 }
 public function restar ($num1, $num2){

       $resultado=$num1-$num2;
    return $resultado;
}
public function multiplicar($num1,$num2){

$resultado=$num1*$num2;
return $resultado;
}
public function dividir($num1,$num2){
    $resultado=$num1%$num2;
    return $resultado;
}




public function AreaCuadrado($lado){
    $area=$base * $altura;

    return area;
}
public function AreaTriangulo($area,$b){
    $b=$h *altura;
    return $resultado;
}
public
}

