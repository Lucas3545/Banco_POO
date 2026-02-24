<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio Formulario</title>
    <link rel="stylesheet" href="./styles.css">
</head>

<body>
    <section class="card">
        <h2>Registro Simple</h2>
        <p class="subtitle">Completa tus datos para continuar.</p>

        <form id="form-registro" action="./enviar.php" method="POST">
            <div class="field">
                <label for="nombre">Nombre</label>
                <input id="nombre" type="text" name="nombre" required>
            </div>

            <div class="field">
                <label for="edad">Edad</label>
                <input id="edad" type="number" name="edad" min="0" required>
            </div>

            <div class="field">
                <label for="saldo">Saldo</label>
                <input id="saldo" type="number" name="saldo" min="0" step="0.01" required>
            </div>

            <div class="field">
                <label for="tipo_operacion">Operacion</label>
                <select id="tipo_operacion" name="tipo_operacion" required>
                    <option value="aportar">Aportar</option>
                    <option value="retirar">Retirar</option>
                </select>
            </div>

            <div class="field">
                <label for="monto_operacion">Monto de la operacion</label>
                <input id="monto_operacion" type="number" name="monto_operacion" min="0" step="0.01" required>
            </div>

            <div class="actions">
                <button type="submit" name="enviar">Enviar Datos</button>
            </div>
        </form>
    </section>
    <script src="./app.js"></script>
</body>

</html>

