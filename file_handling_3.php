<?php
$f = 'file3.txt';
file_put_contents($f, "x\n y\n z\n");
$lines = file($f, FILE_IGNORE_NEW_LINES);
echo isset($lines[1]) ? trim($lines[1]) : '';
?>