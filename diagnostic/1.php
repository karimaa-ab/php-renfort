<?php
$prix =[8000,5000,15000,3000,12000];
$total = 0;
$compteur =0;
foreach( $prix as $p ) {
    $total += $p;
    if($p > 7000){
       $compteur ++;
    }  
}
echo "Total : $total";
echo "prix > 7000: $compteur";

