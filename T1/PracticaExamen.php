<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Practica examen</title>
</head>

<body>

    <form class="row g-3" action="DatosPracticaExamen.php" method="post"> 
        Nombre <input type="text" name="nombre" ><br>
        Primer Apellido <input type="text" name="primerApellido" ><br>
        Segundo Apellido <input type="text" name="segundoApellido" ><br>
        Correo Electronico <input type="email" name="correo" id="correo"><br>

        <br><br>

        Desea recibir informacion sobre las publicaciones?<br>
        <input type="radio" name="informacion" value="si">Si, estoy Interesado <br>
        <input type="radio" name="informacion" value="no">No, gracias <br>

        <br><br>

        Publicaciones disponibles: <br>
        <input type="checkbox" name="publicaciones[]" Value="National Geographic " checked>National Geographic <br>
        <input type="checkbox" name="publicaciones[]" Value="Electronic Letters">Electronic Letters <br>
        <input type="checkbox" name="publicaciones[]" Value="Conocer">Conocer <br>
        <input type="checkbox" name="publicaciones[]" Value="Science">Science <br>
        <input type="checkbox" name="publicaciones[]" Value="Desarrollo Web">Desarrollo Web <br>

        <br><br>
        
        Formas de subscripcion<select id="inputState" class="form-select" name="subscripcion">
            <option value="semanal">Semanal</option>
            <option value="mensual">Mensual</option>
            <option value="anual">Anual</option>
        </select> <br>

        <br><br>

        <button type="submit" id="enviar">Suscribirme</button>
</body>

</html>