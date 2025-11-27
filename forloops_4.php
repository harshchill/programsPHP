<?php
$arr = [10,20,30,40];
$out = "";
for($i=0;$i<count($arr);$i++){
    $out .= $arr[$i]." ";
}
echo "Array items: ".trim($out);
?>