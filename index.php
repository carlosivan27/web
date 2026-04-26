<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Página PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Bienvenido a Mi Página</h1>
        <nav>
            <a href="#">Inicio</a>
            <a href="#">Acerca de</a>
            <a href="#">Contacto</a>
        </nav>
    </header>

    <main>
        <section class="hero">
            <h2>Hola, <?php echo $nombre ?? 'Visitante'; ?>!</h2>
            <p>Esta es una página web simple creada con PHP, CSS y JavaScript.</p>
            <button id="btnSaludo">Salúdame</button>
            <p id="mensaje"></p>
        </section>

        <section class="contenido">
            <h3>Características</h3>
            <ul>
                <li>Diseño responsivo</li>
                <li>Interactividad con JavaScript</li>
                <li>Programación del lado del servidor con PHP</li>
            </ul>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Mi Página Web. Todos los derechos reservados.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>