<?php
ob_start();
?>

<div class="row">
    <div class="col-4">
        <img src="<?= $produit[4] ?>" alt=" photo">
    </div>
    <div class="col">
        <h3><?= $produit[1] ?> (<?= $produit[2] ?> DT)</h3>
        <p><em><?= $produit[5] ?></em></p>
        <?php if ($produit[6] = 1) ?>
        <h3> <?= $produit[1] ?> est en promo!!!!</h3>

    </div>
</div>

<?php
$titre = "Détail du produit Produits";
$contenu = ob_get_clean();
include "../../view/layout.php";
