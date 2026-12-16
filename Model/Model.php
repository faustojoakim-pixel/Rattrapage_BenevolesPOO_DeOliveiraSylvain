<?php
require_once __DIR__ . '/../env.php';

class Model
{
  private PDO $bdd;

  public function __construct()
  {
    $this->bdd = new PDO(
            'mysql:host=' . $_ENV['dbhost'] . ';dbname=' . $_ENV['dbname'] . ';charset=utf8mb4',
            $_ENV['login'],
            $_ENV['password']
        );

  }

  

    public function getBdd(): PDO
    {
        return $this->bdd;
    }
}