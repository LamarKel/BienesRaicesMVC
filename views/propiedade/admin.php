<main class="contenedor seccion">
    <h1>Adminitracion</h1>

    <?php
    if ($resultado) {
        $mensaja = MostrarNortificacion(intval($resultado));
        if ($mensaja) { ?>
            <p class="alerta exito"><?php echo s($mensaja)  ?> </p>
        <?php } ?>

    <?php }  ?>


    <a href="propiedad/crear" class="boton boton-verde">Crear Propiedades</a>
    <a href="vendedor/crear" class="boton boton-verde">Crear vendedor</a>

    <table class="propiedades">
        <thead>
            <tr>
                <th>ID</th>
                <th>Titulo</th>
                <th>Imagen</th>
                <th>Precio</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <!-- Mostrar los resultados -->
            <?php foreach ($propiedades as $propiedad) : ?>
                <tr>
                    <td><?php echo $propiedad->id ?></td>
                    <td><?php echo $propiedad->titulo ?></td>
                    <td><img class="imagen-tabla" src="../imagenes/<?php echo $propiedad->imagen ?>" alt="Casa de campo"></td>
                    <td>$ <?php echo $propiedad->precio ?> </td>
                    <td>
                        <a href="propiedad/actualizar?id=<?php echo $propiedad->id ?>" class="boton boton-amarillo-block">Actualizar</a>
                        <form method="POST" class="w-100" action="propiedad/eliminar">

                            <input type="hidden" name="id" value="<?php echo $propiedad->id ?>">
                            <input type="hidden" name="tipo" value="propiedad">

                            <input type="submit" class="boton boton-rojo" value="Eliminar">
                        </form>

                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

     <table class="propiedades">
        <thead>
            <tr>
                <th>ID</th>
                <th>nombre</th>
                <th>apellido</th>
                <th>telefono</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody> 
            <h1>Vendedores</h1>
            <!-- Mostrar los resultados -->
            <?php foreach ($vendedores as $vendedor) : ?>
                <tr>
                    <td><?php echo $vendedor->id ?></td>
                    <td><?php echo $vendedor->nombre ?></td>
                    <td><?php echo $vendedor->apellido ?> </td>
                    <td><?php echo $vendedor->telefono ?></td>
                    <td>
                        <a href="vendedor/actualizar?id=<?php echo $vendedor->id ?>" class="boton boton-amarillo-block">Actualizar</a>
                        <form method="POST" class="w-100" action="vendedor/eliminar">

                            <input type="hidden" name="id" value="<?php echo $vendedor->id ?>">
                            <input type="hidden" name="tipo" value="vendedor">

                            <input type="submit" class="boton boton-rojo" value="Eliminar">
                        </form>

                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>