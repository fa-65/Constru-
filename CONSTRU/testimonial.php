        <?php
        // Connexion à la base MySQL avec PDO
        $dsn = "mysql:host=localhost;dbname=constru_db;charset=utf8mb4"; 
        $user = "root";      // identifiant par défaut sous XAMPP
        $pass = "";          // mot de passe vide par défaut sous XAMPP

        try {
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }

        // Récupération des témoignages
        $stmt = $pdo->query("SELECT id, nom, poste, entreprise, message, note, photo FROM temoignages ORDER BY id DESC");
        $temoignages = $stmt->fetchAll();

        require('inc/header.php');
        ?>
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
