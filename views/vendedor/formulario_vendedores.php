<fieldset>
    <legend>Imformacion Personal</legend>

    <label for="nombre">Nombre</label>
    <input type="text" name="vendedor[nombre]" placeholder="Tu Nombre" id="nombre" value="<?php echo s($vendedor->nombre); ?>">

    <label for="apellido">apellido</label>
    <input type="text" name="vendedor[apellido]" placeholder="Tu Apellido" id="apellido" value="<?php echo s($vendedor->apellido); ?>">

    <label for="telefono">Telefono</label>
    <input type="tel" id="telefono" name="vendedor[telefono]" placeholder="Tu Tulefono"  value="<?php echo s($vendedor->telefono); ?>">

</fieldset>