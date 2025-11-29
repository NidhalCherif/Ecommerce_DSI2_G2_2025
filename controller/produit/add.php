<?php
require_once "../../model/CRUD_Produit.php";
$crud = new CRUD_Produit();
if (isset($_POST['ok'])) { // il s'agit du 2ème appel
    $lib = htmlspecialchars($_POST['lib']);
    $pu = htmlspecialchars($_POST['pu']);
    $qte = htmlspecialchars($_POST['qte']);
    $image = htmlspecialchars($_POST['image']);
    $des = htmlspecialchars($_POST['des']);
    if (isset($_POST['promo']))
        $promo = 1;
    else $promo = 0;
    $obj = new Produit(null, $lib, $pu, $qte, $image, $des, $promo);
    $crud->add($obj);
    header("location:../../controller/produit/findAll.php");
    exit;
}
// il s'agit de la première requête ( premier appel)
include "../../view/produit/add.php";
