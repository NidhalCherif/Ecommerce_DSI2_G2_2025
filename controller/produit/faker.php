
<?php
require_once "../../model/CRUD_Produit.php";
$crud = new CRUD_Produit();
for ($i = 1; $i < 100; $i++) {
    $lib = "Article N°$i";
    $pu = random_int(1, 3000);
    $qte = random_int(1, 100);
    $image = "https://picsum.photos/400?random=$i";
    $des = "Lorem ipsum dolor sit amet consectetur adipisicing elit. Deleniti dolor illo nisi at! Incidunt, temporibus optio doloremque nulla ipsa dolorum. Porro ipsa illum accusamus aspernatur molestiae ea aperiam consequuntur quas.
Quasi repellendus unde ad adipisci quis voluptas, dolorem animi, officia harum optio molestias eligendi autem? Fuga debitis pariatur, eligendi autem accusantium, placeat possimus iusto, nostrum quaerat ab adipisci id voluptate!
Obcaecati nisi quam totam libero earum nihil eaque itaque sequi, 
dignissimos modi molestiae ipsa, recusandae neque quae, blanditiis 
deleniti quasi nesciunt labore at optio veniam iste eveniet aspernatur ad! Impedit!";
    $promo = random_int(0, 1);
    $obj = new Produit(null, $lib, $pu, $qte, $image, $des, $promo);
    $crud->add($obj);
}
