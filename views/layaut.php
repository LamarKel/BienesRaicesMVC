<?php
if(!isset($_SESSION)){
    session_start();
}
$auth = $_SESSION['login'] ?? false;

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienes Raices</title>
    <link rel="stylesheet" href="/build/css/app.css">
</head>

<body>
    <header class="header <?php echo $inicio ? 'inicio': '' ?> ">
        <div class="contenedor contenido-header">
            <div class="barra">
                <a href="/bienesraices_inicioPOOP/index.php">
                    <img src="/build/img/logo.svg" alt="Logo Bienes Raices">
                </a>

                <div class="mobile-menu">
                    <img src="/build/img/barras.svg" alt="">
                </div>

                <div class="derecha">
                    <img src="/build/img/dark-mode.svg" alt="" class="dark-mode-boton">
                    <nav class="navegacion">
                       
                        <a href="nosotros.php">Nosotros</a>
                        <a href="anuncios.php">Anuncios</a>
                        <a href="blog.php">Blog</a>
                        <a href="contacto.php">Contacto</a>
                        <?php if($auth): ?>
                           <a href="cerrar-sesion.php">Cerrar Sesion</a>
                        <?php endif; ?>
                        <?php if(!$auth): ?>
                           <a href="login.php">Inicial Sesion</a>
                        <?php endif; ?>

                    </nav>
                </div>
            </div>
        </div>

    </header>

    <?php echo $contenido ?>

  <footer class="footer seccion">
        <div class="contenedor contenedor-footer">

            <nav class="navegacion">
                <a href="/">Inicio</a>
                <a href="nosotros.php">Nosotros</a>
                <a href="anuncios.php">Anuncios</a>
                <a href="blog.php">Blog</a>
                <a href="contacto.php">Contacto</a>
            </nav>
        </div>
        <p class="copyright">Todos los derechos reservados Bienes Raices 2023</p>
    </footer>

    <script src="/build/js/bundle.min.js"></script>
</body>

</html>