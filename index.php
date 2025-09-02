<?php 
    require_once("clases/Cuenta.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repaso de Objetos</title>
</head>
<body>
    <?php
        $cuenta1 = new Cuenta("Julio","20000000");

        echo "Ingresando 300 euros...";
        $cuenta1->ingresar(300);

        echo "El valor del saldo de la cuenta es ahora de ".$cuenta1->getSaldo();

        $cuenta1->setTitular("Luis");
        $cuenta1->setDniTitular("55555555");
    
         // Otra forma equivalente a las dos líneas anteriores.
        $cuenta1->setTitular("Luis")->getDniTitular("555555555");

    ?>
    <p> La cuenta creada tiene la siguiente información: </p>
    <ul>
        <li>Dni:     <?=$cuenta1->getDniTitular()?> </li>
        <li>Titular: <?=$cuenta1->getTitular()?>    </li>
        <li>Saldo:   <?=$cuenta1->getSaldo()?>      </li>
    </ul>

    
    <p><?php var_dump($cuenta1);?></p>

    <p>La cuenta con toString es </p>
    <?=$cuenta1?>
</body>
</html>