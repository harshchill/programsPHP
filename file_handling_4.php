<?php
$f = 'file4.json';
$data = ["n"=>"Bob","a"=>25];
file_put_contents($f, json_encode($data));
echo json_decode(file_get_contents($f))->n;
?>