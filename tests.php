<?php
echo "\n==== INICIANDO PRUEBAS UNITARIAS ====\n";

$ruta = __DIR__ . "/data/facturas.json";

function assertTrue($cond, $mensaje){
    echo $cond ? "✔ $mensaje\n" : "❌ ERROR: $mensaje\n";
}

/* ===============================
   TEST 1: Existe facturas.json
================================*/
assertTrue(file_exists($ruta), "El archivo facturas.json existe.");

/* ===============================
   TEST 2: JSON válido y en array
================================*/
$data = file_exists($ruta) ? json_decode(file_get_contents($ruta), true) : null;
assertTrue(is_array($data), "El JSON contiene un arreglo válido de facturas.");

/* ===============================
   TEST 3: Estructura de factura
================================*/
$f = $data[0];
assertTrue(isset($f["id"]), "La factura contiene ID.");
assertTrue(isset($f["nombre_archivo"]), "La factura contiene nombre del archivo.");
assertTrue(isset($f["fecha"]), "La factura contiene fecha.");
assertTrue(isset($f["productos"]) && is_array($f["productos"]), "La factura contiene productos.");

/* ===============================
   TEST 4: Cálculo correcto del margen
================================*/
$p = $f["productos"][0];
$margenEsperado = $p["costo"] * 0.50;
$costoFinalEsperado = $p["costo"] + $margenEsperado;

assertTrue($margenEsperado == $p["margen"], "El margen del 50% se calculó correctamente.");
assertTrue($costoFinalEsperado == $p["costo_final"], "El costo final coincide con el cálculo.");

echo "\n==== PRUEBAS COMPLETADAS ====\n";
