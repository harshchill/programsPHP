<?php
$out="";
for($i=0;$i<5;$i++){
    $out .= $i;
    if($i<4) $out .= ", ";
}
echo "Numbers: ".$out;
?>