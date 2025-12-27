            <?php 
            require('inc/header.php'); 
            require('inc/db.php'); 


            // Exemple : récupération des équipes depuis la base
            $stmt = $pdo->query("SELECT * FROM equipe");
            $equipe = $stmt->fetchAll(PDO::FETCH_ASSOC);


            ?>
                        <!-- Page Header Start -->
                        <div class="page-header">
                            <div class="container">
                                <div class="row">
                                    <div class="col-12">
                                        <h2>Nos équipes</h2>
                                    </div>
                                    <div class="col-12">
                                        <a href="index.php">Accueil</a>
                                        <a href="team.php">Notre Équipe</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Page Header End -->


                        <!-- Team Start -->
                        <div class="team">
                            <div class="container">
                                <div class="section-header text-center">
                                    <p>Notre Équipe</p>
                                    <h2>Rencontrez Nos Ingénieurs</h2>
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

                        <?php require('inc/footer.php'); ?>

