<?php
$i = 1;
$out = "";
while($i <= 5){
    $out .= ($i * $i)." ";
    $i++;
}
echo "Squares: ".trim($out);
?>