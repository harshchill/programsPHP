<?php
$f = 'file2.txt';
file_put_contents($f, "a\n");
file_put_contents($f, "b\n", FILE_APPEND);
echo nl2br(file_get_contents($f));
?>