<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index,follows">
    <meta name="description" content="hola mundo con base de datos,hola + crud">
    <title>Hola con CRUD</title>
    <link rel="icon" href="<?= BASE_URL ? rtrim(BASE_URL,'/'): ''?>/imagenes/icono.png">
    <link rel="stylesheet" href="<?= BASE_URL ?  rtrim(BASE_URL,'/'):''?>/assets/css/style.css">
</head>
<body>
    <header class="container">
        <h1>
            <a href=""> 👋Hola Mundo - MVC + PHP + MYSQL</a>
        </h1>
        <nav>
            <a href="<?= BASE_URL ? rtrim(BASE_URL,'/'): ''?>/mensajes">Mensajes</a>"
            <a href="<?= BASE_URL ? rtrim(BASE_URL,'/'): ''?>/mensajes">Mensajes</a>"
        </nav>
    </header>
    <main class="conteiner">
        <?php include $viewFile;?>
    </main>
    <footer class="conteiner footer">
        <small>
            hecho con corazón en PHP MVC
        </small>

    </footer>

    <script src="<?= BASE_URL ? rtrim(BASE_URL,'/'): ''?>/assets/js/app.js"></script>

</body>
</html>