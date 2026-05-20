<?php
// =======================================
// procesar.php
// =======================================
// Procesa una factura XML, calcula valores, la guarda en JSON
// y muestra SOLO esa factura inmediatamente.
// =======================================

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["xmlFile"])) {
    $file = $_FILES["xmlFile"]["tmp_name"];
    $nombreOriginal = $_FILES["xmlFile"]["name"];

    // Verifica que sea XML
    $tipo = mime_content_type($file);
    if (!in_array($tipo, ["text/xml", "application/xml"])) {
        die("❌ El archivo no es un XML válido.");
    }

    // Carga XML
    $xml = simplexml_load_file($file);
    if (!$xml) {
        die("❌ Error al leer el XML.");
    }

    $xml->registerXPathNamespace('cfdi', 'http://www.sat.gob.mx/cfd/4');

    // Extrae productos
    $productos = [];
    foreach ($xml->xpath('//cfdi:Concepto') as $concepto) {
        $nombre = (string) $concepto['Descripcion'];
        $cantidad = (float) $concepto['Cantidad'];
        $costo = (float) $concepto['ValorUnitario'];
        $margen = $costo * 0.50;
        $costoFinal = $costo + $margen;

        $productos[] = [
            "producto" => $nombre,
            "cantidad" => $cantidad,
            "costo" => $costo,
            "margen" => $margen,
            "costo_final" => $costoFinal
        ];
    }

    // Guarda en facturas.json
    $rutaJSON = __DIR__ . "/data/facturas.json";
    if (!file_exists(dirname($rutaJSON))) mkdir(dirname($rutaJSON), 0777, true);

    $facturas = file_exists($rutaJSON)
        ? json_decode(file_get_contents($rutaJSON), true)
        : [];

    // Crea factura nueva
    $id = uniqid("factura_", true);
    $factura = [
        "id" => $id,
        "nombre_archivo" => $nombreOriginal,
        "fecha" => date("d/m/Y"),
        "productos" => $productos
    ];

    // Agrega y guarda
    $facturas[] = $factura;
    file_put_contents($rutaJSON, json_encode($facturas, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    header("Location: resultado.php?id=" . urlencode($factura['id']));
    exit;
} else {
    echo "⚠️ No se subió ningún archivo.";
}
?>
