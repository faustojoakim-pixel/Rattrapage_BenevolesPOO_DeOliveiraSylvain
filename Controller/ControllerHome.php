<?php

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../utils/utils.php';

class ControllerHome extends Controller
{
    // Récupère tous les bénévoles et les donne à la view
    public function displayBenevoles(): ControllerHome
    {
        $benevoles = $this->getModel()->findAll();
        $this->getView()->setDatas($benevoles);
        return $this;
    }

    // Traite le formulaire d'inscription
    public function registerBenevole(): ControllerHome
    {
        // 1. A-t-on reçu le formulaire ?
        if (!isset($_POST['submit'])) {
            return $this;
        }

        // 2. Tous les champs sont-ils remplis ?
        if (empty($_POST['nom']) || empty($_POST['email']) || empty($_POST['password'])) {
            $this->getView()->setMessage('Veuillez remplir tous les champs.');
            return $this;
        }

        // 3. Nettoyage du nom et de l'email (PAS du mot de passe)
        $nom = sanitize($_POST['nom']);
        $email = sanitize($_POST['email']);
        $password = $_POST['password'];

        // 4. Format de l'email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->getView()->setMessage("L'email n'est pas au bon format.");
            return $this;
        }

        // 5. L'email est-il déjà utilisé ?
        $this->getModel()->setEmail($email);
        if ($this->getModel()->findByEmail()) {
            $this->getView()->setMessage('Cet email est déjà utilisé.');
            return $this;
        }

        // 6. Hachage du mot de passe
        $hash = password_hash($password, PASSWORD_DEFAULT);

        // 7. Enregistrement
        $this->getModel()
            ->setNom($nom)
            ->setPassword($hash)
            ->add();

        // 8. Message de succès
        $this->getView()->setMessage('Inscription réussie, bienvenue ' . $nom . ' !');
        return $this;
    }
}