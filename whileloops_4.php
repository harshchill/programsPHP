<?php
$arr = [3,6,9];
$i = 0;
$out = "";
while($i < count($arr)){
    $out .= $arr[$i]." ";
    $i++;
}
echo "Items: ".trim($out);
?>