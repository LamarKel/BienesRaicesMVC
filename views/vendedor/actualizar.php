<main class="contenedor seccion ">

    <h1>Actualizar vendedor</h1>

    <a href="../admin" class="boton boton-verde">Volver</a>
    <?php foreach ($errores as $error) : ?>
        <div class="alerta error">
            <?php echo $error; ?>
        </div>
    <?php endforeach; ?>
        <form class="formulario"method="POST"  class="formulario">
            <?php include_once __DIR__ . '/formulario_vendedores.php'; ?>

            <input type="submit" value="Actualizar" class="boton boton-verde">
        </form>

</main>