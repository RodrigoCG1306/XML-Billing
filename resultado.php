<?php
// =======================================
// resultado.php
// =======================================
// Muestra la tabla con los datos de una factura específica
// o lista las facturas guardadas para seleccionar una.
// =======================================

$rutaJSON = __DIR__ . "/data/facturas.json";
$facturas = file_exists($rutaJSON) ? json_decode(file_get_contents($rutaJSON), true) : [];

$id = $_GET['id'] ?? null;
$verTodas = isset($_GET['ver_todas']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de Factura</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* ====== ESTILO GLOBAL (igual que index) ====== */
        body {
            background: #b3ebf2;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: #fff;
            padding: 30px 40px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            width: 90%;
            max-width: 900px;
            text-align: center;
        }

        h1 {
            color: #333;
            margin-bottom: 20px;
            font-size: 1.8rem;
        }

        p {
            color: #555;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 10px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        a.primary {
            display: inline-block;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 8px;
            transition: 0.2s;
            margin-top: 20px;
        }

        a.secondary {
          display: inline-block;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 8px;
            transition: 0.2s;
            margin-top: 20px;
        }

        a.primary:hover {
            background-color: #0056b3;
        }

        .secondary {
            background-color: #28a745;
        }

        .secondary:hover {
            background-color: #1e7e34;
        }

        .lista {
            margin-top: 10px;
        }

        .lista ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .lista li {
            margin: 8px 0;
        }

        .lista a {
            text-decoration: none;
            color: #007bff;
            font-weight: 500;
        }

        .lista a:hover {
            text-decoration: underline;
        }

        .factura-info {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <?php if ($verTodas): ?>
        <h1>📂 Facturas almacenadas</h1>
        <div class="lista">
            <?php if (!empty($facturas)): ?>
                <ul>
                    <?php foreach ($facturas as $factura): ?>
                        <li>
                            <a href="resultado.php?id=<?= urlencode($factura['id']) ?>">
                                <?= htmlspecialchars($factura['nombre_archivo']) ?> (<?= $factura['fecha'] ?>)
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>No hay facturas guardadas aún.</p>
            <?php endif; ?>
        </div>

        <a href="index.html" class="button">⬅ Volver</a>

    <?php elseif ($id): ?>
        <?php
        $factura = null;
        foreach ($facturas as $f) {
            if ($f['id'] === $id) {
                $factura = $f;
                break;
            }
        }

        if ($factura):
        ?>
            <h1>Factura</h1>
            <div class="factura-info">
                <p><strong>Nombre:</strong> <?= htmlspecialchars($factura['nombre_archivo']) ?></p>
                <p><strong>Fecha:</strong> <?= $factura['fecha'] ?></p>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Costo</th>
                        <th>Margen</th>
                        <th>Costo Final</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($factura['productos'] as $producto): ?>
                        <tr>
                            <td><?= htmlspecialchars($producto['producto']) ?></td>
                            <td><?= number_format($producto['cantidad'], 2) ?></td>
                            <td>$<?= number_format($producto['costo'], 2) ?></td>
                            <td>$<?= number_format($producto['margen'], 2) ?></td>
                            <td>$<?= number_format($producto['costo_final'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div style="text-align:center; margin-top:20px;">
              <a href="resultado.php?ver_todas=1" class="primary">📂 Ver otras facturas</a>
              <a href="index.html" class="secondary">🏠 Volver al inicio</a>
            </div>
            
        <?php else: ?>
            <h1>Factura no encontrada</h1>
            <a href="index.html" class="button">⬅ Volver</a>
        <?php endif; ?>
    <?php else: ?>
        <h1>No se ha seleccionado ninguna factura</h1>
        <a href="index.html" class="button">⬅ Volver</a>
    <?php endif; ?>
</div>

</body>
</html>
