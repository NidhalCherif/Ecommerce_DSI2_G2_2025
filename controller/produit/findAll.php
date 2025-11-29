<?php
require_once "../../model/CRUD_produit.php";
$crud = new CRUD_Produit();
$LesProduits = $crud->findAll();
// controller communique avec la vue
include "../../view/produit/findAll.php";
