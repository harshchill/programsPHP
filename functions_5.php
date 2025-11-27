<?php
function swap($a,$b){
    return [$b,$a];
}
$res = swap(1,2);
echo "Swapped: ".$res[0].",".$res[1];
?>