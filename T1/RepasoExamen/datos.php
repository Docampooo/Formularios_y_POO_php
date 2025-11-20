<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos Examen!</title>
</head>

<body>

    <?php

    $error = false;

    //Variables con los datos

    //Datos subscriptor
    $nombre;
    $primerApellido;
    $segundoApellido;
    $info;
    $correo;

    //Datos subscripcion
    $publicaciones;
    $sub;


    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        if (!isset($_POST["nombre"]) || empty($_POST["nombre"])) {
            echo "<p style = \"color:red\">El campo nombre ha de estar cubierto</p>";
            $error = true;
        } else {
            $nomre = filter_var($_POST["nombre"], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        }

        if (!isset($_POST["primerApellido"]) || empty($_POST["primerApellido"])) {
            echo "<p style = \"color:red\">El campo primer apellido ha de estar cubierto</p>";
            $error = true;
        } else {
            $primerApellido = filter_var($_POST["primerApellido"], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        }

        if (!isset($_POST["segundoApellido"]) || empty($_POST["segundoApellido"])) {
            echo "<p style = \"color:red\">El campo segundo apellido ha de estar cubierto</p>";
            $error = true;
        } else {
            $segundoApellido = filter_var($_POST["segundoApellido"], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        }

        if (!isset($_POST["info"]) || empty($_POST["info"])) {
            echo "<p style = \"color:red\">El campo informacion ha de estar cubierto</p>";
            $error = true;
        } else {
            $info = filter_var($_POST["info"], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        }

        if (!isset($_POST["correo"]) || empty($_POST["correo"])) {
            echo "<p style = \"color:red\">El campo correo ha de estar cubierto</p>";
            $error = true;
        } else {
            $correo = filter_var($_POST["info"], FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            if (!filter_var($correo, FILTER_SANITIZE_EMAIL)) {
                echo "<p style = \"color:red\">El formato del correo no es correcto, Fomato: texto@texto.texto</p>";
                $error = true;
            }
        }

        if (!isset($_POST["publicaciones"]) || empty($_POST["publicaciones"])) {
            echo "<p style = \"color:red\">El campo publicaciones ha de estar cubierto</p>";
            $error = true;
        } else {
            $publicaciones = $_POST["publicaciones"];
        }

        if (!isset($_POST["subscripcion"]) || empty($_POST["subscripcion"])) {
            echo "<p style = \"color:red\">El campo subscripcion ha de estar cubierto</p>";
            $error = true;
        } else {
            $sub = filter_var($_POST["subscripcion"], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        }


    }

    ?>

</body>

</html>