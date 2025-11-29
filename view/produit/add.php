<?php
ob_start();
?>
<form action="../../controller/produit/add.php" method="post">
    <input type="text" name="lib" id="" class="form-control" placeholder="Libellé">
    <input type="text" name="pu" id="" placeholder="Prix" class="form-control">
    <input type="text" name="qte" id="" placeholder="Quantité" class="form-control">
    <input type="text" name="image" id="" placeholder="Lien de l'image" class="form-control">
    <textarea name="des" placeholder="Description" id="" class="form-control"></textarea>
    <input type="checkbox" value=1 name="promo" id=""> En Promo <br>
    <input type="submit" name="ok" value="Ajouter" class="btn btn-primary">
</form>

<?php
$titre = "Ajout d'un produit ";
$contenu = ob_get_clean();
include "../../view/layout.php";
