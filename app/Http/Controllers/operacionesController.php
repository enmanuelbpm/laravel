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
 public function areaRectangulo($Base,$Altura){

       $areaR=$Base*$Altura;

       return $areaR;

    }
    public function areaParalelogramo($Base,$Altura){

       $areaP=$Base*$Altura;

       return $areaP;

    }
    public function areaCirculo($radio){

       $areaC=($radio*$radio)*3.14;

       return $areaC;

    }
     public function areaTrapecio($baseMayor,$basemenor,$altura){

       $areaTrape=(($baseMayor+$baseMenor)*$altura)/2;

       return $areaTrape;

    }
