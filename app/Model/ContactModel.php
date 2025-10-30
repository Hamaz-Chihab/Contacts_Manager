<?php
class Contact {
    private ?int $id;
    private string $nom;
    private ?string $prenom;
    private ?string $email;
    private ?string $telephone;

    public function __construct(?int $id, string $nom, ?string $prenom = null, ?string $email = null, ?string $telephone = null)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->telephone = $telephone;
    }

    // méthode utilitaire pour transformer une ligne SQL en objet Contact
    public static function fromArray(array $row): self {
        return new self(
            $row['id'] ?? null,
            $row['nom'] ?? '',
            $row['prenom'] ?? null,
            $row['email'] ?? null,
            $row['telephone'] ?? null
        );
    }

    // Getters simples
    public function getId(): ?int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getPrenom(): ?string { return $this->prenom; }
    public function getEmail(): ?string { return $this->email; }
    public function getTelephone(): ?string { return $this->telephone; }
    // setters simples
    public function setId(?int $id): void { $this->id = $id; }
    public function setNom(string $nom): void { $this->nom = $nom; }
    public function setPrenom(?string $prenom): void { $this->prenom = $prenom; }
    public function setEmail(?string $email): void { $this->email = $email; }
    public function setTelephone(?string $telephone): void { $this->telephone = $telephone; }
}