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
                                <h2 class="card__title">$345.99</h2>    
                                <a href="#" class="card__button" data-id="1001" data-tipo="platillo">Leer más</a>
                            </div>
                        </article>

                        <article class="card__article">
                            <img src="../img/Brunost (1).jpeg" alt="image" class="card__img">
                            <div class="card__data">
                                <span class="card__description">Brunost</span>
                                <h2 class="card__title">$290.99</h2>
                                <a href="#" class="card__button" data-id="1005" data-tipo="platillo">Leer más</a>
                            </div>
                        </article>

                        <article class="card__article">
                            <img src="../img/Kjøttkaker (2).jpg" alt="image" class="card__img">
                            <div class="card__data">
                                <span class="card__description">Kjøttkaker</span>
                                <h2 class="card__title">$320.99</h2>
                                <a href="#" class="card__button" data-id="1002" data-tipo="platillo">Leer más</a>
                            </div>
                        </article>

                        <article class="card__article">
                            <img src="../img/Rakfisk (2).jpg" alt="image" class="card__img">
                            <div class="card__data">
                                <span class="card__description">Rakfisk</span>
                                <h2 class="card__title">$335.99</h2>
                                <a href="#" class="card__button" data-id="1003" data-tipo="platillo">Leer más</a>
                            </div>
                        </article>

                        <article class="card__article">
                            <img src="../img/Smalahove (1).jpg" alt="image" class="card__img">
                            <div class="card__data">
                                <span class="card__description">Smalahove</span>
                                <h2 class="card__title">$650.99</h2>
                                <a href="#" class="card__button" data-id="1004" data-tipo="platillo">Leer más</a>
                            </div>
                        </article>
                    </div>
                </div>
                <div class="menu-column">
                    <h2 class="menu-title">Postres</h2>
                    <div class="card__container">
                        <article class="card__article">
                            <img src="../img/Multekrem.jpg" alt="image" class="card__img">
                            <div class="card__data">
                                <span class="card__description">Multekrem</span>
                                <h2 class="card__title">$300.00</h2>
                                <a href="#" class="card__button" data-id="2001" data-tipo="postre">Leer más</a>
                            </div>
                        </article>

                        <article class="card__article">
                            <img src="../img/Riskrem.jpg" alt="image" class="card__img">
                            <div class="card__data">
                                <span class="card__description">Riskrem</span>
                                <h2 class="card__title">$270.00</h2>
                                <a href="#" class="card__button" data-id="2002" data-tipo="postre">Leer más</a>
                            </div>
                        </article>

                        <article class="card__article">
                            <img src="../img/Kvæfjordkake.jpg" alt="image" class="card__img">
                            <div class="card__data">
                                <span class="card__description">Kvæfjordkake</span>
                                <h2 class="card__title">$320.00</h2>
                                <a href="#" class="card__button" data-id="2003" data-tipo="postre">Leer más</a>
                            </div>
                        </article>

                        <article class="card__article">
                            <img src="../img/Fastelavnsboller.jpg" alt="image" class="card__img">
                            <div class="card__data">
                                <span class="card__description">Fastelavnsboller</span>
                                <h2 class="card__title">$270.00</h2>
                                <a href="#" class="card__button" data-id="2004" data-tipo="postre">Leer más</a>
                            </div>
                        </article>

                        <article class="card__article">
                            <img src="../img/Skolebrød.jpg" alt="image" class="card__img">
                            <div class="card__data">
                                <span class="card__description">Skolebrød</span>
                                <h2 class="card__title">$270.00</h2>
                                <a href="#" class="card__button" data-id="2005" data-tipo="postre">Leer más</a>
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
                    <li><a href="reseñas.php">Reseñas</a></li>
                    <li><a href="nosotros.php">Nosotros</a></li>
                    <li><a href="contacto.php">Contáctanos</a></li>
                </ul>
            </div>
        </div>
    </footer>

    <div id="overlay" class="overlay">
        <div class="popup">
            <div class="popup-logo">
                <img src="../img/logo_black_alt.png" alt="Logo Boreal">
            </div>

            <h2 id="popup-nombre"></h2>
            <p><strong>Ingredientes:</strong></p>
            <p id="popup-ingredientes"></p>
            <p><strong>Presentación:</strong></p>
            <p id="popup-preparacion"></p>
        </div>
    </div>

    <script src="../js/menu.js"></script>
</body>

</html>