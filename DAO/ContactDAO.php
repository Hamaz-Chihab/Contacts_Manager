<?php
// Data Access Object --Le DAO est une classe qui sait comment lire et écrire des données pour une entité tell que : 
// Controller -> ContactDAO -> PDO -> Base de données > 
// Exemple de flux de données :
// 1-Le controller appelle ContactDAO::findAll() ;
// 2-ContactDAO prépare une requête via $this->pdo->prepare($sql) ;
// 3-PDOStatement est exécuté (execute([...])) et renvoie des rows ;
// 4-ContactDAO convertit chaque row en Contact et renvoie les objets au controller.
// Implémenter les méthodes CRUD (1 méthode à la fois) :

// findAll() → lister tous les contacts (on commence par ça).

// findById($id) → récupérer un contact.

// create(Contact $c) → insérer.

// update(Contact $c) → mettre à jour.

// delete($id) → supprimer.

// search($term) → recherche (bonus).
require_once __DIR__ . '/../app/Model/ContactModel.php';
class ContactDAO {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

// méthode pour convertir une ligne SQL en Contact
function mapRowToContact(array $row): Contact
{
    return new Contact(
        (int)$row['id'],
        $row['nom'],
        $row['prenom'],
        $row['email'],
        $row['telephone']
    );
}
function findAll(): array
{
    $sql = "SELECT id, nom, prenom, email, telephone FROM contacts ORDER BY nom, prenom";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute();
    $rows = $stmt->fetchAll(); // retourne array d'assocs (PDO::FETCH_ASSOC défini globalement)
    $contacts = [];

    foreach ($rows as $row) {
        $contacts[] = $this->mapRowToContact($row);
    }
    return $contacts;
}
public function findById(int $id): ?Contact
{
    $sql = "SELECT * FROM contacts WHERE id = :id";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row === false) {
        return null; 
    }

    return $this->mapRowToContact($row);
}
public function create(Contact $contact): int
{
    $sql = "INSERT INTO contacts (nom, prenom, email, telephone)
            VALUES (:nom, :prenom, :email, :telephone)";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
        'nom' => $contact->getNom(),
        'prenom' => $contact->getPrenom(),
        'email' => $contact->getEmail(),
        'telephone' => $contact->getTelephone()
    ]);
    echo "Contact créé avec l'ID : " . (int)$this->pdo->lastInsertId();
    return (int)$this->pdo->lastInsertId(); 
}
public function update(Contact $contact): bool
{
    $sql = "UPDATE contacts 
            SET nom = :nom, prenom = :prenom, email = :email, telephone = :telephone
            WHERE id = :id";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
        'nom' => $contact->getNom(),
        'prenom' => $contact->getPrenom(),
        'email' => $contact->getEmail(),
        'telephone' => $contact->getTelephone(),
        'id' => $contact->getId()
    ]);

    return $stmt->rowCount() > 0; 
}
public function delete(int $id): bool
{
    $sql = "DELETE FROM contacts WHERE id = :id";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    return $stmt->rowCount() > 0; 
}
public function search(string $term): array
{
$sql = "SELECT * FROM contacts 
        WHERE nom LIKE ? 
           OR prenom LIKE ? 
           OR email LIKE ? 
           OR telephone LIKE ?
        ORDER BY nom ASC";
$stmt = $this->pdo->prepare($sql);
$stmt->execute(["$term%", "$term%", "$term%", "$term%"]);
    $results = [];
    while ($row = $stmt->fetch()) {
        $results[] = new Contact(
            $row['id'], $row['nom'], $row['prenom'], $row['email'], $row['telephone']
        );
    }
    return $results;
}
}