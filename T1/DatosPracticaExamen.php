<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DatosFormularioExamen</title>
</head>

<body>

    <?php
    function formato($dato)
    {
        $dato = trim($dato);
        $dato = htmlspecialchars($dato);
        $dato = stripslashes($dato);

        return $dato;
    }

    $error = false;

    if ($_SERVER['REQUEST_METHOD'] == "POST") {

        //nombre
        if (!isset($_POST['nombre']) || empty($_POST['nombre'])) {
            echo "<span style=\"color:red;\">El campo nombre es obligatorio</span><br>";
            $error = true;
        } else {
            $nombre = filter_var($_POST['nombre'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        }

        //Primer apellido
        if (!isset($_POST['primerApellido']) || empty($_POST['primerApellido'])) {
            echo "<span style=\"color:red;\">El campo primerApellido es obligatorio</span><br>";
            $error = true;
        } else {
            $primerApellido = filter_var($_POST['primerApellido'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        }

        //Segundo apellido
        if (!isset($_POST['segundoApellido']) || empty($_POST['segundoApellido'])) {
            echo "<span style=\"color:red;\">El campo segundoApellido es obligatorio</span><br>";
            $error = true;
        } else {
            $segundoApellido = filter_var($_POST['segundoApellido'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        }

        //correo
        if (!isset($_POST['correo']) || empty($_POST['correo'])) {
            echo "<span style=\"color:red;\">El campo correo no puede estar vacio</span><br>";
            $error = true;
        } else {
            $correo = filter_var($_POST['correo'], FILTER_SANITIZE_EMAIL);
            if (!filter_var($_POST['correo'], FILTER_VALIDATE_EMAIL)) {
                echo "<span style=\"color:red;\">El campo correo no es valido</span><br>";
                $error = true;
            }
        }

        //genero
        if (!isset($_POST['informacion']) || empty($_POST['informacion'])) {
            echo "<span style=\"color:red;\">El campo informacion es obligatorio</span><br>";
            $error = true;
        } else {
            $informacion = filter_var($_POST['informacion'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        }

        //publicaciones
        if (!isset($_POST['publicaciones']) || empty($_POST['publicaciones'])) {
            echo "<span style=\"color:red;\">El campo publicaciones es obligatorio</span><br>";
            $error = true;
        } else {
            $publicaciones = $_POST['publicaciones']; // es un array con las opciones seleccionadas
        }

        //subscripcion
        if (!isset($_POST['subscripcion']) || empty($_POST['subscripcion'])) {
            echo "<span style=\"color:red;\">El campo subscripcion es obligatorio</span><br>";
            $error = true;

        } else {
            $tarifa = $_POST['subscripcion'];

            $numRevistas = count($publicaciones);

            switch ($tarifa) {

                case "semanal":
                    $subscripcion = 5 * $numRevistas;
                    break;

                case "mensual":
                    $subscripcion = 10 * $numRevistas;
                    break;

                case "anual":
                    $subscripcion = 40 * $numRevistas;
                    break;
            }
        }
    }

    if (!$error) {

        echo ("<h1><b>Datos del subscriptor<b></h1><br>");

        echo ("Nombre: " . $nombre . "<br>");
        echo ("Primer Apellido: " . $primerApellido . "<br>");
        echo ("Segundo Apellido: " . $segundoApellido . "<br>");
        echo ("Correo Electronico: " . $correo . "<br>");

        if ($informacion == "si") {
            echo ("Le enviaremos la informacion al correo " . $correo . "<br>");
        } else {
            echo ("No recibirá informacion");
        }

        echo ("<h1><b>Datos de la suscripcion<b></h1><br>");

        echo ("Señor/a " . $primerApellido . " Estas son las publicaciones a las que se ha subscrito <br>"); //seguir

        foreach ($publicaciones as $pub) {

            $pub_seguro = htmlspecialchars($pub);
            echo $pub_seguro. "<br>";
        }
        echo ("<br>");

        echo ("Su tarifa " . $tarifa . " es: " . $subscripcion);
    }
    ?>
</body>

</html>