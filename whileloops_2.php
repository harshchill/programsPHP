<?php
$i = 5;
$out = "";
while($i > 0){
    $out .= $i." ";
    $i--;
}
echo "Countdown: ".trim($out);
?>