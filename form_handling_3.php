<?php
if(isset($_GET['a']) && isset($_GET['b'])){
    echo (int)$_GET['a'] + (int)$_GET['b'];
}else{
    echo '<form method="get"><input name="a"><input name="b"><input type="submit"></form>';
}
?>