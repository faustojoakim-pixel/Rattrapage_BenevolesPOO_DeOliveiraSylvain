<?php
require_once __DIR__ . '/Model.php';

class ModelBenevole extends Model
{
   //-----propriétés------
   private ?int $id = null;
   private ?string $nom = null;
   private ?string $email = null;
   private ?string $password = null;

    //-----id------
    public function getId(): ?int
    {
        return $this->id;
    }
  
    public function setId(int $newId): ModelBenevole
    {
        $this->id = $newId;
        return $this;
    }

    //-----nom------

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $newNom): ModelBenevole
    {
        $this->nom = $newNom;
        return $this;
    }

    //-----email------

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $newEmail): ModelBenevole
    {
        $this->email = $newEmail;
        return $this;
    }

    //-----password------

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $newPassword): ModelBenevole
    {
        $this->password = $newPassword;
        return $this;
    }

       // ----- Requêtes -----

    // Tous les bénévoles, SANS le mot de passe
    public function findAll(): array
    {
        try {
            $req = $this->getBdd()->prepare(
                'SELECT id_benevole, nom, email FROM benevole'
            );
            $req->execute();
            return $req->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }

    // Un seul bénévole via son email (tableau associatif ou false)
    public function findByEmail(): array|bool
    {
        try {
            $req = $this->getBdd()->prepare(
                'SELECT id_benevole, nom, email, password FROM benevole WHERE email = ?'
            );
            $req->bindParam(1, $this->email, PDO::PARAM_STR);
            $req->execute();
            return $req->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }

    // Enregistrer un bénévole (le mot de passe doit déjà être haché)
    public function add(): void
    {
        try {
            $req = $this->getBdd()->prepare(
                'INSERT INTO benevole (nom, email, password) VALUES (?, ?, ?)'
            );
            $req->bindParam(1, $this->nom, PDO::PARAM_STR);
            $req->bindParam(2, $this->email, PDO::PARAM_STR);
            $req->bindParam(3, $this->password, PDO::PARAM_STR);
            $req->execute();
        } catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }
}
