<?php
$op = '+';
$a = 4;
$b = 5;
switch($op){
    case '+':
        echo $a + $b;
        break;
    case '-':
        echo $a - $b;
        break;
    default:
        echo "Operator not supported";
}
?>