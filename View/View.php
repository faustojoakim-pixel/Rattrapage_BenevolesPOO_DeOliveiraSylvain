<?php

class View
{
    public function displayHeader(): View
    {
        echo '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garonne Sonore - Bénévoles</title>
    <link rel="stylesheet" href="src/css/style.css">
</head>
<body>
    <header>
        <h1>Garonne Sonore</h1>
        <p>Espace bénévoles</p>
    </header>';
        return $this;
    }

    public function displayMain(): View
    {
        echo '<main><p>Page en construction</p></main>';
        return $this;
    }

    public function displayFooter(): View
    {
        echo '<footer>
        <p>&copy; 2026 Garonne Sonore</p>
    </footer>
</body>
</html>';
        return $this;
    }

    public function displayAll(): View
    {
        $this->displayHeader();
        $this->displayMain();
        $this->displayFooter();
        return $this;
    }
}