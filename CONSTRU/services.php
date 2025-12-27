                    <?php 
                    require('inc/header.php'); 
                    require('inc/db.php'); 


                    // Exemple : récupération des services depuis la base
                    $stmt = $pdo->query("SELECT * FROM services");
                    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);


                    ?>

                                <!-- Page Header Start -->
                                <div class="page-header">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-12">
                                                <h2>Nos Services</h2>
                                            </div>
                                            <div class="col-12">
                                                <a href="index.php">À propos</a>
                                                <a href="services.php">Nos Services</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Page Header End -->


                                <!-- Service Start -->
                                <div class="service">
                                    <div class="container">
                                        <div class="section-header text-center">
                                            <p>Nos Services</p>
                                            <h2>Nous Fournissons des Services</h2>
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
                                
                                
                                <!-- FAQs Start -->
                                <div class="faqs">
                                    <div class="container">
                                        <div class="section-header text-center">
                                            <p>Questions Fréquemment Posées</p>
                                            <h2>Vous Pouvez Demander</h2>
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
                                <?php require('inc/footer.php'); ?>

