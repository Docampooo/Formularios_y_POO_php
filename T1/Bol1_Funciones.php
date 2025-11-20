<?php

//1º devuelve un número entre 1 y 100
    function numeroAleatorio(){

        $numero = rand(1, 100);
        return $numero;
    }

//2º suma
    function suma($n1, $n2){
        return $n1 + $n2;
    }

//3 areaCirculo
    function areaCirculo($radio){
        return pi()*pow($radio,2);
    }

//4 imprimi numero aleatorio
    function imprimirAleatorio(){
        
        $num = rand(1,5);
        return "El número es: $num";
    }

//5 indica si un número es multiplo de otro
    function multiplos($n1, $n2){

        if($n2%$n1 == 0){
            return "El número $n2 ES múltiplo de $n1";
        }else{
            return "El número $n2 NO es múltiplo de $n1";
        }
    }

//6 Precio de la entrada de un museo
    function entradaMuseo($edad){

        switch($edad){

            case $edad < 8:
                return 0;
                break;

            case $edad >= 9 && $edad <= 16:
                return 5;
                break;

            case $edad >= 17 && $edad <= 25:
                return 8;
                break;

            case $edad >= 26 && $edad <= 55:
                return 10;
                break;

            case $edad >= 56 && $edad <= 65:
                return 5;
                break;
            case $edad > 65:
                return 0;
                break;
            default:
                return null;
        }
    }

//7 Precio de las mascotas
    function precioMascotas($mascota){

        switch($mascota){

            case "huron":
                return 1;
                break;

            case "perro":
                return 1.5;
                break;

            case "gato":
                return 1;
                break;

            case "loro":
                return 2;
                break;

            default:
                return null;
        }
    }

//8 Bingo tercera edad
    function bingo($edad){

        switch($edad){

            case $edad < 75:
                return 0;
                break;

            case $edad >= 75 && $edad <= 80:
                return 0.05 * $edad;
                break;

            case $edad > 80:
                return 0;
                break;

            default:
                return null;
        }
    }

//9 pares o impares
    function parInpar($num){

        if($num%2 == 0){
            return "El número $num es PAR";
        }else{
            return "El número $num es INPAR";
        }
    }

//10 fibonacci
    function fibbonacci(){

        $a = 0;
        $b = 1;
        $fin = 1000;
        while($a < 1000){
            echo($a. " ");
            $siguiente = $a + $b;
            $a = $b;
            $b = $siguiente;
        }
    }

//11 tabla de multiplicar
    function tabla(){

        echo "<table border = '1'>";
        echo "<tr><th>Tablas</th>";

        for($i = 1; $i < 11; $i++){
            echo"<th>$i</th>";
        }
        echo"</tr>";

        for($i = 1; $i <= 10; $i++){
            echo "<tr>";
            echo "<td>$i</td>";

            for($u = 1; $u <= 10 ;$u++){
                $num = $i * $u;
                echo "<td>$num</td>";
            }
            echo "</tr>";
        }
    }

//12 factorial de un número
    function factorial($num){

        $acu = $num;
        for($i = $num-1; $i > 0; $i--){
            $acu = $acu * $i;
        }
        return $acu;
    }

?>