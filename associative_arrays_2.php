<?php
$map = ["x"=>10,"y"=>20];
$out = "";
foreach($map as $key=>$value){
    $out .= $key.'='.$value.' ';
}
echo trim($out);
?>