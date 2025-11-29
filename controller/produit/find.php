<?php
$id = $_GET['id'];
require_once "../../model/CRUD_produit.php";
$crud = new CRUD_Produit();
$produit = $crud->find($id);
include "../../view/produit/find.php";
