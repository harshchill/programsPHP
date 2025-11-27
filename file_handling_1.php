<?php
$f = 'file1.txt';
file_put_contents($f, "hello\n");
echo trim(file_get_contents($f));
?>