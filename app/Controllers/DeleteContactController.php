<?php
require_once __DIR__ . '/../../DAO/ContactDAO.php';
require_once __DIR__ . '/../Model/ContactModel.php';
class DeleteContactController {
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

        // Si le formulaire de confirmation est soumis
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->dao->delete($contact->getId());
            header('Location: index.php?page=home');
            exit;
        }

        require __DIR__ . '/../View/delete_contact.php';
    }catch (Exception $e) {
        echo "Erreur dans DeleteContactController : " . $e->getMessage();
    }
}   
}