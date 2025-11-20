<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boletin 2 php</title>
</head>
<body>
    
    <?php

        include "Bol2_Funciones.php";

        //1
        echo(almiraje("abordaje"). "<br>");
    
        //2
        echo(contarLetras("basededatos", "o"). "<br>");

        //3
        echo(validarConstraseña("8dfjlfelo")."<br>");

        //4
        imprimirArray(); 
        echo("<br>");

        //5
        meses(); 
        echo("<br>");

        //6
        colores();
        echo("<br>");

        //7
        echo(zoo(). "<br>");

        //8
        notasMaterias(). "<br>";

    ?>
</body>
</html>