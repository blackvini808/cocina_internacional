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

    <link rel="stylesheet" href="../css/style4.css">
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
                    <li class="dropdown">
                        <a href="#" class="dropbtn">
                            <i class='bx bx-user'></i> <?php echo htmlspecialchars($_SESSION["nombre_usuario"]); ?>
                        </a>
                        <div class="dropdown-content">
                            <a href="logout.php?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>">Cerrar sesión</a>
                        </div>
                    </li>
                <?php else: ?>
                    <li><a href="../html/login.html">Iniciar Sesión</a></li>
                    <li><a href="../html/register.html">Registrarse</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main>
        <section class="section_all" id="about">

            <div class="about-title-wrapper">
                <h3 class="about-title">Sobre <span>Boreal Nordic Cuisine</span></h3>
                <p class="about-subtitle">
                    Inspirados en la pureza del norte, combinamos tradición culinaria nórdica con técnicas contemporáneas.
                </p>
            </div>

            <div class="about-row">
                <div class="about-col">
                    <h4 class="about-heading">Nuestra filosofía</h4>
                    <p>
                        En Boreal Nordic Cuisine, nos inspiramos en la pureza y autenticidad de los paisajes nórdicos.
                        Nuestra filosofía se basa en respetar los ingredientes locales, celebrar las tradiciones escandinavas
                        y crear experiencias gastronómicas que conecten con la naturaleza.
                    </p>
                    <p>
                        Utilizamos técnicas tradicionales combinadas con un enfoque contemporáneo, siempre buscando los
                        productos más frescos y sostenibles.
                    </p>
                </div>

                <div class="about-col">
                    <img src="../img/ficha.png" alt="Boreal Nordic Cuisine" class="about-main-img">
                </div>
            </div>

            <div class="about-cards-row">
                <div class="about-card">
                    <div class="about-card-icon"><i class="fa fa-leaf"></i></div>
                    <h5>Ingredientes Puros</h5>
                    <p>Seleccionamos productos locales frescos y sostenibles que representan lo mejor de Escandinavia.</p>
                </div>

                <div class="about-card">
                    <div class="about-card-icon"><i class="fa fa-fire"></i></div>
                    <h5>Técnica Artesanal</h5>
                    <p>Fusionamos métodos tradicionales nórdicos con técnicas contemporáneas de alta cocina.</p>
                </div>

                <div class="about-card">
                    <div class="about-card-icon"><i class="fa fa-snowflake-o"></i></div>
                    <h5>Experiencia Boreal</h5>
                    <p>Cada plato busca transportar al comensal a los bosques, mares y fiordos del norte.</p>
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

</body>
</html>