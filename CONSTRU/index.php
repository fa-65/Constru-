                <?php 
                require('inc/header.php'); 
                require('inc/db.php'); 

                // Récupération des sliders actifs
                $stmt = $pdo->query("SELECT * FROM sliders WHERE actif = 1 ORDER BY id ASC");
                $sliders = $stmt->fetchAll(PDO::FETCH_ASSOC);   

                // Exemple : récupération des services depuis la base
                    $stmt = $pdo->query("SELECT * FROM services");
                    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    // Exemple : récupération des équipes depuis la base
                $stmt = $pdo->query("SELECT * FROM equipe");
                $equipe = $stmt->fetchAll(PDO::FETCH_ASSOC);

                // Exemple : récupération des témoignages depuis la base
                $stmt = $pdo->query("SELECT * FROM temoignages");
                $temoignages = $stmt->fetchAll(PDO::FETCH_ASSOC);


                ?>

                <!-- Carousel Start -->
                <div id="carousel" class="carousel slide" data-ride="carousel">
                    <!-- Indicateurs -->
                    <ol class="carousel-indicators">
                        <?php foreach ($sliders as $index => $slider): ?>
                            <li data-target="#carousel" data-slide-to="<?= $index ?>" 
                                class="<?= $index === 0 ? 'active' : '' ?>"></li>
                        <?php endforeach; ?>
                    </ol>

                    <!-- Slides -->
                    <div class="carousel-inner">
                        <?php foreach ($sliders as $index => $slider): ?>
                            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                <img src="<?php echo ($slider['image']) ?>" alt="image">
                                <img src="<?php echo ($slider['image']) ?>" alt="<?= htmlspecialchars($slider['titre']) ?>">

                                <div class="carousel-caption">
                                    <p class="animated fadeInRight"><?= htmlspecialchars($slider['sous_titre']) ?></p>
                                    <h1 class="animated fadeInLeft"><?= htmlspecialchars($slider['titre']) ?></h1>
                                    <?php if (!empty($slider['lien'])): ?>
                                        <a class="btn animated fadeInUp" href="<?= htmlspecialchars($slider['lien']) ?>">
                                            <?= !empty($slider['texte_bouton']) ? htmlspecialchars($slider['texte_bouton']) : 'En savoir plus' ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Contrôles -->
                    <a class="carousel-control-prev" href="#carousel" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </a>
                    <a class="carousel-control-next" href="#carousel" role="button" data-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </a>
                </div>
                <!-- Carousel End -->



                                <!-- Feature Start-->
                                <div class="feature wow fadeInUp" data-wow-delay="0.1s">
                                    <div class="container-fluid">
                                        <div class="row align-items-center">
                                            <div class="col-lg-4 col-md-12">
                                                <div class="feature-item">
                                                    <div class="feature-icon">
                                                        <i class="flaticon-worker"></i>
                                                    </div>
                                                    <div class="feature-text">
                                                        <h3>Expert Worker</h3>
                                                        <p>Lorem ipsum dolor sit amet elit. Phasus nec pretim ornare velit non</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-12">
                                                <div class="feature-item">
                                                    <div class="feature-icon">
                                                        <i class="flaticon-building"></i>
                                                    </div>
                                                    <div class="feature-text">
                                                        <h3>Quality Work</h3>
                                                        <p>Lorem ipsum dolor sit amet elit. Phasus nec pretim ornare velit non</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-12">
                                                <div class="feature-item">
                                                    <div class="feature-icon">
                                                        <i class="flaticon-call"></i>
                                                    </div>
                                                    <div class="feature-text">
                                                        <h3>24/7 Support</h3>
                                                        <p>Lorem ipsum dolor sit amet elit. Phasus nec pretim ornare velit non</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Feature End-->


                                <!-- About Start -->
                                <div class="about wow fadeInUp" data-wow-delay="0.1s">
                                    <div class="container">
                                        <div class="row align-items-center">
                                            <div class="col-lg-5 col-md-6">
                                                <div class="about-img">
                                                    <img src="assets/img/about.jpg" alt="Image">
                                                </div>
                                            </div>
                                            <div class="col-lg-7 col-md-6">
                                                <div class="section-header text-left">
                                                    <p>Bienvenue dans Constru</p>
                                                    <h2>25 ans d'experiences</h2>
                                                </div>
                                                <div class="about-text">
                                                    <p>
                                        Grâce à une équipe d’ingénieurs, d’architectes et de techniciens qualifiés, nous accompagnons nos clients à chaque étape : étude de faisabilité, planification, suivi des travaux et livraison clé en main. Nous mettons l’accent sur la qualité des matériaux, le respect des délais et la sécurité des chantiers. Notre mission est de bâtir des infrastructures solides qui répondent aux normes internationales tout en valorisant l’esthétique et la fonctionnalité.                                    </p>
                                                    </p>
                                                    <p>
                                        Nous travaillons main dans la main avec nos clients pour comprendre leurs besoins et proposer des solutions adaptées, alliant innovation, confort et respect de l’environnement. Chaque projet est une histoire que nous construisons ensemble, avec passion et savoir-faire, pour créer des lieux où il fait bon vivre et travailler
                                                    </p>
                                                    <a class="btn" href="">PLUS</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- About End -->


                                <!-- Fact Start -->
                                <div class="fact">
                                    <div class="container-fluid">
                                        <div class="row counters">
                                            <div class="col-md-6 fact-left wow slideInLeft">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="fact-icon">
                                                            <i class="flaticon-worker"></i>
                                                        </div>
                                                        <div class="fact-text">
                                                            <h2 data-toggle="counter-up">109</h2>
                                                            <p>Experts</p>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="fact-icon">
                                                            <i class="flaticon-building"></i>
                                                        </div>
                                                        <div class="fact-text">
                                                            <h2 data-toggle="counter-up">485</h2>
                                                            <p>Clients fidèles</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 fact-right wow slideInRight">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="fact-icon">
                                                            <i class="flaticon-address"></i>
                                                        </div>
                                                        <div class="fact-text">
                                                            <h2 data-toggle="counter-up">789</h2>
                                                            <p>Projets acomplis</p>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="fact-icon">
                                                            <i class="flaticon-crane"></i>
                                                        </div>
                                                        <div class="fact-text">
                                                            <h2 data-toggle="counter-up">890</h2>
                                                            <p>Projets en cours</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Fact End -->


                                <!-- Service Start -->
                                <div class="service">
                                    <div class="container">
                                        <div class="section-header text-center">
                                            <p>Our Services</p>
                                            <h2>We Provide Services</h2>
                                        </div>
                                        <div class="row">
                                        <?php foreach ($services as $service) {?>
                                            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                                                <div class="service-item">
                                                    <div class="service-img">
                                                        <img src="<?php  echo $service['icone'] ?>" alt="Image">
                                                        <div class="service-overlay">
                                                            <p>
                                                            <?php  echo $service['description'] ?>  
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <div class="service-text">
                                                <h3><?php  echo $service['titre'] ?></h3>
                                                        <a class="btn" href="<?php  echo $service['icone'] ?>" data-lightbox="service">+</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php  } ?>
                                        </div>
                                    </div>
                                </div>
                                <!-- Service End -->


                                <!-- Video Start -->
                                <div class="video wow fadeIn" data-wow-delay="0.1s">
                                    <div class="container">
                                        <button type="button" class="btn-play" data-toggle="modal" data-src="https://www.youtube.com/embed/DWRcNpR6Kdc" data-target="#videoModal">
                                            <span></span>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="modal fade" id="videoModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-body">
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>        
                                                <!-- 16:9 aspect ratio -->
                                                <div class="embed-responsive embed-responsive-16by9">
                                                    <iframe class="embed-responsive-item" src="" id="video"  allowscriptaccess="always" allow="autoplay"></iframe>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Video End -->


                                <!-- Team Start -->
                                <div class="team">
                                    <div class="container">
                                        <div class="section-header text-center">
                                            <p>Our Team</p>
                                            <h2>Meet Our Engineer</h2>
                                        </div>
                                        <div class="row">
                        <?php foreach ($equipe as $eqp) {?>

                                        <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                                            <div class="team-item">
                                                <div class="team-img">
                                                    <img src=" <?php echo $eqp['photo']; ?>" alt="Team Image">
                                                </div>
                                                <div class="team-text">
                                                    <h2><?php echo $eqp['nom']; ?></h2>
                                                    <p><?php echo $eqp['poste']; ?></p>
                                                </div>
                                                <div class="team-social">
                                                    <a class="social-tw" href=""><i class="fab fa-twitter"></i></a>
                                                    <a class="social-fb" href=""><i class="fab fa-facebook-f"></i></a>
                                                    <a class="social-li" href="<?php echo $eqp['linkedin']; ?>"><i class="fab fa-linkedin-in"></i></a>
                                                    <a class="social-in" href=""><i class="fab fa-instagram"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>

                                        </div>
                                    </div>
                                </div>
                                <!-- Team End -->
                                

                                <!-- FAQs Start -->
                                <div class="faqs">
                                    <div class="container">
                                        <div class="section-header text-center">
                                            <p>Frequently Asked Question</p>
                                            <h2>You May Ask</h2>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                            <div id="accordion-1">
                                                    <div class="card wow fadeInLeft" data-wow-delay="0.1s">
                                                        <div class="card-header">
                                                            <a class="card-link collapsed" data-toggle="collapse" href="#collapseOne">
                                                                E-commerce
                                                            </a>
                                                        </div>
                                                        <div id="collapseOne" class="collapse" data-parent="#accordion-1">
                                                            <div class="card-body">
                                                            Mise en place de boutiques en ligne avec gestion des produits, paiements et suivi des commandes.                                                    </div>
                                                        </div>
                                                    </div>
                                                    <div class="card wow fadeInLeft" data-wow-delay="0.2s">
                                                        <div class="card-header">
                                                            <a class="card-link collapsed" data-toggle="collapse" href="#collapseTwo">
                                                                    Sécurité Informatique                                                    </a>
                                                        </div>
                                                        <div id="collapseTwo" class="collapse" data-parent="#accordion-1">
                                                            <div class="card-body">
                                                                Audit et protection des systèmes contre les menaces, avec solutions de sauvegarde et pare-feu.                                                    </div>
                                                        </div>
                                                    </div>
                                                    <div class="card wow fadeInLeft" data-wow-delay="0.3s">
                                                        <div class="card-header">
                                                            <a class="card-link collapsed" data-toggle="collapse" href="#collapseThree">
                                                                Solutions Cloud                                                    </a>
                                                        </div>
                                                        <div id="collapseThree" class="collapse" data-parent="#accordion-1">
                                                            <div class="card-body">
                                                                Hébergement et déploiement d’applications sur le cloud pour plus de flexibilité et de performance.                                                    </div>
                                                        </div>
                                                    </div>
                                                    <div class="card wow fadeInLeft" data-wow-delay="0.4s">
                                                        <div class="card-header">
                                                            <a class="card-link collapsed" data-toggle="collapse" href="#collapseFour">
                                                            Analyse de Données                                                    </a>
                                                        </div>
                                                        <div id="collapseFour" class="collapse" data-parent="#accordion-1">
                                                            <div class="card-body">
                                                        Collecte et traitement des données pour aider à la prise de décision stratégique.                                                    </div>
                                                        </div>
                                                    </div>
                                                    <div class="card wow fadeInLeft" data-wow-delay="0.5s">
                                                        <div class="card-header">
                                                            <a class="card-link collapsed" data-toggle="collapse" href="#collapseFive">
                                                            Design & UX                                                    </a>
                                                        </div>
                                                        <div id="collapseFive" class="collapse" data-parent="#accordion-1">
                                                            <div class="card-body">
                                                            Conception d’interfaces ergonomiques et esthétiques pour une meilleure expérience utilisateur.                                                    </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div id="accordion-2">
                                                    <div class="card wow fadeInRight" data-wow-delay="0.1s">
                                                        <div class="card-header">
                                                            <a class="card-link collapsed" data-toggle="collapse" href="#collapseSix">
                                                            Applications Mobiles                                                    </a>
                                                        </div>
                                                        <div id="collapseSix" class="collapse" data-parent="#accordion-2">
                                                            <div class="card-body">
                                                            Développement d’applications Android/iOS adaptées aux besoins spécifiques des clients.                                                    </div>
                                                        </div>
                                                    </div>
                                                    <div class="card wow fadeInRight" data-wow-delay="0.2s">
                                                        <div class="card-header">
                                                            <a class="card-link collapsed" data-toggle="collapse" href="#collapseSeven">
                                                                Administration Réseaux                                                    </a>
                                                        </div>
                                                        <div id="collapseSeven" class="collapse" data-parent="#accordion-2">
                                                            <div class="card-body">
                                                            Installation, configuration et maintenance des réseaux pour assurer une connectivité fiable.                                                    </div>
                                                        </div>
                                                    </div>
                                                    <div class="card wow fadeInRight" data-wow-delay="0.3s">
                                                        <div class="card-header">
                                                            <a class="card-link collapsed" data-toggle="collapse" href="#collapseEight">
                                                        Formation & Accompagnement                                                    </a>
                                                        </div>
                                                        <div id="collapseEight" class="collapse" data-parent="#accordion-2">
                                                            <div class="card-body">
                                                        Sessions de formation en programmation, sécurité et bonnes pratiques numériques.                                                    </div>
                                                        </div>
                                                    </div>
                                                    <div class="card wow fadeInRight" data-wow-delay="0.4s">
                                                        <div class="card-header">
                                                            <a class="card-link collapsed" data-toggle="collapse" href="#collapseNine">
                                                        Conseil en Transformation Digitale                                                    </a>
                                                        </div>
                                                        <div id="collapseNine" class="collapse" data-parent="#accordion-2">
                                                            <div class="card-body">
                                                        Accompagnement des entreprises dans leur transition vers des solutions numériques efficaces.                                                    </div>
                                                        </div>
                                                    </div>
                                                    <div class="card wow fadeInRight" data-wow-delay="0.5s">
                                                        <div class="card-header">
                                                            <a class="card-link collapsed" data-toggle="collapse" href="#collapseTen">
                                                            Peinture                                                    </a>
                                                        </div>
                                                        <div id="collapseTen" class="collapse" data-parent="#accordion-2">
                                                            <div class="card-body">
                                                                Services de peinture intérieure et extérieure pour tous types de bâtiments.
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQs End -->

        <!-- Testimonial Start -->
        <div class="testimonial wow fadeIn" data-wow-delay="0.1s">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <!-- Navigation des photos -->
                        <div class="testimonial-slider-nav">
                            <?php foreach ($temoignages as $temoignage) { ?>
                                <div class="slider-nav">
                                    <img src="<?php echo $temoignage['photo']; ?>" alt="<?php echo $temoignage['nom']; ?>">
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <!-- Contenu des témoignages -->
                        <div class="testimonial-slider">
                            <?php foreach ($temoignages as $temoignage) { ?>
                                <div class="slider-item">
                                    <h3><?php echo $temoignage['nom']; ?></h3>
                                    <h4><?php echo $temoignage['poste']; ?></h4>
                                    
                                    <!-- Entreprise et message avec le même style -->
                                    <p>
                                        <strong><?php echo $temoignage['entreprise']; ?> :</strong> 
                                        <?php echo $temoignage['message']; ?>
                                    </p>

                                    <!-- Note en étoiles -->
                                    <div class="testimonial-rating">
                                        <?php for ($i = 1; $i <= 5; $i++) { ?>
                                            <span class="<?php echo ($i <= $temoignage['note']) ? 'star-filled' : 'star-empty'; ?>">★</span>
                                        <?php } ?>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Testimonial End -->




                    <?php require('inc/footer.php'); ?>
