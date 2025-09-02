<?php 
require_once("clases/Cuenta.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php
        $cuentaPedro = new Cuenta("Pedro", "30000000", 2000);
        $cuentaInma = new Cuenta("Inma", "45000000", 1000);
    ?>

    <p>Cuenta de Pedro</p>
    <?= $cuentaPedro ?>
    <p>Interes de la cuenta <?= Cuenta::getInteres() ?></p>
    <p>Interes anual <?=$cuentaPedro->calculaInteresAnual()?> </p>

    <p>Cuenta de Inma</p>
    <?=$cuentaInma?>
    <p>Interes de la cuenta <?= Cuenta::getInteres() ?></p>
    <p>Interes anual <?=$cuentaInma->calculaInteresAnual()?> </p>

    <p>Modificando el interés de las cuentas al 8%. Aprovecha!</p>
    <?php
        Cuenta::setInteres(0.08);
    ?>

    <p>Cuenta de Pedro</p>
    <?= $cuentaPedro ?>
    <p>Interes de la cuenta <?= Cuenta::getInteres() ?></p>
    <p>Interes anual <?=$cuentaPedro->calculaInteresAnual()?> </p>

    <p>Cuenta de Inma</p>
    <?=$cuentaInma?>
    <p>Interes de la cuenta <?= Cuenta::getInteres() ?></p>
    <p>Interes anual <?=$cuentaInma->calculaInteresAnual()?> </p>

    <p>Transfiriendo 200 euros de Inma a Pedro </p>
    <?php
        $cuentaInma->transfiere($cuentaPedro, 200);
    ?>
    <p>Cuenta de Pedro</p>
    <?= $cuentaPedro ?>
    <p>Cuenta de Inma</p>
    <?= $cuentaInma ?>

    <p>Transfiriendo 1000 euros de Pedro a Inma </p>

     <?php
        $cuentaPedro->transfiere($cuentaInma, 1000);
    ?>
    <p>Cuenta de Pedro</p>
    <?= $cuentaPedro ?>
    <p>Cuenta de Inma</p>
    <?= $cuentaInma ?>

</body>
</html>