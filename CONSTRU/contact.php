                <?php 
                require('inc/header.php'); 
                require('inc/db.php'); 
               


                // Création de la connexion PDO
                $pdo = new PDO($DB_DSN, $DB_USER, $DB_PASS);

                // Récupération des messages existants
                $messages_contact = getMessages_contact($pdo);

                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $nom       = trim($_POST['nom']);
                    $email     = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
                    $telephone = trim($_POST['telephone']);
                    $sujet     = trim($_POST['sujet']);
                    $message   = trim($_POST['message']);

                if (!empty($nom) && !empty($email) && !empty($telephone) && !empty($sujet) && !empty($message)) {
                        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {

                            enregistrerMsgContact($pdo, $nom, $email, $telephone, $sujet, $message);
                            $success = "Votre message a été envoyé avec succès.";
                        } else {
                            $error = "Adresse email invalide.";
                        }
                    } else {
                        $error = "Tous les champs sont obligatoires.";
                    }
                }
                ?>

                <!-- Page Header Start -->
                <div class="page-header">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <h2>Contactez-nous</h2>
                            </div>
                            <div class="col-12">
                                <a href="index.php">Accueil</a>
                                <a href="contact.php">Contactez-nous</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Page Header End -->

                <!-- Contact Start -->
                <div class="contact wow fadeInUp">
                    <div class="container">
                        <div class="section-header text-center">
                            <p></p>
                            <h2 class="mb-3">Pour Toute Demande</h2>
                            <h4 class="text-center mx-auto" style="max-width: 700px;">
                                <a href="https://htmlcodex.com/downloading/?item=969"></a>
                            </h4>
                        </div>

                        <!-- Affichage des messages -->
                        <?php if (isset($success)): ?>
                            <div class="alert alert-success text-center"><?= htmlspecialchars($success) ?></div>
                        <?php elseif (isset($error)): ?>
                            <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="contact-info">
                                    <div class="contact-item">
                                        <i class="flaticon-address"></i>
                                        <div class="contact-text">
                                            <h2>LocaLisation</h2>
                                            <p>Sacré-coeur3, Dakar, Sénégal</p>
                                        </div>
                                    </div>
                                    <div class="contact-item">
                                        <i class="flaticon-call"></i>
                                        <div class="contact-text">
                                            <h2>Téléphone</h2>
                                            <p>+221 78 331 22 15</p>
                                        </div>
                                    </div>
                                    <div class="contact-item">
                                        <i class="flaticon-send-mail"></i>
                                        <div class="contact-text">
                                            <h2>Email</h2>
                                            <p>constru@gmail.com</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Formulaire -->
                            <div class="col-md-6">
                                <div class="contact-form">
                                <form action="" method="POST">
                <div class="control-group mb-3">
                    <input type="text" class="form-control" placeholder="Nom" name="nom" required />
                </div>
                <div class="control-group mb-3">
                    <input type="email" class="form-control" placeholder="Email" name="email" required />
                </div>
                <div class="control-group mb-3">
                    <input type="text" class="form-control" placeholder="Numéro" name="telephone" required />
                </div>
                <div class="control-group mb-3">
                    <input type="text" class="form-control" placeholder="Sujet" name="sujet" required />
                </div>
                <div class="control-group mb-3">
                    <textarea class="form-control" placeholder="Message" name="message" required></textarea>
                </div>
                <div>
                    <button class="btn" type="submit">Soumettre</button>
                </div>
                </form>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Contact End -->

                <?php require('inc/footer.php'); ?>
