<?php
$n = 15;
if($n % 3 == 0 && $n % 5 == 0){
    echo "fizzbuzz";
}elseif($n % 3 == 0){
    echo "fizz";
}elseif($n % 5 == 0){
    echo "buzz";
}else{
    echo $n;
}
?>