<?php
require_once "../../connexion.php";
require_once "produit.php";
class CRUD_Produit
{
    private $pdo; // un objet PDO
    function __construct()
    {
        $con = new connexion(); // création connexion
        $this->pdo = $con->getConnexion();
    }
    function findAll()
    {
        $sql = "select * from produit";
        $res = $this->pdo->query($sql);
        return $res->fetchAll(PDO::FETCH_NUM);
    }
    function find($id)
    {
        $sql = "select * from produit where id=" . $id;
        $res = $this->pdo->query($sql);
        return  $res->fetch(PDO::FETCH_NUM);
    }
    function delete($id)
    {
        $sql = "delete from produit where id=" . $id;
        $res = $this->pdo->exec($sql);
        return $res;
    }

    function add(Produit $produit)
    {
        $lib = $produit->getLibelle();
        $pu = $produit->getPrix();
        $qte = $produit->getQuantite();
        $image = $produit->getImage();
        $des = $produit->getDescription();
        $promo = $produit->getPromo();
        $sql = "insert into  produit values(null,'$lib',$pu,$qte,'$image','$des',$promo)";
        return $this->pdo->exec($sql);
    }
    function update(Produit $produit)
    {
        $id = $produit->getId();
        $lib = $produit->getLibelle();
        $pu = $produit->getPrix();
        $qte = $produit->getQuantite();
        $image = $produit->getImage();
        $des = $produit->getDescription();
        $promo = $produit->getPromo();
        $sql = "update produit set libelle='$lib',prix=$pu,quantite=$qte,image='$image',
                       description='$des',promo=$promo where id=$id";
        return $this->pdo->exec($sql);
    }
}
