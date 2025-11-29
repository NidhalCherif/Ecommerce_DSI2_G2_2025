<?php
$id = $_GET['id'];
require_once "../../model/CRUD_produit.php";
$crud = new CRUD_Produit();
$res = $crud->delete($id);
if ($res) {
    header("location:../../controller/produit/findAll.php");
    exit;
}
