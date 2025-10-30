<?php
require_once __DIR__ . '/../../DAO/ContactDAO.php';
require_once __DIR__ . '/../Model/ContactModel.php';

class ViewContactController {
    private ContactDAO $dao;

    public function __construct(PDO $pdo) {
        $this->dao = new ContactDAO($pdo);
    }

    public function index(): void {
        try {
        $id = $_GET['id'] ?? null;

        if ($id === null) {
            echo "Aucun ID fourni.";
            return;
        }

        $contact = $this->dao->findById((int)$id);

        if (!$contact) {
            echo "Contact introuvable.";
            return;
        }

        require __DIR__ . '/../View/view_contact.php';
    }catch (Exception $e) {
        echo "Erreur dans ViewContactController : " . $e->getMessage();
    }
}
}
