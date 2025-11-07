<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&family=Momo+Trust+Display&family=PT+Sans:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="../css/style3.css">
    <link rel="icon" type="image/png" href="../img/boreal_icon_white.png">
    <title>Boreal Nordic Cuisine</title>
</head>

<body>
    <nav>
            <div class="nav-container">
                <img src="../img/logo_white.png" class="logo">
            <ul>
                <li><a href="menu.php">Menú</a></li>
                <li><a href="reseñas.php">Reseñas</a></li>
                <li><a href="nosotros.php">Nosotros</a></li>
                <li><a href="contacto.php">Contáctanos</a></li>

                <?php if (isset($_SESSION["nombre_usuario"])): ?>
                    <!-- Si hay sesión activa -->
                    <li class="dropdown">
                        <a href="#" class="dropbtn">
                            <i class='bx bx-user'></i> <?php echo htmlspecialchars($_SESSION["nombre_usuario"]); ?>
                        </a>
                        <div class="dropdown-content">
                            <a href="logout.php?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>">Cerrar sesión</a>
                        </div>
                    </li>

                <?php else: ?>
                    <!-- Si NO hay sesión activa -->
                    <li><a href="../html/login.html">Iniciar Sesión</a></li>
                    <li><a href="../html/register.html">Registrarse</a></li>
                <?php endif; ?>
            </ul>
            </div>
    </nav>
    <main>
        <section class="contenido">
            <div class="menu-container">
                <div class="menu-column">
                    <h2 class="menu-title">Platillos</h2>
                    <div class="card__container">
                        <article class="card__article">
                            <img src="../img/Fårikål (1).jpeg" alt="image" class="card__img">
                            <div class="card__data">
                                <span class="card__description">Fårikål</span>
                                <h2 class="card__title">$345.00</h2>
                                <a href="#" class="card__button">Leer más</a>
                            </div>
                        </article>
                    </div>
                </div>
                <div class="menu-column">
                    <h2 class="menu-title">Postres</h2>
                    <div class="card__container">
                        <article class="card__article">
                            <img src="../img/Fårikål (1).jpeg" alt="image" class="card__img">
                            <div class="card__data">
                                <span class="card__description">Fårikål</span>
                                <h2 class="card__title">$345.00</h2>
                                <a href="#" class="card__button">Leer más</a>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
            
            
        </section>
    </main>
    

    <footer>
        <div class="footer-content">
            <h3>&copy; 2025 Boreal Nordic Cuisine</h3>
            <p>Todos los derechos reservados. Inspirados por la pureza del norte, celebramos la tradición culinaria
                nórdica con respeto por la naturaleza, los ingredientes locales y el arte de la mesa.</p>
            <ul class="socials">
                <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                <li><a href="#"><i class="fa fa-youtube"></i></a></li>
                <li><a href="#"><i class="fa fa-linkedin-square"></i></a></li>
            </ul>
        </div>
        <div class="footer-bottom">
            <p>copyright &reg; <a href="#">TheBlackThornsCo.</a></p>
            <div class="footer-menu">
                <ul class="f-menu">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="menu.php">Menú</a></li>
                    <li><a href="#">Reseñas</a></li>
                    <li><a href="#">Nosotros</a></li>
                    <li><a href="#">Contáctanos</a></li>
                </ul>
            </div>
        </div>
    </footer>
</body>

</html>