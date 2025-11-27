<?php
$cmd = 'start';
switch($cmd){
    case 'start':
        echo "Started";
        break;
    case 'stop':
        echo "Stopped";
        break;
    default:
        echo "Unknown command";
}
?>