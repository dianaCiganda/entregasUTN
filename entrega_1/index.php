<?php
session_start();

include "funciones/funciones.php";
include "pages/productos.php";

/* Vaciar carrito */
if (isset($_GET["vaciar"])) {

    unset($_SESSION["carrito"]);

    header("Location: index.php");
    exit();
}

/* Agregar producto al carrito */
if (isset($_GET["producto"])) {

    $_SESSION["carrito"][] = [
        "nombre" => $_GET["producto"],
        "precio" => $_GET["precio"]
    ];

    header("Location: index.php");
    exit();
}

/* Cantidad de productos */
$cantidad = 0;

if (isset($_SESSION["carrito"])) {
    $cantidad = count($_SESSION["carrito"]);
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrega 1</title>
    <link rel="stylesheet" href="styles/index.css">
</head>

<body>

    <div class="contenedor">

        <h1>Hiper Sol</h1>

        <h2>Todos tus productos a un click</h2>

        <h3>Podés hacer tu pedido en línea</h3>

        <p>Recordá que el envío es de 8 a 20 hs de lunes a viernes.</p>

        <h3>🛒 Carrito: <?php echo $cantidad; ?> productos</h3>

    </div>

    <div class="contenedor-productos">

        <?php

        foreach ($productos as $producto) {
            crearCard($producto);
        }

        ?>

    </div>

    <div id="carrito" class="carrito">

        <h2>🛒 Mi carrito</h2>

        <?php

        $total = 0;

        if (isset($_SESSION["carrito"]) && count($_SESSION["carrito"]) > 0) {

            foreach ($_SESSION["carrito"] as $item) {

                echo "<div class='item-carrito'>";

                echo "<span>{$item['nombre']}</span>";

                echo "<span>$ " . number_format($item['precio'], 2, ",", ".") . "</span>";

                echo "</div>";

                $total += $item["precio"];
            }

            echo "<hr>";

            echo "<h3>Total: $ " . number_format($total, 2, ",", ".") . "</h3>";

        ?>
            <?php
            $fecha = date("d/m/Y");
            $hora = date("H:i");
            $cliente = "Cliente Web";

            echo "<p><strong>Cliente:</strong> $cliente</p>";
            echo "<p><strong>Fecha:</strong> $fecha</p>";
            echo "<p><strong>Hora:</strong> $hora</p>";
            ?>
            <form method="GET">

                <button class="vaciar" type="submit" name="vaciar" value="1">
                    🗑️ Vaciar carrito
                </button>

            </form>

        <?php

        } else {

            echo "<p>Tu carrito está vacío.</p>";
        }

        ?>

    </div>

    <footer>

        <p class="texto-footer">
            © Todos los derechos reservados
        </p>

    </footer>

</body>

</html>