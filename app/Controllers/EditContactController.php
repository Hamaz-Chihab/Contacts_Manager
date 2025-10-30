<?php
require_once __DIR__ . '/../../DAO/ContactDAO.php';
require_once __DIR__ . '/../Model/ContactModel.php';

class EditContactController {
    private ContactDAO $dao;

    public function __construct(PDO $pdo) {
        $this->dao = new ContactDAO($pdo);
    }

    public function index(): void {
        try {
        $id = $_GET['id'] ?? null;
        $contact = $this->dao->findById((int)$id);
        if (!$contact) {
            echo "Contact introuvable.";
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telephone = trim($_POST['telephone'] ?? '');
                $contact->setNom($nom);
                $contact->setPrenom($prenom);
                $contact->setEmail($email);
                $contact->setTelephone($telephone);

                $this->dao->update($contact);
                header('Location: index.php?page=view&id=' . $contact->getId());
                exit;
            }
            require __DIR__ . '/../View/edit_contact.php';
        } catch (Exception $e) {
            echo "Erreur dans EditContactController : " . $e->getMessage();
        }
    }
}