<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1</title>
    <style>
        * {
            padding: 5px;
        }

        form {
            width: 80%;
        }

        label.form-label {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <form class="row g-3" action="#" method="post">
        Precio <input type="text" name="precio" maxlength="5">
        Cantidad <input type="text" name="cantidad" maxlength="5">
        Descuento <input type="text" name="descuento" maxlength="5">
        IVA <input type="text" name="iva" maxlength="3">

        Metodo de envio <select id="inputState" class="form-select" name="envio">
            <option selected value="tienda">Recoger en tienda</option>
            <option value="correos">Correos</option>
            <option value="seur">Seur</option>
        </select>

        <button type="submit" id="calculo">Calcular precio total</button>

        <?php

        function formato($dato)
        {
            $dato = trim($dato);
            $dato = htmlspecialchars($dato);
            $dato = stripslashes($dato);

            return $dato;
        }

        $error = false;

        if($_SERVER['REQUEST METHOD'] == "POST"){
            
        }

        ?>
</body>

</html>