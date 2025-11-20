<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repaso Examen</title>

    <style>
        * {
            margin: 5px;
        }

        body {
            width: 80%;
            margin-left: 10%;

        }
    </style>

</head>

<body>

    <h1>Formulario de subscripcion a nuestras publicaciones</h1><br>

    <form action="datos.php" method="post">

        <p>Nombre: <input type="text" name="nombre" id="nombre"></p>
        <p>Primer Apellido: <input type="text" name="primerApellido" id="primerApellido"></p>
        <p>Segundo Apellido: <input type="text" name="segundoApellido" id="segundoApellido"></p>
        <p>Correo Electrónico: <input type="email" name="correo" id="correo"></p>

        <br>

        <p>¿Desea recibir información sobre las publicaciones?</p>
        <input type="radio" name="info" id="si" value="si"> Si, Estoy interesado
        <input type="radio" name="info" id="no" value="no"> No, Gracias

        <br>
        <br>
        <br>

        <p>Publicaciones disponibles:</p>
        <input type="checkbox" name="publicaciones" id="publicaciones" value="national">National Geographic
        <input type="checkbox" name="publicaciones" id="publicaciones" value="electronic"> Electronic Letters
        <input type="checkbox" name="publicaciones" id="publicaciones" value="conocer"> Conocer
        <input type="checkbox" name="publicaciones" id="publicaciones" value="science"> Science
        <input type="checkbox" name="publicaciones" id="publicaciones" value="desarrollo"> Desarrollo Web

        <br>
        <br>

        <p>Formas de subscripcion: <select name="subscripcion" id="subscripcion">
                <option value="semanal">Semanal</option>
                <option value="mensual">Mensual</option>
                <option value="anual">Anual</option>
                <option value="permanente">Permanente</option>
            </select></p>

        <br>

        <p><input type="submit" value="Subscribirse"></p>
    </form>

</body>

</html>