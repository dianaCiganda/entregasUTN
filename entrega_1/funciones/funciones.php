<?php
function crearCard($producto){

    echo "
    <div class='card'>

        <img src='{$producto['imagen']}'>

        <div class='card-body'>

            <h2>{$producto['nombre']}</h2>

            <p>{$producto['descripcion']}</p>

            <h3>$ {$producto['precio']}</h3>

            <form method='GET'>

                <input type='hidden' name='producto' value='{$producto['nombre']}'>
                <input type='hidden' name='precio' value='{$producto['precio']}'>

                <button type='submit'>Comprar</button>

            </form>

        </div>

    </div>";
}
?>