<?php
$month = 12;
switch($month){
    case 12:
    case 1:
    case 2:
        echo "Winter";
        break;
    case 3:
    case 4:
    case 5:
        echo "Spring";
        break;
    default:
        echo "Other season";
}
?>