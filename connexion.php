<?php
class Connexion
{
    private $connexion; // objet PDO
    function __construct()
    {
        try {
            $dsn = "mysql:host=localhost;dbname=e_commerce_dsi2_g2";
            $username = "root";
            $password = '';
            $this->connexion = new PDO($dsn, $username, $password);
        } catch (PDOException $e) {
            echo "probleme de connexion!!!!!<br> Erreur: " . $e->getMessage();
            exit;
        }
    }

    /**
     * Get the value of connexion
     */
    public function getConnexion()
    {
        return $this->connexion;
    }
}
