<?php
declare(strict_types=1);

function alphabeticalOrder(string $str): string {
    $chars = str_split($str);       
    sort($chars);                  
    return implode('', $chars);    
}


echo alphabeticalOrder('alphabetical'); 
?>
