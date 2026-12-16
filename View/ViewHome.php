<?php

require_once __DIR__ . '/View.php';

class ViewHome extends View
{
    // ----- Propriétés -----
    private string $message = '';
    private array $datas = [];

    // ----- Getters / Setters -----
    public function getMessage(): string
    {
        return $this->message;
    }

    public function setMessage(string $newMessage): ViewHome
    {
        $this->message = $newMessage;
        return $this;
    }

    public function getDatas(): array
    {
        return $this->datas;
    }

    public function setDatas(array $newDatas): ViewHome
    {
        $this->datas = $newDatas;
        return $this;
    }

    // ----- Redéfinition de displayMain() -----
    public function displayMain(): ViewHome
    {
        // On construit d'abord la liste des bénévoles
        $liste = '';
        foreach ($this->datas as $benevole) {
            $liste .= '<li>' . $benevole['nom'] . ' - ' . $benevole['email'] . '</li>';
        }

        echo '<main>
        <section>
            <h2>Inscription bénévole</h2>
            <form action="" method="post">
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom">

                <label for="email">Email</label>
                <input type="email" name="email" id="email">

                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password">

                <input type="submit" name="submit" value="S\'inscrire">
            </form>
            <p>' . $this->message . '</p>
        </section>

        <section>
            <h2>Liste des bénévoles</h2>
            <ul>' . $liste . '</ul>
        </section>
    </main>';

        return $this;
    }

    // PAS de displayAll() ici : on utilise celui hérité de View
}