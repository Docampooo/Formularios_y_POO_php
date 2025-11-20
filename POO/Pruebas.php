<?php

require_once 'Almacen.php';
require_once 'bebidaAzucarada.php';
require_once 'AguaMineral.php';

$almacen = new Almacen(3, 3);

$agua1 = new AguaMineral(1, 1.5, 100, "Evian", "Manantial");
$agua2 = new AguaMineral(2, 2.0, 120, "Nestea", "Andes");
$refresco = new BebidaAzucarada(3, 1.0, 90, "Coca-Cola", 20, true);

// Almacenar bebidas en el almacén
$almacen->almacenar($agua1, 0, 0);
$almacen->almacenar($agua2, 0, 1);
$almacen->almacenar($refresco, 1, 0);

// precios
echo "Precio total de marca Coca-Cola: " . $almacen->calcularPrecioMarca("Coca-Cola") . "\n";
echo("<br>");
// echo "Precio total de Envian: ". $almacen->calcularPrecioMarca($agua1). "\n";
echo "Precio total de estantería 0: " . $almacen->calcularPrecioEstanteria($agua1, 0) . "\n";
echo("<br>");


// Eliminar producto
$almacen->eliminarProducto($agua2);

// Verificación de eliminación
echo "Después de eliminar Nestea:\n";
echo("<br>");

echo "Precio total de marca Nestea: " . $almacen->calcularPrecioMarca("Nestea") . "\n";
echo("<br>");


?>
