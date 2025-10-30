<?php
require_once __DIR__ . '/db_config/db.php';
require_once __DIR__ . '/app/Model/ContactModel.php';
require_once __DIR__ . '/DAO/ContactDAO.php';

// On crée un objet pour accéder aux contacts dans la base de données
$dao = new ContactDAO($pdo);
$id = 1; // ID du contact que tu veux tester
$contact = $dao->findById($id);
try {
    // On récupère tous les contacts
    $contacts = $dao->findAll();

    // Si la liste est vide
    if (!$contacts) {
        echo "Aucun contact trouvé.<br>";
    } 
    // Sinon, on affiche les contacts
    else {
        echo "<h3>Liste des contacts</h3>";
        echo "<ul>";

        // On parcourt la liste des contacts
        foreach ($contacts as $contact) {
            $nom = htmlspecialchars($contact->getNom());
            $prenom = htmlspecialchars($contact->getPrenom());
            echo "<li>$nom $prenom</li>";
        }

        echo "</ul>";
    }
} 
catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
try {
    // On récupère le contact par son ID
    $contact = $dao->findById($id);
    if ($contact === null) {
        echo "Contact avec ID $id non trouvé.";
    } else {
        echo "Contact ID: " . $contact->getId() . "<br>";
        echo "Nom: " . htmlspecialchars($contact->getNom()) . "<br>";
        echo "Prénom: " . htmlspecialchars($contact->getPrenom()) . "<br>";
        echo "Email: " . htmlspecialchars($contact->getEmail()) . "<br>";
        echo "Téléphone: " . htmlspecialchars($contact->getTelephone()) . "<br>";
}
} catch (Exception $e) {
    echo "Erreur lors de la récupération du contact : " . $e->getMessage();
    exit();
}

