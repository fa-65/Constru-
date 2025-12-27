        <?php

        $DB_HOST = '127.0.0.1';
        $DB_NAME = 'constru_db';
        $DB_USER = 'root';
        $DB_PASS = '';
        $DB_DSN  = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4";

        try {
            $pdo = new PDO($DB_DSN, $DB_USER, $DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            
            exit('Erreur de connexion à la base de données.');
        }

        /**
         * Récupérer tous les messages de contact
         */
        function getMessages_contact(PDO $pdo) {
            $sql = "SELECT * FROM messages_contact ORDER BY id DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        }

        /**
         * Enregistrer un nouveau message
         */
        function enregistrerMsgContact(PDO $pdo, $nom, $email,  $telephone, $sujet, $message) {
            $sql = "INSERT INTO messages_contact (nom, email, telephone, sujet, message) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$nom, $email, $telephone, $sujet, $message]);
        }

