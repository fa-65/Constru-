<?php
/**
 * FICHIER DE FONCTIONS - CONSTRU
 * Toutes les fonctions reutilisables du site
 */

// ============================================
// SERVICES
// ============================================

function getServices(PDO $pdo) {
    return $pdo->query("SELECT * FROM services ORDER BY id ASC")->fetchAll();
}

function getServiceById(PDO $pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function ajouterService(PDO $pdo, $titre, $description, $icone) {
    $stmt = $pdo->prepare("INSERT INTO services (titre, description, icone) VALUES (?, ?, ?)");
    return $stmt->execute([$titre, $description, $icone]);
}

function modifierService(PDO $pdo, $id, $titre, $description, $icone) {
    $stmt = $pdo->prepare("UPDATE services SET titre = ?, description = ?, icone = ? WHERE id = ?");
    return $stmt->execute([$titre, $description, $icone, $id]);
}

function supprimerService(PDO $pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    return $stmt->execute([$id]);
}

// ============================================
// PROJETS
// ============================================

function getProjets(PDO $pdo, $limite = null) {
    $sql = "SELECT p.*, c.nom as categorie_nom, c.slug as categorie_slug
            FROM projets p
            LEFT JOIN categories c ON p.categorie_id = c.id
            ORDER BY p.id DESC";
    if ($limite) $sql .= " LIMIT " . (int)$limite;
    return $pdo->query($sql)->fetchAll();
}

function getProjetsByCategorie(PDO $pdo, $categorie_slug) {
    $stmt = $pdo->prepare("SELECT p.*, c.nom as categorie_nom, c.slug as categorie_slug
            FROM projets p
            LEFT JOIN categories c ON p.categorie_id = c.id
            WHERE c.slug = ?
            ORDER BY p.id DESC");
    $stmt->execute([$categorie_slug]);
    return $stmt->fetchAll();
}

function getProjetById(PDO $pdo, $id) {
    $stmt = $pdo->prepare("SELECT p.*, c.nom as categorie_nom
            FROM projets p
            LEFT JOIN categories c ON p.categorie_id = c.id
            WHERE p.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function ajouterProjet(PDO $pdo, $data) {
    $stmt = $pdo->prepare("INSERT INTO projets (titre, description, image, categorie_id, client, lieu, date_debut, date_fin, statut) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    return $stmt->execute([
        $data['titre'], $data['description'], $data['image'],
        $data['categorie_id'], $data['client'], $data['lieu'],
        $data['date_debut'], $data['date_fin'], $data['statut']
    ]);
}

function modifierProjet(PDO $pdo, $id, $data) {
    $stmt = $pdo->prepare("UPDATE projets SET titre=?, description=?, image=?, categorie_id=?, client=?, lieu=?, date_debut=?, date_fin=?, statut=? WHERE id=?");
    return $stmt->execute([
        $data['titre'], $data['description'], $data['image'],
        $data['categorie_id'], $data['client'], $data['lieu'],
        $data['date_debut'], $data['date_fin'], $data['statut'], $id
    ]);
}

function supprimerProjet(PDO $pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM projets WHERE id = ?");
    return $stmt->execute([$id]);
}

// ============================================
// CATEGORIES
// ============================================

function getCategories(PDO $pdo) {
    return $pdo->query("SELECT * FROM categories ORDER BY nom ASC")->fetchAll();
}

// ============================================
// EQUIPE
// ============================================

function getEquipe(PDO $pdo) {
    return $pdo->query("SELECT * FROM equipe ORDER BY ordre ASC, id ASC")->fetchAll();
}

function getMembreById(PDO $pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM equipe WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function ajouterMembre(PDO $pdo, $data) {
    $stmt = $pdo->prepare("INSERT INTO equipe (nom, poste, photo, email, telephone, linkedin, twitter, facebook, bio, ordre) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    return $stmt->execute([
        $data['nom'], $data['poste'], $data['photo'], $data['email'],
        $data['telephone'], $data['linkedin'], $data['twitter'],
        $data['facebook'], $data['bio'], $data['ordre'] ?? 0
    ]);
}

function modifierMembre(PDO $pdo, $id, $data) {
    $stmt = $pdo->prepare("UPDATE equipe SET nom=?, poste=?, photo=?, email=?, telephone=?, linkedin=?, twitter=?, facebook=?, bio=?, ordre=? WHERE id=?");
    return $stmt->execute([
        $data['nom'], $data['poste'], $data['photo'], $data['email'],
        $data['telephone'], $data['linkedin'], $data['twitter'],
        $data['facebook'], $data['bio'], $data['ordre'] ?? 0, $id
    ]);
}

function supprimerMembre(PDO $pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM equipe WHERE id = ?");
    return $stmt->execute([$id]);
}

// ============================================
// TEMOIGNAGES
// ============================================

function getTemoignagesApprouves(PDO $pdo) {
    return $pdo->query("SELECT * FROM temoignages WHERE approuve = 1 ORDER BY id DESC")->fetchAll();
}

function getAllTemoignages(PDO $pdo) {
    return $pdo->query("SELECT * FROM temoignages ORDER BY approuve ASC, id DESC")->fetchAll();
}

function approuverTemoignage(PDO $pdo, $id) {
    $stmt = $pdo->prepare("UPDATE temoignages SET approuve = 1 WHERE id = ?");
    return $stmt->execute([$id]);
}

function supprimerTemoignage(PDO $pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM temoignages WHERE id = ?");
    return $stmt->execute([$id]);
}

// ============================================
// SLIDERS
// ============================================

function getSlidersActifs(PDO $pdo) {
    return $pdo->query("SELECT * FROM sliders WHERE actif = 1 ORDER BY id ASC")->fetchAll();
}

function getAllSliders(PDO $pdo) {
    return $pdo->query("SELECT * FROM sliders ORDER BY id ASC")->fetchAll();
}

function getSliderById(PDO $pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM sliders WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function ajouterSlider(PDO $pdo, $data) {
    $stmt = $pdo->prepare("INSERT INTO sliders (titre, sous_titre, image, lien, texte_bouton, actif) VALUES (?, ?, ?, ?, ?, ?)");
    return $stmt->execute([
        $data['titre'], $data['sous_titre'], $data['image'],
        $data['lien'], $data['texte_bouton'],
        $data['actif'] ?? 1
    ]);
}

function modifierSlider(PDO $pdo, $id, $data) {
    $stmt = $pdo->prepare("UPDATE sliders SET titre=?, sous_titre=?, image=?, lien=?, texte_bouton=?, actif=? WHERE id=?");
    return $stmt->execute([
        $data['titre'], $data['sous_titre'], $data['image'],
        $data['lien'], $data['texte_bouton'],
        $data['actif'] ?? 1, $id
    ]);
}

function toggleSlider(PDO $pdo, $id, $actif) {
    $stmt = $pdo->prepare("UPDATE sliders SET actif = ? WHERE id = ?");
    return $stmt->execute([$actif, $id]);
}

function supprimerSlider(PDO $pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM sliders WHERE id = ?");
    return $stmt->execute([$id]);
}

// ============================================
// MESSAGES CONTACT
// ============================================

function getMessages(PDO $pdo) {
    return $pdo->query("SELECT * FROM messages_contact ORDER BY id DESC")->fetchAll();
}

function getMessageById(PDO $pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM messages_contact WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function enregistrerMessage(PDO $pdo, $nom, $email, $telephone, $sujet, $message) {
    $stmt = $pdo->prepare("INSERT INTO messages_contact (nom, email, telephone, sujet, message) VALUES (?, ?, ?, ?, ?)");
    return $stmt->execute([$nom, $email, $telephone, $sujet, $message]);
}

function marquerMessageLu(PDO $pdo, $id) {
    $stmt = $pdo->prepare("UPDATE messages_contact SET lu = 1 WHERE id = ?");
    return $stmt->execute([$id]);
}

function supprimerMessage(PDO $pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM messages_contact WHERE id = ?");
    return $stmt->execute([$id]);
}

function compterMessagesNonLus(PDO $pdo) {
    return $pdo->query("SELECT COUNT(*) FROM messages_contact WHERE lu = 0")->fetchColumn();
}

// ============================================
// UTILITAIRES
// ============================================

function uploadImage($fichier, $dossier = 'uploads/') {
    if (!isset($fichier['tmp_name']) || empty($fichier['tmp_name'])) return false;

    $extensions_ok = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));

    if (!in_array($extension, $extensions_ok)) return false;
    if ($fichier['size'] > 5 * 1024 * 1024) return false;

    $nouveau_nom = uniqid() . '_' . time() . '.' . $extension;
    $chemin_physique = $dossier . $nouveau_nom;

    // Chemin a stocker en base (sans ../)
    $chemin_base = str_replace('../', '', $dossier) . $nouveau_nom;

    if (move_uploaded_file($fichier['tmp_name'], $chemin_physique)) return $chemin_base;
    return false;
}

function supprimerImageFichier($chemin) {
    if (!empty($chemin) && file_exists($chemin) && is_file($chemin)) {
        return unlink($chemin);
    }
    return false;
}

function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}
?>
