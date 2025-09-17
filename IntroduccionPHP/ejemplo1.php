<?php
$fecha = date("d/m/Y");
$hora = date("h:i:s");
?>
<html>

<head>
    <title>Fecha y hora</title>
</head>

<body>
    <p><?php echo "Hola Mundo. Hoy es " . $fecha . ". "; ?></p>
    <p><?php echo "Hora: " . $hora; ?></p>
</body>

</html>