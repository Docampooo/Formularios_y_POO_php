<?php

    function almiraje($cad){
       
        $buscar = ["b", "o", "r", "d"];
        $remplazar = ["l", "m", "i","r"];
        
        return str_replace($buscar, $remplazar, $cad);
    }

    function contarLetras($frase, $letra){

        $acu = 0;
        for($i = 0; $i < strlen($frase); $i++){
            if($frase[$i] == $letra){
                $acu++;
            }
        }
        return $acu;
    }

    function validarConstraseña($contra){

        $cad = "La contraseña no es valida";

        if(strlen($contra) < 8 || strlen($contra) > 12){
            return $cad;
        }

        if(ctype_digit(substr($contra, 0, 1))){
            return $cad;
        }

        return "La contraseña es valida! <br>";
    }

    function imprimirArray(){

        $pares = [2,4,6,8,10,12,14,16,18,20];

        for($i = 0; $i < count($pares); $i++){
            echo($pares[$i]. "<br>");
        }
    }

    function meses(){

        $meses = ["enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"];
        $res = [];

        for($i = 0; $i < count($meses); $i++){

            if(substr($meses[$i], 0, 1) == "m"){
                // array_push($res, $meses[$i]);
                $res[] = $meses[$i];
            }
        }
        // print_r($res);

        for($i = 0; $i < count($res); $i++){

            echo($res[$i]. " ");
        }
        
        // return $res;
    }

    function colores(){

        $colores = ["rojo", "verde", "amarillo", "azul", "rosa"];

        $color = "azul";
        
        $indice = array_search($color, $colores);
        if($indice !== false){
            unset($colores[$indice]);
            $colores = array_values($colores);
        }
    }

    function zoo(){

        $zoo = [
            ["perro", "leon", "cocodrilo"],
            ["gato", "pantera", "caiman"]
        ];

        return $zoo[1][1];
    }

    function notasMaterias(){

        $nombres = ["Carlos Alvarez", "Laura Lopez", "Rosa Marquez", "Jorge Tiras"];
        $materias = ["Lengua", "Historia", "Ingles", "Matematicas"];

        echo "<table border = '1'>";
        echo "<tr><th>Nombre</th>";

        foreach($materias as $materia){
            echo "<th>$materia</th>";
        }

        echo "</tr>";

        foreach($nombres as $nombre){
            echo "<tr>";
            echo "<td>$nombre</td>";

            for($i = 0; $i < count($materias); $i++){
                $num = random_int(0, 10);
                echo "<td>$num</td>";
            }

            echo "</tr>";
        }
        echo "</table>";
    }

    
?>