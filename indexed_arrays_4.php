<?php
$arr = [5,6,7,8];
$out = "";
for($i=0;$i<count($arr);$i++){
    $out .= $i.':'.$arr[$i].' ';
}
echo trim($out);
?>