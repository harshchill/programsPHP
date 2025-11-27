<?php
if(isset($_GET['s'])){
    echo str_replace('a','@',$_GET['s']);
}else{
    echo '<form method="get"><input name="s"><input type="submit"></form>';
}
?>