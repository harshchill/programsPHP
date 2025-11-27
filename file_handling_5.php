<?php
$f = 'file5.txt';
if(!file_exists($f)){
    file_put_contents($f, "start\n");
}
echo trim(file_get_contents($f));
?>