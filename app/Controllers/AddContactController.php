<?php
require_once __DIR__ . '/../../DAO/ContactDAO.php';
require_once __DIR__ . '/../Model/ContactModel.php';


class AddContactController {
    private ContactDAO $dao;

    public function __construct(PDO $pdo) {
        $this->dao = new ContactDAO($pdo);
    }

    public function index(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // récupération et nettoyage des données du formulaire
            $nom = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telephone = trim($_POST['telephone'] ?? '');

            $contact = new Contact(null, $nom, $prenom, $email, $telephone);
            echo "Debug: Création du contact : " . print_r($contact, true) . "\n";
            $this->dao->create($contact);
            header('Location: index.php?page=home'); // redirection vers la liste
            exit;
            
        }

        // inclure la vue du formulaire
        require __DIR__ . '/../view/add_contact.php'; //charge la vue pour afficher le formulaire.
    }
}
