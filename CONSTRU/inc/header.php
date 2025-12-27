        <!DOCTYPE html>
        <html lang="en">
            <head>
                <meta charset="utf-8">
                <title>Constru</title>
                <meta content="width=device-width, initial-scale=1.0" name="viewport">
                <meta content="Construction Company Website Template" name="keywords">
                <meta content="Construction Company Website Template" name="description">

                <!-- Favicon -->
                <link href="assets/img/favicon.ico" rel="icon">

                <!-- Google Font -->
                <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

                <!-- CSS Libraries -->
                <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
                <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
                <link href="assets/lib/flaticon/font/flaticon.css" rel="stylesheet"> 
                <link href="assets/lib/animate/animate.min.css" rel="stylesheet">
                <link href="assets/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
                <link href="assets/lib/lightbox/css/lightbox.min.css" rel="stylesheet">
                <link href="assets/lib/slick/slick.css" rel="stylesheet">
                <link href="assets/lib/slick/slick-theme.css" rel="stylesheet">

                <!-- Template Stylesheet -->
                <link href="assets/css/style.css" rel="stylesheet">
            </head>

            <body>
                <div class="wrapper">
                    <!-- Top Bar Start -->
                    <div class="top-bar">
                        <div class="container-fluid">
                            <div class="row align-items-center">
                                <div class="col-lg-4 col-md-12">
                                    <div class="logo">
                                        <a href="index.html">
                                            <h1>Constru</h1>
                                            <!-- <img src="img/logo.jpg" alt="Logo"> -->
                                        </a>
                                    </div>
                                </div>
                                <div class="col-lg-8 col-md-7 d-none d-lg-block">
                                    <div class="row">
                                        <div class="col-4">
                                            <div class="top-bar-item">
                                                <div class="top-bar-icon">
                                                    <i class="flaticon-calendar"></i>
                                                </div>
                                                <div class="top-bar-text">
                                                    <h3>Heure d'ouverture</h3>
                                                    <p>Lun-Ven, 8:00 - 19:00</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="top-bar-item">
                                                <div class="top-bar-icon">
                                                    <i class="flaticon-call"></i>
                                                </div>
                                                <div class="top-bar-text">
                                                    <h3>Contact</h3>
                                                    <p>+221 78 331 22 15</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="top-bar-item">
                                                <div class="top-bar-icon">
                                                    <i class="flaticon-send-mail"></i>
                                                </div>
                                                <div class="top-bar-text">
                                                    <h3>Email</h3>
                                                    <p>constru@gmail.com</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Top Bar End -->

                    <!-- Nav Bar Start -->
<div class="nav-bar">
    <div class="container-fluid">
        <nav class="navbar navbar-expand-lg bg-dark navbar-dark">
            <a href="#" class="navbar-brand">MENU</a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <?php 
                // Récupère le nom du fichier en cours (ex: about.php)
                $currentPage = basename($_SERVER['PHP_SELF']); 
            ?>

            <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                <div class="navbar-nav mr-auto">
                    <a href="index.php" class="nav-item nav-link <?php if($currentPage == 'index.php'){echo 'active';} ?>">Accueil</a>
                    <a href="about.php" class="nav-item nav-link <?php if($currentPage == 'about.php'){echo 'active';} ?>">A propos</a>
                    <a href="services.php" class="nav-item nav-link <?php if($currentPage == 'services.php'){echo 'active';} ?>">Service</a>
                    <a href="team.php" class="nav-item nav-link <?php if($currentPage == 'team.php'){echo 'active';} ?>">Equipe</a>
                    <a href="projects.php" class="nav-item nav-link <?php if($currentPage == 'projects.php'){echo 'active';} ?>">Projet</a>
                    <a href="testimonial.php" class="nav-item nav-link <?php if($currentPage == 'testimonial.php'){echo 'active';} ?>">Temoignages</a>
                    <a href="contact.php" class="nav-item nav-link <?php if($currentPage == 'contact.php'){echo 'active';} ?>">Contact</a>
                </div>
                <div class="ml-auto">
                    <a class="btn" href="admin/login.php"><i class="fas fa-user-cog"></i> Admin</a>
                </div>
            </div>
        </nav>
    </div>
</div>
<!-- Nav Bar End -->
