<?php
require_once __DIR__ . '/../../DAO/ContactDAO.php';
require_once __DIR__ . '/../Model/ContactModel.php';


class HomeController {
    private ContactDAO $dao; //initialise le DAO avec la connexion PDO existante

    public function __construct(PDO $pdo) {
        $this->dao = new ContactDAO($pdo);
    }

    public function index(): void {
        try {
            $search = trim($_GET['search'] ?? '');
            if ($search === '') {
                $contacts = $this->dao->findAll(); // tous les contacts
            } else {
                $contacts = $this->dao->search($search); // recherche via DAO
            }
            require __DIR__ . '/../View/home.php'; //charge la vue pour afficher la liste.

        } catch (Exception $e) {
            echo "Erreur dans HomeController : " . $e->getMessage();
        }
    }
}   