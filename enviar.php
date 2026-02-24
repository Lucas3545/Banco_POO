<?php
$nombreUsuario = '';
$edadUsuario = 0;
$saldoUsuario = 0;
$esMayorEdad = false;
$tipoOperacion = 'aportar';
$montoOperacion = 0;
$saldoFinal = 0;
$mensajeOperacion = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombreUsuario = trim($_POST['nombre'] ?? '');
    $edadUsuario = (int) ($_POST['edad'] ?? 0);
    $saldoUsuario = (float) ($_POST['saldo'] ?? 0);
    $tipoOperacion = $_POST['tipo_operacion'] ?? 'aportar';
    $montoOperacion = (float) ($_POST['monto_operacion'] ?? 0);
    $esMayorEdad = $edadUsuario >= 18;

    if ($tipoOperacion === 'retirar') {
        if ($montoOperacion > $saldoUsuario) {
            $saldoFinal = $saldoUsuario;
            $mensajeOperacion = 'No tienes saldo suficiente para retirar ese monto.';
        } else {
            $saldoFinal = $saldoUsuario - $montoOperacion;
            $mensajeOperacion = 'Retiro realizado correctamente.';
        }
    } else {
        $saldoFinal = $saldoUsuario + $montoOperacion;
        $mensajeOperacion = 'Aporte realizado correctamente.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos Recibidos</title>
    <link rel="stylesheet" href="./styles.css">
</head>
<body>
<?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <section class="card">
        <h3>Datos Recibidos</h3>
        <p class="item"><strong>Nombre:</strong> <?= htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8'); ?></p>
        <p class="item"><strong>Edad:</strong> <?= $edadUsuario; ?> anos</p>
        <p class="item"><strong>Saldo inicial:</strong> $<?= number_format($saldoUsuario, 2); ?></p>
        <p class="item"><strong>Operacion:</strong> <?= $tipoOperacion === 'retirar' ? 'Retirar' : 'Aportar'; ?></p>
        <p class="item"><strong>Monto:</strong> $<?= number_format($montoOperacion, 2); ?></p>
        <p class="item"><strong>Saldo final:</strong> $<?= number_format($saldoFinal, 2); ?></p>
        <p class="status"><?= htmlspecialchars($mensajeOperacion, ENT_QUOTES, 'UTF-8'); ?></p>
        <p class="status"><?= $esMayorEdad ? 'Eres mayor de edad' : 'Eres menor de edad'; ?></p>
        <a class="link" href="./persona.php">Volver al formulario</a>
    </section>
<?php else: ?>
    <section class="card">
        <h3>No hay datos para mostrar</h3>
        <a class="link" href="./persona.php">Ir al formulario</a>
    </section>
<?php endif; ?>
</body>
</html>
