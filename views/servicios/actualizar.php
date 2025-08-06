<h1 class="nombre-pagina">Actualizar Servicio</h1>
<p class="descripcion-pagina">Modifica los valores del formulario</p>

<?php
    include_once __DIR__ . '/../templades/barra.php';
    include_once __DIR__ . '/../templades/alertas.php';


?>

<form  method="POST" class="formulario">

    <?php include_once __DIR__ . "/formulario.php";  ?>


    <input type="submit" class="boton" value="Guardar Servicio">
</form>